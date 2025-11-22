<?php

return [
    'isolation_strategy' => env('TENANT_ISOLATION_STRATEGY', 'shared'),
    
    'shared_database' => [
        'name' => env('TENANT_SHARED_DB_NAME', 'multitenant_shared'),
    ],
    
    'master_database' => [
        'connection' => env('DB_CONNECTION', 'mysql'),
    ],
    
    'identification' => [
        'query_parameter' => 'tenant',
        'header_name' => 'X-Tenant',
    ],
];
