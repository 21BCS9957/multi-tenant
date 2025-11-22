# Usage Guide

## Quick Start

### 1. Initial Setup

```bash
# Clone or create Laravel project
composer create-project laravel/laravel laravel-multitenant-saas
cd laravel-multitenant-saas

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
DB_DATABASE=multitenant_master
TENANT_SHARED_DB_NAME=multitenant_shared
```

### 2. Create Databases

```sql
CREATE DATABASE multitenant_master;
CREATE DATABASE multitenant_shared;
```

### 3. Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 4. Start Development Server

```bash
php artisan serve
```

## Working with Tenants

### Understanding Tenant Strategies

#### Shared Database
- All tenants in one database
- Data separated by `tenant_id` column
- Automatic query scoping
- Best for: Small to medium tenants, cost-effective

#### Separate Database
- Each tenant has own database
- Complete isolation
- Dynamic connection switching
- Best for: Enterprise clients, compliance requirements

### Creating a New Tenant

#### Option 1: Using Tinker (Recommended for Development)

```bash
php artisan tinker
```

```php
// Shared database tenant
$tenant = \App\Models\Tenant::create([
    'name' => 'Acme Corporation',
    'tenant_code' => 'acme',
    'isolation_strategy' => 'shared',
    'database_name' => 'multitenant_shared',
    'is_active' => true,
]);

// Separate database tenant
$tenant = \App\Models\Tenant::create([
    'name' => 'XYZ Company',
    'tenant_code' => 'xyz',
    'isolation_strategy' => 'separate',
    'database_name' => 'tenant_xyz',
    'is_active' => true,
]);
```

#### Option 2: Using Seeder

Create `database/seeders/CustomTenantSeeder.php`:

```php
<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class CustomTenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::create([
            'name' => 'My Company',
            'tenant_code' => 'myco',
            'isolation_strategy' => 'shared',
            'database_name' => 'multitenant_shared',
            'is_active' => true,
        ]);
    }
}
```

```bash
php artisan db:seed --class=CustomTenantSeeder
```

### Creating Users for a Tenant

```php
php artisan tinker
```

```php
$tenant = \App\Models\Tenant::where('tenant_code', 'acme')->first();

// Create admin user
$admin = \App\Models\User::create([
    'tenant_id' => $tenant->id,
    'name' => 'John Admin',
    'email' => 'john@acme.com',
    'password' => bcrypt('password123'),
]);

// Assign admin role
$adminRole = \App\Models\Role::where('slug', 'admin')->first();
$admin->roles()->attach($adminRole->id);

// Create manager user
$manager = \App\Models\User::create([
    'tenant_id' => $tenant->id,
    'name' => 'Jane Manager',
    'email' => 'jane@acme.com',
    'password' => bcrypt('password123'),
]);

$managerRole = \App\Models\Role::where('slug', 'manager')->first();
$manager->roles()->attach($managerRole->id);
```

## API Usage Examples

### Authentication

```bash
# Login as admin
curl -X POST http://localhost:8000/api/login?tenant=acme \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@acme.com",
    "password": "password"
  }'

# Response includes token
{
  "success": true,
  "data": {
    "user": {...},
    "token": "1|abc123xyz..."
  }
}
```

### Managing Projects

```bash
# Set your token
TOKEN="1|abc123xyz..."

# List all projects
curl -X GET "http://localhost:8000/api/projects?tenant=acme" \
  -H "Authorization: Bearer $TOKEN"

# Create project (Admin or Manager)
curl -X POST "http://localhost:8000/api/projects?tenant=acme" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Website Redesign",
    "description": "Complete website overhaul",
    "status": "active",
    "start_date": "2024-01-01",
    "end_date": "2024-06-30"
  }'

# Update project (Admin or Manager)
curl -X PUT "http://localhost:8000/api/projects/1?tenant=acme" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "status": "completed"
  }'

# Delete project (Admin only)
curl -X DELETE "http://localhost:8000/api/projects/1?tenant=acme" \
  -H "Authorization: Bearer $TOKEN"
```

### Search and Filter

```bash
# Search projects
curl -X GET "http://localhost:8000/api/projects?tenant=acme&search=website" \
  -H "Authorization: Bearer $TOKEN"

# Filter by status
curl -X GET "http://localhost:8000/api/projects?tenant=acme&status=active" \
  -H "Authorization: Bearer $TOKEN"

# Pagination
curl -X GET "http://localhost:8000/api/projects?tenant=acme&per_page=10" \
  -H "Authorization: Bearer $TOKEN"
```

## Role-Based Access Control

### Role Permissions

| Action | Admin | Manager | User |
|--------|-------|---------|------|
| View Projects | ✅ | ✅ | ✅ |
| Create Projects | ✅ | ✅ | ❌ |
| Update Projects | ✅ | ✅ | ❌ |
| Delete Projects | ✅ | ❌ | ❌ |

### Testing Permissions

```bash
# Login as different users
# Admin
curl -X POST "http://localhost:8000/api/login?tenant=acme" \
  -d '{"email":"admin@acme.com","password":"password"}'

# Manager
curl -X POST "http://localhost:8000/api/login?tenant=acme" \
  -d '{"email":"manager@acme.com","password":"password"}'

# User
curl -X POST "http://localhost:8000/api/login?tenant=acme" \
  -d '{"email":"user@acme.com","password":"password"}'
```

## Switching Between Tenants

```bash
# Access Acme tenant
curl -X GET "http://localhost:8000/api/projects?tenant=acme" \
  -H "Authorization: Bearer $ACME_TOKEN"

# Access Beta tenant
curl -X GET "http://localhost:8000/api/projects?tenant=beta" \
  -H "Authorization: Bearer $BETA_TOKEN"

# Each tenant sees only their own data
```

## Testing Tenant Isolation

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run specific test
php artisan test --filter=TenantIsolationTest
php artisan test --filter=ProjectRBACTest
```

## Common Tasks

### Deactivate a Tenant

```php
php artisan tinker
```

```php
$tenant = \App\Models\Tenant::where('tenant_code', 'acme')->first();
$tenant->update(['is_active' => false]);
```

Now requests to `?tenant=acme` will return 403 Forbidden.

### Change Tenant Strategy

```php
// Switch from shared to separate
$tenant = \App\Models\Tenant::where('tenant_code', 'acme')->first();
$tenant->update([
    'isolation_strategy' => 'separate',
    'database_name' => 'tenant_acme',
]);

// Remember to create the database and migrate
```

### Add Custom Permissions

```php
$role = \App\Models\Role::where('slug', 'manager')->first();
$permissions = $role->permissions;
$permissions[] = 'reports.view';
$role->update(['permissions' => $permissions]);
```

### Bulk Create Projects

```php
$tenant = \App\Models\Tenant::where('tenant_code', 'acme')->first();
$user = \App\Models\User::where('tenant_id', $tenant->id)->first();

for ($i = 1; $i <= 10; $i++) {
    \App\Models\Project::create([
        'tenant_id' => $tenant->id,
        'name' => "Project $i",
        'description' => "Description for project $i",
        'status' => 'active',
        'created_by' => $user->id,
    ]);
}
```

## Troubleshooting

### "Tenant not found" Error
- Verify tenant_code is correct
- Check tenant exists in database
- Ensure using correct query parameter: `?tenant=code`

### "Tenant account is inactive" Error
- Tenant has been deactivated
- Update `is_active` to true in database

### "This action is unauthorized" Error
- User doesn't have required role
- Check user's roles: `$user->roles`
- Verify policy permissions

### Cross-Tenant Data Leakage
- Ensure `BelongsToTenant` trait is used on models
- Verify global scope is applied
- Check middleware is registered
- Test with `TenantIsolationTest`

## Best Practices

1. **Always specify tenant** in every request
2. **Use environment variables** for sensitive data
3. **Test RBAC** before deploying
4. **Monitor logs** for unauthorized access attempts
5. **Regular backups** of all tenant databases
6. **Use transactions** for multi-step operations
7. **Validate input** at multiple layers
8. **Cache tenant metadata** for performance
9. **Document custom permissions** for your team
10. **Test tenant isolation** thoroughly
