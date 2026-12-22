<?php

use App\Jobs\DownloadMediaAsset;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Services\Media\MediaAssetProcessor;
use App\Services\Media\MediaMigration;
use App\Services\Media\RemoteImageDownloader;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->app->instance(RemoteImageDownloader::class, new RemoteImageDownloader(fn () => ['93.184.216.34']));
});

function productWithRemoteImage(string $url = 'https://cdn.example.com/router.png'): Product
{
    $product = Product::factory()->create(['image_url' => $url]);
    ProductImage::create(['product_id' => $product->id, 'url' => $url, 'alt' => $product->name, 'sort_order' => 0]);

    return $product;
}

test('migrate downloads each distinct image once and links products and gallery rows', function () {
    Http::fake(['*' => Http::response(fakePngBytes(800, 600))]);
    $product = productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    $asset = MediaAsset::sole();
    $product->refresh();

    expect($asset->status)->toBe(MediaAsset::STATUS_COMPLETED)
        ->and($asset->width)->toBe(800)
        ->and($asset->mime_type)->toBe('image/png')
        ->and($product->image_asset_id)->toBe($asset->id)
        ->and($product->images()->first()->media_asset_id)->toBe($asset->id)
        ->and($product->image_url)->toBe('https://cdn.example.com/router.png');

    Storage::disk('public')->assertExists($asset->path);
    collect($asset->variants)->each(fn (array $variant) => Storage::disk('public')->assertExists($variant['webp']));
    Http::assertSentCount(1);
});

test('category images are downloaded and the admin pages use the local copies', function () {
    Http::fake(['*' => Http::response(fakePngBytes(400, 400))]);
    $category = Category::factory()->create(['image_url' => 'https://cdn.example.com/category.png']);
    $product = productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    $category->refresh();
    expect($category->image_asset_id)->not->toBeNull()
        ->and($category->displayImageUrl())->toContain('/storage/products/');

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.categories.index'))
        ->assertOk()
        ->assertDontSee('cdn.example.com/category.png', false);

    $this->actingAs($admin)->get(route('admin.products.index'))
        ->assertOk()
        ->assertDontSee('src="https://cdn.example.com/router.png"', false);

    $this->actingAs($admin)->get(route('admin.products.edit', $product))
        ->assertOk()
        ->assertDontSee('src="https://cdn.example.com/router.png"', false);
});

test('variants never upscale small source images', function () {
    Http::fake(['*' => Http::response(fakePngBytes(500, 250))]);
    productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    expect(collect(MediaAsset::sole()->variants)->pluck('width')->all())->toBe([320, 500])
        ->and(collect(MediaAsset::sole()->variants)->firstWhere('width', 500)['height'])->toBe(250);
});

test('an avif gd cannot decode is stored as the original without variants and served locally', function () {
    $image = imagecreatetruecolor(64, 48);
    ob_start();
    imageavif($image);
    $avif = (string) ob_get_clean();
    Http::fake(['*' => Http::response(substr($avif, 0, strlen($avif) - 40))]);
    $product = productWithRemoteImage('https://cdn.example.com/scanner.avif');

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    $asset = MediaAsset::sole();
    expect($asset->status)->toBe(MediaAsset::STATUS_COMPLETED)
        ->and($asset->path)->toEndWith('original.avif')
        ->and($asset->variants)->toBe([])
        ->and($product->fresh()->displayImageUrl())->toEndWith('original.avif');
    Storage::disk('public')->assertExists($asset->path);
})->skip(! function_exists('imageavif'), 'GD was built without AVIF support.');

test('running the migration again does not re-download healthy images', function () {
    Http::fake(['*' => Http::response(fakePngBytes())]);
    productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();
    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    expect(MediaAsset::count())->toBe(1);
    Http::assertSentCount(1);
});

test('dry run changes nothing', function () {
    Http::fake();
    productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--dry-run' => true])
        ->expectsOutputToContain('Dry run')
        ->assertSuccessful();

    expect(MediaAsset::count())->toBe(0)
        ->and(Product::sole()->image_asset_id)->toBeNull();
    Http::assertNothingSent();
});

test('queue mode dispatches one job per image in batches', function () {
    Queue::fake();
    productWithRemoteImage('https://cdn.example.com/a.png');
    productWithRemoteImage('https://cdn.example.com/b.png');

    $this->artisan('products:images-migrate', ['--batch' => 1])->assertSuccessful();

    Queue::assertPushed(DownloadMediaAsset::class, 2);
});

test('migration can be limited to a single product', function () {
    Queue::fake();
    $target = productWithRemoteImage('https://cdn.example.com/a.png');
    productWithRemoteImage('https://cdn.example.com/b.png');

    $this->artisan('products:images-migrate', ['--product' => [$target->id]])->assertSuccessful();

    Queue::assertPushed(DownloadMediaAsset::class, 1);
    Queue::assertPushed(DownloadMediaAsset::class, fn (DownloadMediaAsset $job) => $job->mediaAssetId === $target->fresh()->image_asset_id);
});

test('transient failures are retried until the attempt limit, then marked failed', function () {
    config(['media.max_attempts' => 2]);
    Http::fake(['*' => Http::response('', 503)]);
    $asset = MediaAsset::factory()->create();
    $processor = app(MediaAssetProcessor::class);

    expect($processor->process($asset))->toBe(MediaAsset::STATUS_PENDING)
        ->and($processor->process($asset->fresh()))->toBe(MediaAsset::STATUS_FAILED)
        ->and($processor->process($asset->fresh()))->toBeNull();

    expect($asset->fresh())
        ->attempts->toBe(2)
        ->permanent_failure->toBeFalse()
        ->error->toContain('503');
    Http::assertSentCount(2);
});

test('permanent failures are not retried and keep the external url in use', function () {
    Http::fake(['*' => Http::response('', 404)]);
    $product = productWithRemoteImage();

    $this->artisan('products:images-migrate', ['--sync' => true])->assertSuccessful();

    expect(MediaAsset::sole())
        ->status->toBe(MediaAsset::STATUS_FAILED)
        ->permanent_failure->toBeTrue()
        ->and($product->fresh()->displayImageUrl())->toBe('https://cdn.example.com/router.png');
});

test('a failed download does not overwrite an existing image file', function () {
    Http::fake(['*' => Http::response('<html>error</html>')]);
    $asset = MediaAsset::factory()->create();
    Storage::disk('public')->put($asset->directory().'/original.png', 'existing-image');

    app(MediaAssetProcessor::class)->process($asset);

    Storage::disk('public')->assertExists($asset->directory().'/original.png');
    expect(Storage::disk('public')->get($asset->directory().'/original.png'))->toBe('existing-image')
        ->and($asset->fresh()->status)->toBe(MediaAsset::STATUS_FAILED);
});

test('an asset cannot be claimed by two workers at once', function () {
    $asset = MediaAsset::factory()->create();
    $processor = app(MediaAssetProcessor::class);

    expect($processor->claim($asset))->toBeTrue()
        ->and($processor->claim(MediaAsset::find($asset->id)))->toBeFalse();
});

test('retry command resets retryable failures and queues them', function () {
    Queue::fake();
    $retryable = MediaAsset::factory()->failed()->create();
    $permanent = MediaAsset::factory()->failed(permanent: true)->create();

    $this->artisan('products:images-retry-failed')->assertSuccessful();

    expect($retryable->fresh()->status)->toBe(MediaAsset::STATUS_PENDING)
        ->and($permanent->fresh()->status)->toBe(MediaAsset::STATUS_FAILED);
    Queue::assertPushed(DownloadMediaAsset::class, fn (DownloadMediaAsset $job) => $job->mediaAssetId === $retryable->id);
    Queue::assertNotPushed(DownloadMediaAsset::class, fn (DownloadMediaAsset $job) => $job->mediaAssetId === $permanent->id);
});

test('paused migration refuses to queue work', function () {
    Queue::fake();
    productWithRemoteImage();
    app(MediaMigration::class)->pause();

    $this->artisan('products:images-migrate')->assertFailed();

    Queue::assertNothingPushed();
});

test('verification detects missing local files and the storefront falls back to the source url', function () {
    $asset = MediaAsset::factory()->completed()->create();
    $product = Product::factory()->create(['image_url' => $asset->source_url, 'image_asset_id' => $asset->id]);

    expect($product->displayImageUrl())->toContain('/storage/');

    $this->artisan('products:images-audit', ['--verify' => true])->assertSuccessful();

    expect($asset->fresh()->status)->toBe(MediaAsset::STATUS_MISSING)
        ->and($product->fresh()->displayImageUrl())->toBe($asset->source_url)
        ->and(app(MediaMigration::class)->queueableIds()->all())->toContain($asset->id);
});

test('changing a product image url unlinks the stale local copy', function () {
    $asset = MediaAsset::factory()->completed()->create();
    $product = Product::factory()->create(['image_url' => $asset->source_url, 'image_asset_id' => $asset->id]);

    $product->update(['image_url' => 'https://cdn.example.com/new.png']);

    expect($product->fresh()->image_asset_id)->toBeNull()
        ->and($product->fresh()->displayImageUrl())->toBe('https://cdn.example.com/new.png');
});
