<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Middleware\BlockInactiveTenantMiddleware;
use App\Http\Middleware\DynamicDatabaseSwitcherMiddleware;
use App\Http\Middleware\TenantIdentificationMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tenant-specific routes
Route::middleware([
    TenantIdentificationMiddleware::class,
    BlockInactiveTenantMiddleware::class,
    DynamicDatabaseSwitcherMiddleware::class,
])->group(function () {
    
    // Guest routes (login)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });
    
    // Authenticated routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        // Projects routes
        Route::resource('projects', \App\Http\Controllers\Web\ProjectController::class);
    });
});
