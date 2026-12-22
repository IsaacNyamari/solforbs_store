<?php

namespace App\Services\Exports;

use App\Support\Letterhead;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;

class ExcelExportRenderer
{
    /**
     * Renders the document as an .xlsx workbook on the letterhead and returns its bytes.
     */
    public function render(ExportDocument $document): string
    {
        return ExcelFacade::raw(new LetterheadSpreadsheet($document, Letterhead::details(), now()), Excel::XLSX);
    }
}
