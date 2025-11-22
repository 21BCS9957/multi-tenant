<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantIdentificationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantCode = $request->query('tenant') ?? $request->header('X-Tenant');

        if (!$tenantCode) {
            return response()->json([
                'error' => 'Tenant identifier is required. Please provide ?tenant=code or X-Tenant header.'
            ], 400);
        }

        $tenant = Tenant::where('tenant_code', $tenantCode)->first();

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not found.'
            ], 404);
        }

        app()->instance('tenant', $tenant);
        $request->merge(['tenant' => $tenant]);

        return $next($request);
    }
}
