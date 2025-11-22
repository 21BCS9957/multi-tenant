# Installation Guide

## Step 1: Install Laravel

```bash
composer create-project laravel/laravel laravel-multitenant-saas
cd laravel-multitenant-saas
```

## Step 2: Configure Environment

Copy `.env.example` to `.env` and configure:

```env
APP_NAME="Multi-Tenant SaaS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# Master Database (stores tenant metadata)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multitenant_master
DB_USERNAME=root
DB_PASSWORD=

# Tenant Isolation Strategy
# Options: shared | separate
TENANT_ISOLATION_STRATEGY=shared

# If using shared strategy, this is the shared database
TENANT_SHARED_DB_NAME=multitenant_shared
```

## Step 3: Generate Application Key

```bash
php artisan key:generate
```

## Step 4: Create Databases

```sql
CREATE DATABASE multitenant_master;
CREATE DATABASE multitenant_shared;
```

## Step 5: Run Migrations

```bash
php artisan migrate --database=mysql
php artisan migrate --path=database/migrations/tenant
```

## Step 6: Seed Data

```bash
php artisan db:seed
```

## Step 7: Start Development Server

```bash
php artisan serve
```

## Testing the Application

### Create a New Tenant

```bash
php artisan tinker
```

```php
$tenant = \App\Models\Tenant::create([
    'name' => 'Acme Corporation',
    'tenant_code' => 'acme',
    'isolation_strategy' => 'shared', // or 'separate'
    'database_name' => 'multitenant_shared', // or 'acme_database'
    'is_active' => true,
]);
```

### Test API Endpoints

```bash
# Login
curl -X POST http://localhost:8000/api/login?tenant=acme \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'

# Get Projects (with token)
curl -X GET http://localhost:8000/api/projects?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create Project
curl -X POST http://localhost:8000/api/projects?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"New Project","description":"Project description"}'
```

## Running Tests

```bash
php artisan test
```

## Creating a Separate Database Tenant

```php
// Create database first
CREATE DATABASE tenant_xyz;

// Then create tenant record
$tenant = \App\Models\Tenant::create([
    'name' => 'XYZ Company',
    'tenant_code' => 'xyz',
    'isolation_strategy' => 'separate',
    'database_name' => 'tenant_xyz',
    'is_active' => true,
]);

// Run migrations for this tenant
php artisan migrate --database=tenant_xyz
```
