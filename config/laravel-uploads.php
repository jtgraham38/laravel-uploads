<?php

declare(strict_types=1);
use jtgraham38\laravel\uploads\Models\Upload;
use jtgraham38\laravel\uploads\Services\UploadService;

return [

    'model' => Upload::class,
    'service' => UploadService::class,
    'disk' => env('FILESYSTEM_DISK', 'public'), // name of a disk registered in config/filesystems.php
    'validator' => [
        'rules' => [
            'filename' => 'required|string',
            'mime_type' => 'required|string',
            'location' => 'required|string',
            'size' => 'required|integer',
            'hash' => 'required|string',
            'alt_text' => 'nullable|string',
            'file' => 'required|file|max:'.((int) ceil((int) env('UPLOADS_MAX_FILE_SIZE', 1024 * 5))), // 5MB
        ],
    ],
];
