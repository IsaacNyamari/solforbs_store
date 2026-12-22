<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Export;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportDownloadController extends Controller
{
    /**
     * Streams a finished export from private storage (admin routes only).
     */
    public function __invoke(Export $export): StreamedResponse
    {
        abort_unless($export->isDownloadable(), 404);

        return Storage::disk(Export::DISK)->download((string) $export->file_path, (string) $export->file_name);
    }
}
