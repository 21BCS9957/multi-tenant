<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'name' => 'Acme Corporation',
                'tenant_code' => 'acme',
                'isolation_strategy' => 'shared',
                'database_name' => env('TENANT_SHARED_DB_NAME', 'multitenant_shared'),
                'is_active' => true,
                'metadata' => [
                    'industry' => 'Technology',
                    'size' => 'Enterprise',
                ],
            ],
            [
                'name' => 'Beta Industries',
                'tenant_code' => 'beta',
                'isolation_strategy' => 'shared',
                'database_name' => env('TENANT_SHARED_DB_NAME', 'multitenant_shared'),
                'is_active' => true,
                'metadata' => [
                    'industry' => 'Manufacturing',
                    'size' => 'Medium',
                ],
            ],
            [
                'name' => 'Gamma Solutions',
                'tenant_code' => 'gamma',
                'isolation_strategy' => 'shared',
                'database_name' => env('TENANT_SHARED_DB_NAME', 'multitenant_shared'),
                'is_active' => false,
                'metadata' => [
                    'industry' => 'Consulting',
                    'size' => 'Small',
                ],
            ],
        ];

        foreach ($tenants as $tenantData) {
            Tenant::updateOrCreate(
                ['tenant_code' => $tenantData['tenant_code']],
                $tenantData
            );
        }

        $this->command->info('Tenants seeded successfully!');
    }
}
