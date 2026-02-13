<?php

namespace App\Services\UploadFileServices;

use App\Models\File;
use Illuminate\Http\UploadedFile;

interface UploadFileInterface
{
    public static function upload(UploadedFile $file, string $filename, string $extension, string $file_type);

    public static function delete(File $File, string $file_type);

}
