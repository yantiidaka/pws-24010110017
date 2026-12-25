<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('provinces', ProvinceController::class)->only(['index', 'show']);
    Route::apiResource('cities', CityController::class)->only(['index', 'show']);
    Route::apiResource('districts', DistrictController::class)->only(['index', 'show']);
    Route::get('/provinces/{province}/cities', [CityController::class, 'byProvince']);
    Route::get('/cities/{city}/districts', [DistrictController::class, 'byCity']);

    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])->middleware('can:manage-provinces');

    Route::middleware('can:manage-regions')->group(function () {
        Route::apiResource('cities', CityController::class)->except(['index', 'show']);
        Route::apiResource('districts', DistrictController::class)->except(['index', 'show']);
    });

    Route::middleware('can:restore-regions')->group(function () {
        Route::post('/cities/{id}/restore', [CityController::class, 'restore']);
        Route::post('/districts/{id}/restore', [DistrictController::class, 'restore']);
    });
});