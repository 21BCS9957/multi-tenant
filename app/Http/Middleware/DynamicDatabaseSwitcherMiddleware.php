<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DynamicDatabaseSwitcherMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = app('tenant');

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not identified.'
            ], 400);
        }

        if ($tenant->isSeparateDatabase()) {
            $connectionName = 'tenant_' . $tenant->tenant_code;
            
            Config::set('database.connections.' . $connectionName, $tenant->getDatabaseConfig());
            
            Config::set('database.default', $connectionName);
            
            DB::purge('mysql');
            DB::reconnect($connectionName);
            
            try {
                DB::connection($connectionName)->getPdo();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Unable to connect to tenant database.',
                    'message' => config('app.debug') ? $e->getMessage() : 'Database connection failed.'
                ], 500);
            }
        } else {
            // For shared database, use the default connection from .env (should be 'pgsql' for Supabase)
            // Config::set('database.default', 'sqlite'); // Old hardcoded value
            // Default connection will be used (DB_CONNECTION from .env)
        }

        return $next($request);
    }
}
