<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Full access to all resources',
                'permissions' => [
                    'projects.view',
                    'projects.create',
                    'projects.update',
                    'projects.delete',
                    'users.view',
                    'users.create',
                    'users.update',
                    'users.delete',
                ],
            ],
            [
                'name' => 'Manager',
                'slug' => 'manager',
                'description' => 'Can create and edit but cannot delete',
                'permissions' => [
                    'projects.view',
                    'projects.create',
                    'projects.update',
                    'users.view',
                ],
            ],
            [
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Read-only access',
                'permissions' => [
                    'projects.view',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }

        $this->command->info('Roles seeded successfully!');
    }
}
