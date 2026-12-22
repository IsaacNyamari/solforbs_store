<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\SanitizesImportedText;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportProducts extends Command
{
    use SanitizesImportedText;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:import
        {--source=https://rapidtech.co.ke/wp-json/wc/store/v1/products : Store API endpoint to import from}
        {--per-page=100 : Number of products to request per page}
        {--stock=100 : Stock quantity to assign to every imported product}
        {--pages= : Limit the number of pages fetched (useful for testing)}
        {--start-page=1 : Page number to start importing from (useful for resuming)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products, categories and brands from a WooCommerce Store API endpoint';

    public function handle(): int
    {
        $source = (string) $this->option('source');
        $perPage = (int) $this->option('per-page');
        $stock = (int) $this->option('stock');
        $pageLimit = $this->option('pages') !== null ? (int) $this->option('pages') : null;

        $this->info("Importing products from {$source} ...");

        $page = (int) $this->option('start-page');
        $totalImported = 0;
        $totalPages = null;

        do {
            $response = Http::withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->timeout(60)
                ->get($source, [
                    'per_page' => $perPage,
                    'page' => $page,
                ]);

            if ($response->failed()) {
                $this->error("Failed to fetch page {$page}: HTTP {$response->status()}");

                return self::FAILURE;
            }

            $totalPages ??= (int) ($response->header('X-WP-TotalPages') ?: 1);

            /** @var array<int, array<string, mixed>> $products */
            $products = $response->json() ?? [];

            foreach ($products as $data) {
                $this->importProduct($data, $stock);
                $totalImported++;
            }

            $this->info("Page {$page}/{$totalPages} done ({$totalImported} products imported so far).");

            $page++;
        } while ($page <= $totalPages && (! $pageLimit || $page <= $pageLimit));

        $this->info("Import complete. {$totalImported} products imported.");

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function importProduct(array $data, int $stock): void
    {
        $categoryIds = [];
        $primaryCategoryId = null;

        foreach ((array) ($data['categories'] ?? []) as $categoryData) {
            $category = Category::updateOrCreate(
                ['external_id' => $categoryData['id']],
                [
                    'name' => Str::limit($this->decodeText($categoryData['name']), 250, ''),
                    'slug' => Str::limit($categoryData['slug'] ?: Str::slug($categoryData['name']).'-'.$categoryData['id'], 250, ''),
                ]
            );

            $categoryIds[] = $category->id;
            $primaryCategoryId ??= $category->id;
        }

        $brandId = null;
        $brands = (array) ($data['brands'] ?? []);

        if ($brands !== []) {
            $brandData = $brands[0];
            $brand = Brand::updateOrCreate(
                ['external_id' => $brandData['id']],
                [
                    'name' => Str::limit($this->decodeText($brandData['name']), 250, ''),
                    'slug' => Str::limit($brandData['slug'] ?: Str::slug($brandData['name']).'-'.$brandData['id'], 250, ''),
                ]
            );

            $brandId = $brand->id;
        }

        $prices = (array) ($data['prices'] ?? []);
        $minorUnit = (int) ($prices['currency_minor_unit'] ?? 2);
        $divisor = 10 ** $minorUnit;

        $price = (float) ($prices['price'] ?? 0) / $divisor;
        $regularPrice = (float) ($prices['regular_price'] ?? $price) / $divisor;
        $salePrice = isset($prices['sale_price']) ? ((float) $prices['sale_price'] / $divisor) : null;

        $images = (array) ($data['images'] ?? []);
        $mainImage = $images[0]['src'] ?? null;

        $slug = Str::limit($data['slug'] ?: Str::slug($data['name']).'-'.$data['id'], 250, '');

        $product = Product::updateOrCreate(
            ['external_id' => $data['id']],
            [
                'category_id' => $primaryCategoryId,
                'brand_id' => $brandId,
                'name' => Str::limit($this->decodeText($data['name']), 250, ''),
                'slug' => $slug,
                'sku' => $data['sku'] ? Str::limit($data['sku'], 180, '') : null,
                'short_description' => $this->sanitizeHtml((string) ($data['short_description'] ?? '')),
                'description' => $this->sanitizeHtml((string) ($data['description'] ?? '')),
                'price' => $price,
                'regular_price' => $regularPrice,
                'sale_price' => $salePrice,
                'on_sale' => (bool) ($data['on_sale'] ?? false),
                'currency' => $prices['currency_code'] ?? 'KES',
                'image_url' => $mainImage,
                'average_rating' => (float) ($data['average_rating'] ?? 0),
                'review_count' => (int) ($data['review_count'] ?? 0),
                'stock_quantity' => $stock,
                'is_active' => true,
            ]
        );

        if ($categoryIds !== []) {
            $product->categories()->sync($categoryIds);
        }

        $product->images()->delete();

        foreach ($images as $index => $imageData) {
            ProductImage::create([
                'product_id' => $product->id,
                'url' => $imageData['src'],
                'alt' => Str::limit($this->decodeText((string) ($imageData['alt'] ?: $data['name'])), 250, ''),
                'sort_order' => $index,
            ]);
        }
    }
}
