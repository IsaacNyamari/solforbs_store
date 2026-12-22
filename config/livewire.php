<?php

/*
|--------------------------------------------------------------------------
| Livewire overrides
|--------------------------------------------------------------------------
|
| Only the keys set here override Livewire's defaults; everything else keeps
| the package configuration. AVIF is added to the previewable types so admin
| product image uploads can be previewed with temporaryUrl().
|
*/

return [

    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK'),
        'rules' => null,
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
            'avif',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

];
