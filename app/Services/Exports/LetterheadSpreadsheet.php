<?php

namespace App\Services\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * One worksheet laid out like the PDF: logo and contact details, a title
 * bar, then each table with a styled header, category rows and KES number
 * formats. Cells are written in the AfterSheet event so the whole layout
 * is under our control.
 */
class LetterheadSpreadsheet implements FromArray, WithDrawings, WithEvents, WithTitle
{
    private const BRAND = 'FF0F766E';

    private const BRAND_LIGHT = 'FFF0FDFA';

    private const HEADER_FILL = 'FFF4F4F5';

    private const MONEY_FORMAT = '#,##0.00';

    private const INT_FORMAT = '#,##0';

    /**
     * @param  array{name: string, tagline: ?string, address: ?string, phone: ?string, email: ?string, website: string, payment: string, delivery: string, logo_path: ?string}  $letterhead
     */
    public function __construct(
        protected ExportDocument $document,
        protected array $letterhead,
        protected \DateTimeInterface $printedAt,
    ) {}

    /**
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        return [];
    }

    public function title(): string
    {
        return mb_substr((string) preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $this->document->title), 0, 31);
    }

    /**
     * @return BaseDrawing|array<int, BaseDrawing>
     */
    public function drawings(): BaseDrawing|array
    {
        if ($this->letterhead['logo_path'] === null) {
            return [];
        }

        $drawing = new Drawing;
        $drawing->setName('Logo');
        $drawing->setPath($this->letterhead['logo_path']);
        $drawing->setHeight(64);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(4);
        $drawing->setOffsetY(4);

        return $drawing;
    }

    /**
     * @return array<string, callable>
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn (AfterSheet $event) => $this->build($event->sheet->getDelegate()),
        ];
    }

    protected function build(Worksheet $sheet): void
    {
        $columns = max(2, ...array_map(fn (ExportTable $table) => count($table->columns), $this->document->tables));
        $last = Coordinate::stringFromColumnIndex($columns);

        $this->setColumnWidths($sheet, $columns);
        $this->writeLetterhead($sheet, $columns, $last);

        $row = 9;
        $firstHeaderRow = null;

        foreach ($this->document->tables as $table) {
            if ($table->heading) {
                $sheet->setCellValue("A{$row}", mb_strtoupper($table->heading));
                $sheet->getStyle("A{$row}")->getFont()->setBold(true)->getColor()->setARGB(self::BRAND);
                $row++;
            }

            $tableLast = Coordinate::stringFromColumnIndex(count($table->columns));
            $firstHeaderRow ??= $row;

            foreach ($table->columns as $index => $column) {
                $sheet->setCellValue([$index + 1, $row], $column['label']);
            }

            $header = $sheet->getStyle("A{$row}:{$tableLast}{$row}");
            $header->getFont()->setBold(true)->setSize(9);
            $header->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::HEADER_FILL);
            $header->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB('FFD4D4D8');
            $this->alignNumericColumns($sheet, $table, $row, $row);
            $row++;

            $dataStart = $row;

            foreach ($table->rows() as $values) {
                if (ExportTable::isSection($values)) {
                    $sheet->setCellValue("A{$row}", $values['_section']);
                    $sheet->mergeCells("A{$row}:{$tableLast}{$row}");
                    $style = $sheet->getStyle("A{$row}:{$tableLast}{$row}");
                    $style->getFont()->setBold(true)->getColor()->setARGB('FF115E59');
                    $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::BRAND_LIGHT);
                } else {
                    $sheet->fromArray([array_values(array_slice($values, 0, count($table->columns)))], null, "A{$row}", true);
                }

                $row++;
            }

            if ($row > $dataStart) {
                $this->formatColumns($sheet, $table, $dataStart, $row - 1);
            }

            if ($table->footnote) {
                $sheet->setCellValue("A{$row}", $table->footnote);
                $sheet->getStyle("A{$row}")->getFont()->setItalic(true)->getColor()->setARGB('FF52525B');
                $row++;
            }

            $row++;
        }

        if ($this->document->showPayment) {
            $this->writePayment($sheet, $row, $last);
        }

        if ($firstHeaderRow !== null && count($this->document->tables) === 1) {
            $sheet->freezePane('A'.($firstHeaderRow + 1));
            $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($firstHeaderRow, $firstHeaderRow);
        }

        $sheet->getPageSetup()
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setOrientation($this->document->landscape ? PageSetup::ORIENTATION_LANDSCAPE : PageSetup::ORIENTATION_PORTRAIT)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getHeaderFooter()->setOddFooter('&L&8'.$this->letterhead['name'].' · '.$this->document->title.'&R&8Page &P of &N');
        $sheet->setSelectedCell('A1');
    }

    protected function writeLetterhead(Worksheet $sheet, int $columns, string $last): void
    {
        foreach (range(1, 4) as $line) {
            $sheet->getRowDimension($line)->setRowHeight(15);
        }

        if ($this->letterhead['logo_path'] === null) {
            $sheet->setCellValue('A1', $this->letterhead['name']);
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18)->getColor()->setARGB(self::BRAND);
        }

        if ($this->letterhead['tagline']) {
            $sheet->setCellValue('A5', $this->letterhead['tagline']);
            $sheet->getStyle('A5')->getFont()->setItalic(true)->setSize(9)->getColor()->setARGB(self::BRAND);
        }

        $contact = array_filter([
            'Address' => $this->letterhead['address'],
            'Tel' => $this->letterhead['phone'],
            'Email' => $this->letterhead['email'],
            'Web' => $this->letterhead['website'],
        ]);

        $labelColumn = Coordinate::stringFromColumnIndex($columns - 1);
        $line = 1;

        foreach ($contact as $label => $value) {
            $sheet->setCellValue("{$labelColumn}{$line}", $label);
            $sheet->setCellValueExplicit("{$last}{$line}", (string) $value, DataType::TYPE_STRING);
            $sheet->getStyle("{$labelColumn}{$line}")->getFont()->setBold(true)->setSize(9)->getColor()->setARGB(self::BRAND);
            $sheet->getStyle("{$labelColumn}{$line}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("{$last}{$line}")->getFont()->setSize(9);
            $line++;
        }

        $sheet->setCellValue('A6', $this->letterhead['name'].' - '.$this->document->title);
        $sheet->mergeCells("A6:{$last}6");
        $sheet->getRowDimension(6)->setRowHeight(24);
        $title = $sheet->getStyle("A6:{$last}6");
        $title->getFont()->setBold(true)->setSize(13)->getColor()->setARGB('FFFFFFFF');
        $title->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::BRAND);
        $title->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A7', (string) $this->document->subtitle);
        $sheet->setCellValue("{$last}7", $this->printedAt->format('d M Y'));
        $sheet->getStyle("A7:{$last}7")->getFont()->setSize(9)->getColor()->setARGB('FF71717A');
        $sheet->getStyle("{$last}7")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A7:{$last}7")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setARGB(self::BRAND);
    }

    protected function writePayment(Worksheet $sheet, int $row, string $last): void
    {
        $lines = array_merge(['HOW TO PAY'], preg_split('/\R/', $this->letterhead['payment']) ?: [], ['Order online at '.$this->letterhead['website'], '', 'DELIVERY', $this->letterhead['delivery']]);
        $start = $row;

        foreach ($lines as $index => $text) {
            $sheet->setCellValue("A{$row}", $text);
            $sheet->mergeCells("A{$row}:{$last}{$row}");

            if ($text === 'HOW TO PAY' || $text === 'DELIVERY') {
                $sheet->getStyle("A{$row}")->getFont()->setBold(true)->getColor()->setARGB(self::BRAND);
            }

            $row++;
        }

        $sheet->getStyle("A{$start}:{$last}".($row - 1))->getBorders()->getOutline()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setARGB(self::BRAND);
    }

    protected function setColumnWidths(Worksheet $sheet, int $columns): void
    {
        foreach (range(1, $columns) as $index) {
            $widths = array_map(fn (ExportTable $table) => $table->columns[$index - 1]['width'] ?? 0, $this->document->tables);
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index))->setWidth(max(12, ...$widths));
        }
    }

    protected function alignNumericColumns(Worksheet $sheet, ExportTable $table, int $from, int $to): void
    {
        foreach (array_keys($table->columns) as $index) {
            if ($table->isNumeric($index)) {
                $column = Coordinate::stringFromColumnIndex($index + 1);
                $sheet->getStyle("{$column}{$from}:{$column}{$to}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
        }
    }

    protected function formatColumns(Worksheet $sheet, ExportTable $table, int $from, int $to): void
    {
        foreach (array_keys($table->columns) as $index) {
            $format = match ($table->type($index)) {
                'money' => self::MONEY_FORMAT,
                'int' => self::INT_FORMAT,
                default => null,
            };

            if ($format !== null) {
                $column = Coordinate::stringFromColumnIndex($index + 1);
                $sheet->getStyle("{$column}{$from}:{$column}{$to}")->getNumberFormat()->setFormatCode($format);
            }
        }

        $this->alignNumericColumns($sheet, $table, $from, $to);
    }
}
