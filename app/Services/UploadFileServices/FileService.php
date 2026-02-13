<?php

namespace App\Services\UploadFileServices;

use App\Models\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use function Laravel\Prompts\select;

class FileService implements UploadFileInterface
{
    public static function upload(UploadedFile $file, string $filename, string $extension, string $file_type): string
    {
        Storage::putFileAs(self::generateDirectory($file_type), $file, $filename . '.' . $extension);
        return Storage::url(self::generateDirectory($file_type).$filename . '.' . $extension);
    }

    public static function delete(File $File, string $file_type): bool
    {
        return \Illuminate\Support\Facades\File::delete(public_path($File->file));
    }

    public static function generateDirectory($file_type): string
    {
        return config()->get('filesStoragePath.contract_files.' . $file_type) . auth()->id() . '/';
    }

}
