<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        $userRole = Role::where('slug', 'user')->first();

        $tenants = Tenant::where('is_active', true)->get();

        foreach ($tenants as $tenant) {
            $admin = User::updateOrCreate(
                [
                    'email' => "admin@{$tenant->tenant_code}.com",
                    'tenant_id' => $tenant->id,
                ],
                [
                    'name' => "{$tenant->name} Admin",
                    'password' => Hash::make('password'),
                ]
            );
            $admin->roles()->sync([$adminRole->id]);

            $manager = User::updateOrCreate(
                [
                    'email' => "manager@{$tenant->tenant_code}.com",
                    'tenant_id' => $tenant->id,
                ],
                [
                    'name' => "{$tenant->name} Manager",
                    'password' => Hash::make('password'),
                ]
            );
            $manager->roles()->sync([$managerRole->id]);

            $user = User::updateOrCreate(
                [
                    'email' => "user@{$tenant->tenant_code}.com",
                    'tenant_id' => $tenant->id,
                ],
                [
                    'name' => "{$tenant->name} User",
                    'password' => Hash::make('password'),
                ]
            );
            $user->roles()->sync([$userRole->id]);

            $this->command->info("Users created for tenant: {$tenant->name}");
        }

        $this->command->info('Users seeded successfully!');
    }
}
