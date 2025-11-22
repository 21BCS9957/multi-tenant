<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => config('app.name'),
        'version' => '1.0.0',
        'message' => 'Multi-Tenant SaaS API',
        'documentation' => 'See README.md for API documentation',
    ]);
});
