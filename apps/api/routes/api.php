<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\MeController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Property\ListPropertiesController;
use App\Http\Controllers\Api\V1\Property\ShowPropertyController;
use App\Http\Controllers\Api\V1\Provider\CreatePropertyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', RegisterController::class);
        Route::post('login', LoginController::class);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', MeController::class);
            Route::post('logout', LogoutController::class);
        });
    });

    Route::get('properties', ListPropertiesController::class);
    Route::get('properties/{publicId}', ShowPropertyController::class);

    Route::prefix('provider')
        ->middleware('auth:sanctum')
        ->group(function () {
            Route::post('properties', CreatePropertyController::class);
        });
});
