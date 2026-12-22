<?php

namespace App\Services\Exports;

use Closure;

/**
 * One table in an export. Rows are produced lazily so large catalogues are
 * streamed instead of loaded into memory at once. A row shaped
 * ['_section' => 'Name'] starts a new group (e.g. a category on the price list).
 */
class ExportTable
{
    /**
     * Data rows (not section headings) produced by the last pass over rows().
     */
    public int $rowCount = 0;

    /**
     * @param  array<int, array{label: string, type?: 'text'|'money'|'int'|'date'|'percent', width?: int}>  $columns  width is the Excel column width.
     * @param  Closure(): iterable<int, array<int|string, mixed>>  $rows
     */
    public function __construct(
        public array $columns,
        public Closure $rows,
        public ?string $heading = null,
        public ?string $footnote = null,
    ) {}

    /**
     * @return \Generator<int, array<int|string, mixed>>
     */
    public function rows(): \Generator
    {
        $this->rowCount = 0;

        foreach (($this->rows)() as $row) {
            if (! self::isSection($row)) {
                $this->rowCount++;
            }

            yield $row;
        }
    }

    /**
     * @param  array<int|string, mixed>  $row
     */
    public static function isSection(array $row): bool
    {
        return array_key_exists('_section', $row);
    }

    public function type(int $column): string
    {
        return $this->columns[$column]['type'] ?? 'text';
    }

    public function isNumeric(int $column): bool
    {
        return in_array($this->type($column), ['money', 'int', 'percent'], true);
    }

    /**
     * Text for PDF cells.
     */
    public function display(int $column, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return match ($this->type($column)) {
            'money' => number_format((float) $value, 2),
            'int' => number_format((int) $value),
            'percent' => number_format((float) $value, 1).'%',
            default => (string) $value,
        };
    }
}
