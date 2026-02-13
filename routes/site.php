<?php

use App\Http\Controllers\Site\FileController;
use Illuminate\Support\Facades\Route;



////////////////////file_upload//////////////////////////////////////
Route::prefix('files')->group(function () {
    Route::post('/store', [FileController::class, 'store_files']);
    Route::delete('/delete/{file}', [FileController::class, 'delete_file']);
});
