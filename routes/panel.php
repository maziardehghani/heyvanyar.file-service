

<?php

use App\Http\Controllers\Panel\FileController;
use Illuminate\Support\Facades\Route;

////////////////////file//////////////////////////////////////
Route::prefix('files')->group(function () {
    Route::get('/', [FileController::class, 'index']);

});

