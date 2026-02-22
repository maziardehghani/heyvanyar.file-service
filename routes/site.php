<?php

use App\Http\Controllers\Admin\FileController;
use Illuminate\Support\Facades\Route;


/////////////////////////Files///////////////////////////

    Route::post('/store', [FileController::class, 'store'])
        ->name('files.store');


    Route::post('/replace', [FileController::class, 'replace'])
        ->name('files.replace');


    Route::delete('/delete/{media}', [FileController::class, 'delete'])
        ->name('files.delete');


    Route::get('/download/{media}', [FileController::class, 'downloadFile'])
        ->name('files.downloadFile');
