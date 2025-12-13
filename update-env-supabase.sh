#!/bin/bash
# Update .env file for Supabase PostgreSQL connection

ENV_FILE=".env"

echo "🔧 Configuring Supabase PostgreSQL in .env file..."

# Check if .env exists
if [ ! -f "$ENV_FILE" ]; then
    echo "Creating .env from .env.example..."
    cp .env.example .env
fi

# Update database configuration
echo "Updating database configuration..."

# Replace or add database configuration
sed -i.bak '/^DB_CONNECTION=/d' "$ENV_FILE"
sed -i.bak '/^DB_HOST=/d' "$ENV_FILE"
sed -i.bak '/^DB_PORT=/d' "$ENV_FILE"
sed -i.bak '/^DB_DATABASE=/d' "$ENV_FILE"
sed -i.bak '/^DB_USERNAME=/d' "$ENV_FILE"
sed -i.bak '/^DB_PASSWORD=/d' "$ENV_FILE"

# Find the line with LOG_LEVEL and insert database config after it
awk '/^LOG_LEVEL=/ {
    print
    print ""
    print "DB_CONNECTION=pgsql"
    print "DB_HOST=db.lyqqsnyujxdhayxkcryz.supabase.co"
    print "DB_PORT=5432"
    print "DB_DATABASE=postgres"
    print "DB_USERNAME=postgres"
    print "DB_PASSWORD=\"HcFT?7QYC@zJFR*\""
    next
}
!/^DB_CONNECTION=|^DB_HOST=|^DB_PORT=|^DB_DATABASE=|^DB_USERNAME=|^DB_PASSWORD=/' "$ENV_FILE" > "$ENV_FILE.tmp"

mv "$ENV_FILE.tmp" "$ENV_FILE"

echo "✅ Database configuration updated!"
echo ""
echo "Next steps:"
echo "  1. Clear config: php artisan config:clear"
echo "  2. Test connection: php artisan migrate:status"
echo "  3. Run migrations: php artisan migrate:fresh --seed"
