# Connecting Your Laravel App to Supabase PostgreSQL

## 🎯 Goal
Connect your local Laravel Multi-Tenant app to Supabase's cloud PostgreSQL database instead of SQLite.

---

## ✅ Prerequisites Check
- ✅ PHP PostgreSQL extension installed (pdo_pgsql)
- ✅ Supabase project created: `https://lyqqsnyujxdhayxkcryz.supabase.co`

---

## 📋 Step-by-Step Guide

### Step 1: Get Your Supabase Database Credentials

1. **Go to Supabase Dashboard:**
   - Visit: https://app.supabase.com
   - Login to your account
   - Select your project

2. **Get Database Connection Info:**
   - Click **Project Settings** (gear icon in sidebar)
   - Go to **Database** section
   - Scroll to **Connection String** section
   
3. **Copy These Values:**
   ```
   Host: db.<your-project-ref>.supabase.co
   Database: postgres
   Port: 5432
   User: postgres
   Password: [the password you set when creating project]
   ```

   **Or use the Connection String (URI mode):**
   ```
   postgresql://postgres:[YOUR-PASSWORD]@db.lyqqsnyujxdhayxkcryz.supabase.co:5432/postgres
   ```

---

### Step 2: Update Your `.env` File

**Find this in your project root:**
`/Users/satyamtripathi/Documents/Multi-Tenant /.env`

**Current Configuration (SQLite):**
```env
DB_CONNECTION=sqlite
```

**Replace with (Supabase PostgreSQL):**
```env
DB_CONNECTION=pgsql
DB_HOST=db.lyqqsnyujxdhayxkcryz.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your_actual_password_here
```

> ⚠️ **Important:** Replace `your_actual_password_here` with the actual password from Supabase!

---

### Step 3: Clear Laravel Cache

Run these commands to clear configuration cache:

```bash
cd "/Users/satyamtripathi/Documents/Multi-Tenant "

php artisan config:clear
php artisan cache:clear
```

---

### Step 4: Test Database Connection

Test if Laravel can connect to Supabase:

```bash
php artisan migrate:status
```

If you see connection error, double-check:
- Password is correct
- Host URL is correct
- Port is 5432
- Database name is `postgres`

---

### Step 5: Run Migrations

Create all your tables in Supabase:

```bash
# Fresh migration with seed data
php artisan migrate:fresh --seed
```

This will:
- ✅ Create all tables (tenants, users, roles, projects, etc.)
- ✅ Seed initial data (3 tenants, users, roles, sample projects)
- ✅ Set up your multi-tenant structure in the cloud database

---

### Step 6: Verify Everything Works

**Test the API:**
```bash
# Start your local server
php artisan serve

# In another terminal, test login
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
```

**Check Database in Supabase:**
1. Go to Supabase Dashboard
2. Click **Table Editor**
3. You should see all your tables:
   - tenants
   - users
   - roles
   - projects
   - role_user
   - personal_access_tokens
   - sessions

---

## 🎉 Benefits of This Setup

✅ **Free cloud database** - No need to run PostgreSQL locally  
✅ **Persistent data** - Survives computer restarts  
✅ **Production-ready** - Same database type as production  
✅ **Accessible anywhere** - Can connect from any machine  
✅ **Supabase features** - Use Supabase dashboard to view/edit data  
✅ **Easy deployment** - When ready to deploy, just deploy Laravel app  

---

## 🔍 Troubleshooting

### Error: "could not find driver"
```bash
# Install PostgreSQL extension for PHP (Mac)
brew install php
brew install postgresql@14
pecl install pgsql
```

### Error: "Connection refused"
- Check if your IP is allowed in Supabase (it should be by default)
- Verify the host URL is correct
- Make sure you're using port 5432

### Error: "Authentication failed"
- Double-check your password
- Password might contain special characters - wrap in quotes

### Can't see tables in Supabase
- Make sure migrations ran successfully
- Check `public` schema in Supabase Table Editor

---

## 🚀 Next Steps

After connecting successfully:

1. **Keep developing locally** - Fast iteration
2. **Data stays in cloud** - Access from anywhere
3. **When ready to deploy:**
   - Deploy Laravel app to Railway/Render
   - Use same Supabase database
   - Update `.env` with production URL

---

## 📝 Quick Reference

**Supabase Project URL:** https://lyqqsnyujxdhayxkcryz.supabase.co  
**Database Host:** db.lyqqsnyujxdhayxkcryz.supabase.co  
**Database Port:** 5432  
**Database Name:** postgres  
**Database User:** postgres  

**Test Credentials (after seeding):**
- admin@acme.com / password
- manager@acme.com / password
- user@acme.com / password

---

**Need help?** Check your Supabase dashboard or Laravel logs at `storage/logs/laravel.log`
