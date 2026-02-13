<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\FileRequest;
use App\Http\Resources\ModelHasFileResource;
use App\Models\File;
use App\Repositories\FileRepository;
use Illuminate\Http\JsonResponse;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\Response;


class FileController extends Controller
{

    private object $fileRepo;

    public function __construct()
    {
        $this->fileRepo = new FileRepository();
    }

    public function store_files(FileRequest $request): JsonResponse
    {
        $files = $this->fileRepo->store_files($request->validated());
        return $this->successResponse(ModelHasFileResource::collection($files), Response::HTTP_CREATED, ' فایل با موفقیت ذخیره شد ');
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function delete_file(File $file): JsonResponse
    {
        $file_type = $this->fileRepo->find_type($file);
        $this->fileRepo->delete_file($file, $file_type);
        return $this->successResponse('', Response::HTTP_CREATED, ' فایل با موفقیت حذف شد ');
    }

}
