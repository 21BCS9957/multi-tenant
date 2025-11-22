<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::where('is_active', true)->get();

        foreach ($tenants as $tenant) {
            $users = User::where('tenant_id', $tenant->id)->get();
            
            if ($users->isEmpty()) {
                continue;
            }

            $creator = $users->first();

            $projects = [
                [
                    'tenant_id' => $tenant->id,
                    'name' => 'Website Redesign',
                    'description' => 'Complete overhaul of company website',
                    'status' => 'active',
                    'start_date' => now()->subDays(30),
                    'end_date' => now()->addDays(60),
                    'created_by' => $creator->id,
                ],
                [
                    'tenant_id' => $tenant->id,
                    'name' => 'Mobile App Development',
                    'description' => 'Native mobile application for iOS and Android',
                    'status' => 'active',
                    'start_date' => now()->subDays(15),
                    'end_date' => now()->addDays(90),
                    'created_by' => $creator->id,
                ],
                [
                    'tenant_id' => $tenant->id,
                    'name' => 'Database Migration',
                    'description' => 'Migrate legacy database to new infrastructure',
                    'status' => 'completed',
                    'start_date' => now()->subDays(90),
                    'end_date' => now()->subDays(10),
                    'created_by' => $creator->id,
                ],
            ];

            foreach ($projects as $projectData) {
                Project::create($projectData);
            }

            $this->command->info("Projects created for tenant: {$tenant->name}");
        }

        $this->command->info('Projects seeded successfully!');
    }
}
