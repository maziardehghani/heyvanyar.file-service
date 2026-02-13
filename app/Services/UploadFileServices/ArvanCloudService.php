<?php

namespace App\Services\UploadFileServices;

use App\Models\File;
use Aws\S3\S3Client;
use Illuminate\Http\UploadedFile;

class ArvanCloudService implements UploadFileInterface
{
    public static function upload(UploadedFile $file, string $filename, string $extension, string $file_type)
    {
        $client = self::Authentication();

            $response = $client->putObject([
                'Bucket' => env('ARVAN_CLOUD_BUCKET'),
                'Key' => self::generateDirectory($file_type).$filename,
                'SourceFile' => $file,
            ]);
            $client->putObjectAcl([
                'ACL' => 'public-read', // or private
                'Bucket' => env('ARVAN_CLOUD_BUCKET'),
                 'Key' => self::generateDirectory($file_type).$filename,
            ]);

            return $response['ObjectURL'] ;
    }

    public static function delete(File $File, string $file_type)
    {
//        $client = self::Authentication();
//
//        $object = $client->deleteObject ([
//            'Bucket' => env('ARVAN_CLOUD_BUCKET'),
//            'Key' => self::generateDirectory($file_type).$File->filename,
//        ]);
    }


    private static function Authentication(): S3Client
    {

        return new S3Client([
            'region' => 'me-south-1',
            'version' => '2006-03-01',
            'endpoint' => env('ARVAN_CLOUD_ENDPOINT'),
            'credentials' => [
                'key' => env('AWS_KEY'),
                'secret' => env('AWS_SECRET_KEY')
            ],
            'use_path_style_endpoint' => true
        ]);

    }
    public static function generateDirectory($file_type): string
    {
        return $file_type .'/'. auth()->id() . '/';
    }
}
