<?php

namespace App\Services\Exports;

/**
 * What an export contains, independent of format: the PDF and Excel
 * renderers both lay it out under the store letterhead.
 */
class ExportDocument
{
    /**
     * @param  array<int, ExportTable>  $tables
     */
    public function __construct(
        public string $title,
        public array $tables,
        public string $fileName,
        public ?string $subtitle = null,
        public bool $landscape = false,
        public bool $showPayment = false,
    ) {}

    /**
     * Data rows written, available once the document has been rendered.
     */
    public function rowCount(): int
    {
        return array_sum(array_map(fn (ExportTable $table) => $table->rowCount, $this->tables));
    }
}
