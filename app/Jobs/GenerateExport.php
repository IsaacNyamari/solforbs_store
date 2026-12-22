<?php

namespace App\Jobs;

use App\Events\ExportFinished;
use App\Models\Export;
use App\Services\Exports\ExcelExportRenderer;
use App\Services\Exports\ExportCatalog;
use App\Services\Exports\PdfExportRenderer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Builds one requested export file. The full catalogue as a PDF is a couple
 * of hundred pages and takes a minute or more, so exports run on their own
 * queue connection (long retry_after) served by a single dedicated worker:
 * one export renders at a time and a slow one is never picked up twice.
 */
class GenerateExport implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 900;

    public function __construct(public int $exportId)
    {
        $this->onConnection(config('queue.exports_connection'))->onQueue('exports');
    }

    public function handle(ExportCatalog $catalog, PdfExportRenderer $pdf, ExcelExportRenderer $excel): void
    {
        $export = Export::query()->find($this->exportId);

        if (! $export || $export->isFinished()) {
            return;
        }

        $export->update(['status' => Export::STATUS_PROCESSING]);

        ini_set('memory_limit', '1024M');

        $document = $catalog->build($export->dataset, $export->options ?? [], compact: $export->format === Export::FORMAT_PDF);
        $contents = $export->format === Export::FORMAT_PDF ? $pdf->render($document) : $excel->render($document);

        $fileName = Str::slug(config('app.name')).'-'.$document->fileName.'-'.now()->format('Y-m-d').'.'.$export->format;
        $path = 'exports/'.$export->id.'-'.Str::random(12).'.'.$export->format;
        Storage::disk(Export::DISK)->put($path, $contents);

        $export->update([
            'status' => Export::STATUS_COMPLETED,
            'file_path' => $path,
            'file_name' => $fileName,
            'row_count' => $document->rowCount(),
            'completed_at' => now(),
        ]);

        ExportFinished::dispatch($export);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Export failed.', ['export_id' => $this->exportId, 'error' => $exception?->getMessage()]);

        $export = Export::query()->find($this->exportId);

        if ($export === null) {
            return;
        }

        $export->update([
            'status' => Export::STATUS_FAILED,
            'error' => Str::limit((string) $exception?->getMessage(), 500),
        ]);

        ExportFinished::dispatch($export);
    }
}
