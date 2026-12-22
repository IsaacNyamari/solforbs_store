<?php

use App\Jobs\DownloadMediaAsset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->admin()->create();
});

function fakeProductPhoto(string $name = 'photo.png', int $width = 800, int $height = 600): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, fakePngBytes($width, $height));
}

test('admins can open the add product page from the products list', function () {
    $this->actingAs($this->admin)->get(route('admin.products.index'))
        ->assertOk()
        ->assertSee(route('admin.products.create'), false);

    $this->actingAs($this->admin)->get(route('admin.products.create'))
        ->assertOk()
        ->assertSee('Add Product')
        ->assertSee('Create Product');
});

test('customers cannot open the add product page', function () {
    $this->actingAs(User::factory()->create())->get(route('admin.products.create'))->assertForbidden();
});

test('admin can create a product with uploaded images', function () {
    $category = Category::factory()->create();
    $brand = Brand::factory()->create(['name' => 'TP-Link']);

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('name', 'Archer AX23 Router')
        ->assertSet('slug', 'archer-ax23-router')
        ->set('categoryId', $category->id)
        ->set('brandId', $brand->id)
        ->set('sku', 'AX23')
        ->set('price', 8500)
        ->set('regularPrice', 9000)
        ->set('stockQuantity', 12)
        ->set('shortDescription', 'Wi-Fi 6 dual band router.')
        ->set('mainImage', fakeProductPhoto())
        ->set('galleryUploads', [fakeProductPhoto('side.png', 640, 640), fakeProductPhoto('back.png', 500, 500)])
        ->set('metaTitle', 'TP-Link Archer AX23 Wi-Fi 6 Router')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.products.edit', Product::sole()));

    $product = Product::sole();

    expect($product)
        ->name->toBe('Archer AX23 Router')
        ->brand_id->toBe($brand->id)
        ->currency->toBe('KES')
        ->external_id->toBeNull()
        ->meta_title->toBe('TP-Link Archer AX23 Wi-Fi 6 Router')
        ->and($product->categories->pluck('id')->all())->toBe([$category->id])
        ->and($product->imageAsset->status)->toBe(MediaAsset::STATUS_COMPLETED)
        ->and($product->imageAsset->source_host)->toBe(MediaAsset::UPLOAD_HOST)
        ->and($product->images)->toHaveCount(3)
        ->and($product->images->first()->media_asset_id)->toBe($product->image_asset_id);

    Storage::disk('public')->assertExists($product->imageAsset->path);

    $this->get(route('shop.product', $product->slug))
        ->assertOk()
        ->assertSee('/storage/'.$product->imageAsset->directory().'/w640.webp', false);

    $this->get(route('shop.category', $category->slug))->assertSee('Archer AX23 Router');
});

test('a product can be created with an image link, downloaded in the background', function () {
    Queue::fake();

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('name', 'Linked Image Product')
        ->set('price', 1000)
        ->set('regularPrice', 1000)
        ->set('mainImageUrl', 'https://cdn.example.com/linked.jpg')
        ->call('save')
        ->assertHasNoErrors();

    $product = Product::sole();

    expect($product->image_url)->toBe('https://cdn.example.com/linked.jpg')
        ->and($product->imageAsset->status)->toBe(MediaAsset::STATUS_PENDING)
        ->and($product->displayImageUrl())->toBe('https://cdn.example.com/linked.jpg');
    Queue::assertPushed(DownloadMediaAsset::class, fn (DownloadMediaAsset $job) => $job->mediaAssetId === $product->image_asset_id);
});

test('the slug is generated uniquely and validated', function () {
    Product::factory()->create(['slug' => 'hdmi-cable']);

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('name', 'HDMI Cable')
        ->assertSet('slug', 'hdmi-cable-2')
        ->set('slug', 'Not A Valid Slug!')
        ->set('price', 500)
        ->set('regularPrice', 500)
        ->call('save')
        ->assertHasErrors('slug');

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('name', 'HDMI Cable')
        ->set('slug', 'hdmi-cable')
        ->set('price', 500)
        ->set('regularPrice', 500)
        ->call('save')
        ->assertHasErrors(['slug' => 'unique']);

    expect(Product::count())->toBe(1);
});

test('required fields are enforced', function () {
    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->call('save')
        ->assertHasErrors(['name' => 'required', 'slug' => 'required']);

    expect(Product::count())->toBe(0);
});

test('a non-image file disguised as an image is rejected and nothing is created', function () {
    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('name', 'Sneaky Product')
        ->set('price', 100)
        ->set('regularPrice', 100)
        ->set('mainImage', UploadedFile::fake()->createWithContent('photo.png', '<html><script>alert(1)</script></html>'))
        ->call('save')
        ->assertHasErrors('mainImage');

    expect(Product::count())->toBe(0)
        ->and(MediaAsset::count())->toBe(0);
});

test('the same uploaded file is stored only once', function () {
    $bytes = fakePngBytes(700, 700);

    foreach (['First', 'Second'] as $name) {
        Livewire::actingAs($this->admin)
            ->test('pages::admin.product-edit')
            ->set('name', "{$name} Product")
            ->set('price', 100)
            ->set('regularPrice', 100)
            ->set('mainImage', UploadedFile::fake()->createWithContent('same.png', $bytes))
            ->call('save')
            ->assertHasNoErrors();
    }

    expect(MediaAsset::count())->toBe(1)
        ->and(Product::query()->pluck('image_asset_id')->unique()->count())->toBe(1);
});

test('editing moves the primary category and can replace the main image and remove gallery images', function () {
    $oldCategory = Category::factory()->create();
    $newCategory = Category::factory()->create();
    $otherCategory = Category::factory()->create();
    $product = Product::factory()->for($oldCategory)->create(['image_url' => 'https://cdn.example.com/old.png']);
    $product->categories()->attach([$oldCategory->id, $otherCategory->id]);
    $main = $product->images()->create(['url' => 'https://cdn.example.com/old.png', 'sort_order' => 0]);
    $extra = $product->images()->create(['url' => 'https://cdn.example.com/extra.png', 'sort_order' => 1]);

    $component = Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('categoryId', $newCategory->id)
        ->set('mainImage', fakeProductPhoto())
        ->call('save')
        ->assertHasNoErrors();

    $product->refresh();
    expect($product->categories->pluck('id')->sort()->values()->all())->toBe(collect([$newCategory->id, $otherCategory->id])->sort()->values()->all())
        ->and($product->hasLocalImage())->toBeTrue()
        ->and($main->fresh()->media_asset_id)->toBe($product->image_asset_id);

    $component->call('removeGalleryImage', $extra->id);
    expect($extra->fresh())->toBeNull();

    $component->call('removeGalleryImage', $main->id)->assertStatus(422);
    expect($main->fresh())->not->toBeNull();
});

test('changing the slug of an existing product keeps the old url working', function () {
    $product = Product::factory()->create(['slug' => 'old-name']);

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('slug', 'new-name')
        ->call('save')
        ->assertHasNoErrors();

    $this->get('/product/old-name')->assertRedirect(route('shop.product', 'new-name'))->assertStatus(301);
});

test('picked images are previewed with livewire temporary urls before saving', function () {
    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('mainImage', fakeProductPhoto('front.png'))
        ->assertHasNoErrors()
        ->assertSee('preview-file', false)
        ->assertSee('Preview of front.png', false)
        ->assertSee('Remove');

    expect(Product::count())->toBe(0);
});

test('avif uploads can be previewed without errors', function () {
    $image = imagecreatetruecolor(120, 90);
    ob_start();
    imageavif($image);
    $avif = (string) ob_get_clean();

    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('mainImage', UploadedFile::fake()->createWithContent('photo.avif', $avif))
        ->assertHasNoErrors()
        ->assertSee('Preview of photo.avif', false);
})->skip(! function_exists('imageavif'), 'GD was built without AVIF support.');

test('gallery selections add up, can be removed individually and skip invalid files', function () {
    $component = Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('newGalleryUploads', [fakeProductPhoto('one.png'), fakeProductPhoto('two.png')])
        ->set('newGalleryUploads', [fakeProductPhoto('three.png'), UploadedFile::fake()->createWithContent('fake.png', '<html></html>')]);

    expect(collect($component->get('galleryUploads'))->map->getClientOriginalName()->all())->toBe(['one.png', 'two.png', 'three.png']);
    $component->assertHasErrors('galleryUploads')->assertSee('1 file skipped');

    $component->call('removeGalleryUpload', 1);

    expect(collect($component->get('galleryUploads'))->map->getClientOriginalName()->all())->toBe(['one.png', 'three.png']);
});

test('an invalid main image shows its error immediately and no preview', function () {
    Livewire::actingAs($this->admin)
        ->test('pages::admin.product-edit')
        ->set('mainImage', UploadedFile::fake()->createWithContent('photo.png', '<html>nope</html>'))
        ->assertHasErrors('mainImage')
        ->assertDontSee('preview-file', false)
        ->call('clearMainImage')
        ->assertSet('mainImage', null)
        ->assertHasNoErrors();
});
