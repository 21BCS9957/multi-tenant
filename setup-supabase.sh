#!/bin/bash
# Supabase Database Setup Script

echo "🔧 Setting up Supabase PostgreSQL connection..."
echo ""

# Clear Laravel caches
echo "Clearing Laravel configuration cache..."
php artisan config:clear
php artisan cache:clear

echo ""
echo "✅ Cache cleared!"
echo ""

# Test database connection
echo "Testing database connection..."
php artisan migrate:status

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ Database connection successful!"
    echo ""
    echo "Running migrations and seeders..."
    php artisan migrate:fresh --seed
    
    if [ $? -eq 0 ]; then
        echo ""
        echo "🎉 SUCCESS! Your app is now connected to Supabase!"
        echo ""
        echo "Test credentials:"
        echo "  - admin@acme.com / password"
        echo "  - manager@acme.com / password"
        echo "  - user@acme.com / password"
        echo ""
        echo "Start server: php artisan serve"
    fi
else
    echo ""
    echo "❌ Database connection failed!"
    echo ""
    echo "Troubleshooting:"
    echo "  1. Check your password in .env is correct"
    echo "  2. Verify DB_HOST=db.lyqqsnyujxdhayxkcryz.supabase.co"
    echo "  3. Ensure DB_CONNECTION=pgsql"
    echo "  4. Check DB_PORT=5432"
fi
