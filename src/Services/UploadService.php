<?php

declare(strict_types=1);

namespace jtgraham38\laravel\uploads\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use jtgraham38\laravel\uploads\Models\Upload;

class UploadService
{
    // upload a new file
    public function upload(Request $request, ?string $disk = null): Upload
    {
        // if disk is null, then use the config-defined disk
        if ($disk === null) {
            $disk = config('uploads.disk');
        }

        // set disk on the request
        $request->merge(['disk' => $disk]);

        // create model
        $upload = config('uploads.model')::create($request->all());

        // store file in either the public disk or the private disk
        Storage::disk($disk)->put($upload->location, $request->file('file')->getContent());

        // return model
        return $upload;
    }

    public function delete(Upload $upload): bool
    {
        // load the disk from the model
        $disk = $upload->disk;

        // delete upload from the database
        $upload->delete();

        // delete file from the storage disk
        Storage::disk($disk)->delete($upload->location);

        // return success
        return true;
    }
}
