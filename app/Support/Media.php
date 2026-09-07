<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Media
{
    /**
     * Store an uploaded file to the public disk and return its relative path.
     */
    public static function storeImage(UploadedFile $file, string $folder): string
    {
        $name = Str::random(24).'.'.$file->getClientOriginalExtension();

        return $file->storeAs($folder, $name, 'public');
    }

    /**
     * Store a private document and return its relative path on the local disk.
     */
    public static function storeDocument(UploadedFile $file, string $folder): string
    {
        $name = Str::random(24).'.'.$file->getClientOriginalExtension();

        return $file->storeAs($folder, $name, 'local');
    }
}
