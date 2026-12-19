<?php

declare(strict_types=1);

use App\Http\Controllers\V1\Application\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('application')->group(function () {
    Route::post('/', [ApplicationController::class, 'store'])->middleware('auth:sanctum');
});
