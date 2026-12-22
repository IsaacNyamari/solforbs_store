<?php

namespace App\Console\Commands;

use App\Services\SitemapGenerator;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rebuild the XML sitemaps (index, pages, categories, brands and products)';

    public function handle(SitemapGenerator $sitemaps): int
    {
        $summary = $sitemaps->generate();

        $this->table(['Sitemap', 'URLs', 'Address'], collect($summary)->map(fn (array $part, string $name) => [
            $name, number_format($part['urls']), $part['url'],
        ])->values()->all());

        $this->info('Sitemaps generated.');

        return self::SUCCESS;
    }
}
