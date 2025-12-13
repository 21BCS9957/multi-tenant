<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Removed EnsureFrontendRequestsAreStateful to allow pure token-based auth without CSRF
        // $middleware->api(prepend: [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);

        $middleware->alias([
            'tenant.identify' => \App\Http\Middleware\TenantIdentificationMiddleware::class,
            'tenant.active' => \App\Http\Middleware\BlockInactiveTenantMiddleware::class,
            'tenant.database' => \App\Http\Middleware\DynamicDatabaseSwitcherMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated. Please provide a valid authentication token.',
                    'error' => 'Authentication required'
                ], 401);
            }
        });
    })->create();
