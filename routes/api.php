<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Middleware\BlockInactiveTenantMiddleware;
use App\Http\Middleware\DynamicDatabaseSwitcherMiddleware;
use App\Http\Middleware\TenantIdentificationMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([
    TenantIdentificationMiddleware::class,
    BlockInactiveTenantMiddleware::class,
    DynamicDatabaseSwitcherMiddleware::class,
])->group(function () {
    
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        
        Route::apiResource('projects', ProjectController::class);
    });
});
