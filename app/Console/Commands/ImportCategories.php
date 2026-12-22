<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\SanitizesImportedText;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportCategories extends Command
{
    use SanitizesImportedText;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:import
        {--source=https://rapidtech.co.ke/wp-json/wc/store/v1/products/categories : Store API endpoint to import from}
        {--per-page=100 : Number of categories to request per page}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import the full category tree (with parent/child hierarchy and descriptions) from a WooCommerce Store API endpoint';

    public function handle(): int
    {
        $source = (string) $this->option('source');
        $perPage = (int) $this->option('per-page');

        $this->info("Importing categories from {$source} ...");

        $page = 1;
        $totalPages = null;
        $fetched = [];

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

            /** @var array<int, array<string, mixed>> $categories */
            $categories = $response->json() ?? [];
            array_push($fetched, ...$categories);

            $this->info("Page {$page}/{$totalPages} fetched.");

            $page++;
        } while ($page <= $totalPages);

        $idMap = [];

        foreach ($fetched as $data) {
            $slug = Str::limit($data['slug'] ?: Str::slug($data['name']).'-'.$data['id'], 250, '');

            $category = Category::updateOrCreate(
                ['external_id' => $data['id']],
                [
                    'name' => Str::limit($this->decodeText($data['name']), 250, ''),
                    'slug' => $slug,
                    'description' => $this->sanitizeHtml((string) ($data['description'] ?? '')),
                    'image_url' => $data['image']['src'] ?? null,
                ]
            );

            $idMap[$data['id']] = $category->id;
        }

        $updated = 0;

        foreach ($fetched as $data) {
            $parentExternalId = (int) ($data['parent'] ?? 0);
            $parentId = $parentExternalId > 0 ? ($idMap[$parentExternalId] ?? null) : null;

            Category::query()->where('external_id', $data['id'])->update(['parent_id' => $parentId]);
            $updated++;
        }

        $this->info("Import complete. {$updated} categories processed.");

        return self::SUCCESS;
    }
}
