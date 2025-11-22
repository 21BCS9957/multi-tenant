<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockInactiveTenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = app('tenant');

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not identified.'
            ], 400);
        }

        if (!$tenant->is_active) {
            return response()->json([
                'error' => 'This tenant account is inactive. Please contact support.',
                'tenant' => $tenant->tenant_code,
            ], 403);
        }

        return $next($request);
    }
}
