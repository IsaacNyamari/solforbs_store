<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Made-up catalogue for local development. Every SKU starts with "SAMPLE-" so
 * the rows can be found and removed once the real catalogue is imported.
 *
 * Run with: php artisan db:seed --class=ProductSeeder
 */
class ProductSeeder extends Seeder
{
    /**
     * Category => [brand, name, price in KES].
     */
    private const CATALOGUE = [
        'Routers & MiFi' => [
            ['TP-Link', 'Archer C6 AC1200 Wi-Fi Router', 4200],
            ['Tenda', 'N301 300Mbps Wireless Router', 1800],
            ['Huawei', 'E5576 4G MiFi Hotspot', 5500],
            ['TP-Link', 'M7200 4G LTE Mobile Wi-Fi', 6200],
        ],
        'Laptops' => [
            ['HP', 'EliteBook 840 G5 Core i5 8GB 256GB (Refurbished)', 32000],
            ['Dell', 'Latitude 5490 Core i5 8GB 256GB (Refurbished)', 29500],
            ['Lenovo', 'ThinkPad T480 Core i7 16GB 512GB (Refurbished)', 45000],
        ],
        'Phone Accessories' => [
            ['Oraimo', '20000mAh Power Bank', 2800],
            ['Oraimo', 'FreePods 4 Wireless Earbuds', 3500],
            ['Anker', '20W USB-C Fast Charger', 1900],
            ['Anker', 'Braided USB-C Cable 1.8m', 950],
        ],
        'Computer Accessories' => [
            ['Logitech', 'M185 Wireless Mouse', 1400],
            ['Logitech', 'K380 Bluetooth Keyboard', 4800],
            ['SanDisk', 'Ultra 64GB USB 3.0 Flash Drive', 900],
            ['Kingston', '480GB A400 SATA SSD', 4600],
        ],
    ];

    public function run(): void
    {
        $number = 0;

        foreach (self::CATALOGUE as $categoryName => $products) {
            $category = Category::firstOrCreate(['slug' => Str::slug($categoryName)], ['name' => $categoryName]);

            foreach ($products as $index => [$brandName, $name, $price]) {
                $brand = Brand::firstOrCreate(['slug' => Str::slug($brandName)], ['name' => $brandName]);
                $number++;

                $product = Product::updateOrCreate(
                    ['sku' => sprintf('SAMPLE-%03d', $number)],
                    [
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'name' => "{$brandName} {$name}",
                        'slug' => Str::slug("{$brandName} {$name}"),
                        'short_description' => "<p>Sample listing for {$brandName} {$name}.</p>",
                        'description' => "<p>Sample listing for {$brandName} {$name}. Replace with real product details before selling.</p>",
                        'price' => $price,
                        'regular_price' => $price,
                        'currency' => 'KES',
                        'stock_quantity' => 25,
                        'is_active' => true,
                        'is_featured' => $index === 0,
                    ],
                );

                $product->categories()->syncWithoutDetaching([$category->id]);
            }
        }
    }
}
