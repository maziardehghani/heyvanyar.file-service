<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\FileResource;
use App\Repositories\FileRepository;
use Illuminate\Http\JsonResponse;

class FileController extends Controller
{

    public function index():JsonResponse
    {
        $files = FileRepository::paginate();

        return response()->success(FileResource::collection($files));
    }
}
