<?php

namespace App\Services\UploadFileServices;

use App\Models\File;
use App\Models\Model_has_files;
use Exception;
use Illuminate\Http\UploadedFile;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use function Laravel\Prompts\select;


class MediaServices
{
    private static UploadedFile $file;
    private static string $file_type;

    private static string $extension;
    private static string $type;


    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws Exception
     */
    public static function upload(UploadedFile $file, string $file_type)
    {
        self::$file = $file;
        self::$file_type = $file_type;
        self::$extension = self::get_extension();
        self::$type = self::get_type();


        foreach (config()->get('Media.ArvanCloudService') as $key => $service) {
            if (in_array(self::$extension, $service['extension'])) {
                return self::uploadByHandler($service['handler']);
            }
        }
        throw new Exception('file type exception');
    }

    public static function delete(File $File, string $file_type): void
    {
        foreach (config()->get('Media.ArvanCloudService') as $service) {
            $service['handler']::delete($File, $file_type);
        }
    }

    private static function uploadByHandler($service)
    {
        $File = new File();
        $File->user_id = auth()->id();
        $File->file = $service::upload(self::$file, uniqid(), self::$extension, self::$file_type);
        $File->original_name = self::$file->getClientOriginalName();
        $File->size = self::$file->getSize();
        $File->type = self::$type;
        $File->save();

        return $File->id;

    }

    private static function get_type(): string
    {
        return explode('/', self::$file->getMimeType())[0];
    }

    private static function get_extension(): string
    {
        return strtolower(self::$file->getClientOriginalExtension());
    }


}
