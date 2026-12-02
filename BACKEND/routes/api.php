<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstalmentController;
use App\Http\Controllers\ValidationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function(){
    Route::prefix('auth')->group(function(){
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    });

    Route::middleware('auth:sanctum')->group(function(){
        Route::post('validations', [ValidationController::class, 'create']);
        Route::get('validations', [ValidationController::class, 'index']);
        Route::get('instalment_cars', [InstalmentController::class, 'index']);
        Route::get('instalment_cars/{id}', [InstalmentController::class, 'show']);
        Route::post('applications', [ApplicationController::class, 'store']);
        Route::get('applications', [ApplicationController::class, 'index']);
    });
});
