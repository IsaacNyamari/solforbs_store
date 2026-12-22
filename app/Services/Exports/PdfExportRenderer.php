<?php

namespace App\Services\Exports;

use App\Support\Letterhead;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportRenderer
{
    /**
     * Renders the document on the letterhead and returns the PDF bytes.
     */
    public function render(ExportDocument $document): string
    {
        $pdf = Pdf::loadView('exports.document', [
            'document' => $document,
            'letterhead' => Letterhead::details(),
            'printedAt' => now(),
        ])
            ->setPaper('a4', $document->landscape ? 'landscape' : 'portrait')
            ->setOption(['default_font' => 'DejaVu Sans', 'enable_remote' => false]);

        // Page numbers need the final page count, so they are drawn after layout.
        $dompdf = $pdf->getDomPDF();
        $dompdf->render();
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans');
        $canvas->page_text($canvas->get_width() - 90, $canvas->get_height() - 24, 'Page {PAGE_NUM} of {PAGE_COUNT}', $font, 7, [0.63, 0.63, 0.67]);

        return (string) $dompdf->output();
    }
}
