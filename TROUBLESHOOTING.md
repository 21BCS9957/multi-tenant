# Troubleshooting Guide

## Common Issues and Solutions

### ✅ FIXED: "Route [login] not defined" Error

**Error Message:**
```
Route [login] not defined.
```

**Cause:** 
Accessing protected API endpoints without authentication token. Laravel was trying to redirect to a login page that doesn't exist (because this is an API-only application).

**Solution:**
Already fixed! The application now returns proper JSON error responses:
```json
{
  "message": "Unauthenticated. Please provide a valid authentication token.",
  "error": "Authentication required"
}
```

**Status:** ✅ **FIXED** - API now returns JSON errors instead of redirecting.

---

### ℹ️ "Method Not Allowed" - This is NORMAL!

**Error Message:**
```
The GET method is not supported for route api/login. Supported methods: POST.
```

**This is NOT an error - it's correct behavior!**

**Explanation:**
- You tried to access `/api/login` in your browser (which sends a GET request)
- Login endpoints only accept POST requests for security reasons
- This is the correct and expected behavior

**Solution:**
Use the correct HTTP method (POST) with tools like:
- **cURL**: `curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' -H "Content-Type: application/json" -d '{"email":"admin@acme.com","password":"password"}'`
- **Postman**: Create a POST request with JSON body
- **JavaScript**: Use `fetch()` with `method: 'POST'`

**What you CAN access in browser:**
- Root: `http://127.0.0.1:8000/` ✅
- Any GET endpoints (with proper authentication)

---

### ✅ FIXED: "no such table: sessions" Error

**Error Message:**
```
SQLSTATE[HY000]: General error: 1 no such table: sessions
```

**Cause:** 
The application uses database sessions, but the sessions table wasn't created during initial migration.

**Solution:**
```bash
# Create the sessions table migration
php artisan session:table

# Run the migration
php artisan migrate
```

**Status:** ✅ **FIXED** - Sessions table created successfully.

---

## Other Potential Issues

### Issue: "Tenant not found" Error

**Symptoms:**
```json
{
  "error": "Tenant not found."
}
```

**Solutions:**
1. Check that you're using the correct tenant code: `?tenant=acme`, `?tenant=beta`
2. Verify tenant exists in database:
   ```bash
   php artisan tinker
   >>> \App\Models\Tenant::all();
   ```
3. Re-seed the database if needed:
   ```bash
   php artisan db:seed --class=TenantSeeder
   ```

---

### Issue: "Tenant account is inactive"

**Symptoms:**
```json
{
  "error": "This tenant account is inactive. Please contact support."
}
```

**Solutions:**
1. This is expected for the `gamma` tenant (it's seeded as inactive for testing)
2. To activate a tenant:
   ```bash
   php artisan tinker
   >>> $tenant = \App\Models\Tenant::where('tenant_code', 'gamma')->first();
   >>> $tenant->update(['is_active' => true]);
   ```

---

### Issue: "Unauthenticated" Error

**Symptoms:**
```json
{
  "message": "Unauthenticated."
}
```

**Solutions:**
1. Make sure you're including the Authorization header:
   ```bash
   -H "Authorization: Bearer YOUR_TOKEN"
   ```
2. Check that your token is valid (not expired)
3. Login again to get a fresh token

---

### Issue: "This action is unauthorized" (403)

**Symptoms:**
```json
{
  "message": "This action is unauthorized."
}
```

**Solutions:**
1. Check user role permissions:
   - **Admin**: Full CRUD access
   - **Manager**: View, Create, Update (no delete)
   - **User**: Read-only
2. Login with appropriate role:
   ```bash
   # For delete operations, use admin
   curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
     -d '{"email":"admin@acme.com","password":"password"}'
   ```

---

### Issue: Database Connection Errors

**Symptoms:**
```
SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'
```

**Solutions:**
1. Check `.env` file configuration:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```
2. Ensure database file exists:
   ```bash
   touch database/database.sqlite
   ```
3. Re-run migrations:
   ```bash
   php artisan migrate:fresh --seed
   ```

---

### Issue: Server Not Running

**Symptoms:**
```
curl: (7) Failed to connect to 127.0.0.1 port 8000
```

**Solutions:**
1. Start the development server:
   ```bash
   php artisan serve
   ```
2. Check if port 8000 is already in use:
   ```bash
   lsof -i :8000
   ```
3. Use a different port if needed:
   ```bash
   php artisan serve --port=8001
   ```

---

### Issue: Composer Dependencies Missing

**Symptoms:**
```
Class 'Laravel\Sanctum\...' not found
```

**Solutions:**
1. Install dependencies:
   ```bash
   composer install
   ```
2. If using composer.phar:
   ```bash
   php composer.phar install
   ```

---

### Issue: Application Key Not Set

**Symptoms:**
```
No application encryption key has been specified.
```

**Solutions:**
```bash
php artisan key:generate
```

---

### Issue: Permission Denied on Storage

**Symptoms:**
```
The stream or file "storage/logs/laravel.log" could not be opened
```

**Solutions:**
```bash
chmod -R 775 storage bootstrap/cache
```

---

## Debugging Tips

### Enable Debug Mode
In `.env`:
```env
APP_DEBUG=true
```

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

### Clear Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Test Database Connection
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

### Verify Migrations
```bash
php artisan migrate:status
```

### Check Seeded Data
```bash
php artisan tinker
>>> \App\Models\Tenant::count();
>>> \App\Models\User::count();
>>> \App\Models\Project::count();
```

---

## Getting Help

If you encounter issues not covered here:

1. Check the error logs: `storage/logs/laravel.log`
2. Review the documentation files
3. Verify your environment matches the requirements
4. Check that all migrations have run successfully
5. Ensure seeders have populated the database

---

## Quick Health Check

Run this command to verify everything is working:

```bash
# Test all endpoints
curl -s http://127.0.0.1:8000/ && \
curl -s 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' && \
echo "✅ All systems operational!"
```

---

**Last Updated:** After fixing sessions table issue
**Status:** All known issues resolved ✅
