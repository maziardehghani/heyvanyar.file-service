<?php

namespace App\Repositories;


use App\Models\File;
use App\Models\Model_has_files;
use App\Services\UploadFileServices\ArvanCloudService;
use App\Services\UploadFileServices\MediaServices;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class FileRepository
{

    public static function  paginate()
    {
        return File::query()->latest()->paginate(10);
    }

    public static function store_files(array $data): array
    {
        $files = [];
        foreach ($data['files'] as $key => $file) {
            $files[$key] = Model_has_files::create([
                Model_has_files::FILEABLE_ID => $data['model_id'],
                Model_has_files::FILEABLE_TYPE => $this->get_class($data['model_type']),
                Model_has_files::FILE_ID => (new MediaServices())->upload($file, $data['model_type']),

            ]);
        }
        return $files;
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function delete_file($file, $file_type): void
    {
        $file->delete();
        MediaServices::delete($file, $file_type);
        Model_has_files::firstWhere(Model_has_files::FILE_ID, $file->id)->delete();

    }


    public static function get_class($model_type): string
    {
        return "App\Models\\" . ucfirst($model_type);
    }

    public static function get_type($model_class): string
    {
        return strtolower(trim($model_class, "App\Models\\"));
    }

    public static function find_type($file): string
    {
        $model_class = Model_has_files::firstWhere(Model_has_files::FILE_ID, $file->id)->fileable_type;
        return $this->get_type($model_class);

    }

    public static function store_user_files($data, $file_type): array
    {
        $result = [];
        foreach ($data->validated('files') as $key => $file) {
            $result[$key] = File::create([
                File::USER_ID => auth()->id(),
                File::TYPE => $this->get_mimeType($file),
                File::ORIGINAL_NAME => $file->getClientOriginalName(),
                File::FILE => ArvanCloudService::upload($file, uniqid(), $file->getClientOriginalExtension(), $file_type),
                File::SIZE => $file->getSize()
            ]);
        }
        return $result;
    }

    public static function get_mimeType($file): string
    {
        return explode('/', $file->getMimeType())[0];
    }

    public static function get_user_files(): object
    {
        return File::where(File::USER_ID, auth()->id())->latest()->get();
    }


    public static function add_files_to_contract(array $files_id, $contract): void
    {
        foreach ($files_id as $file_id) {
            Model_has_files::firstOrCreate([
                Model_has_files::FILE_ID => $file_id,
                Model_has_files::FILEABLE_ID => $contract->id,
            ], [
                Model_has_files::FILEABLE_ID => $contract->id,
                Model_has_files::FILEABLE_TYPE => 'App\Model\Contract',
                Model_has_files::FILE_ID => $file_id,
            ]);
        }
    }


}
