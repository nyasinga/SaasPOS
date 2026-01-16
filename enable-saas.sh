#!/bin/bash

# Bash script to enable SaaS mode for LIMS-POS
# Run this script from the project root directory

echo "========================================"
echo "  LIMS-POS SaaS Mode Enable Script"
echo "========================================"
echo ""

# Check if .env file exists
if [ ! -f ".env" ]; then
    echo "ERROR: .env file not found!"
    echo "Please create a .env file from .env.example first."
    exit 1
fi

echo "[1/5] Checking .env file..."

# Check if LANDLORD_DB_DATABASE is already set
if grep -q "LANDLORD_DB_DATABASE=" .env; then
    echo "  -> LANDLORD_DB_DATABASE is already configured"
    grep "LANDLORD_DB_DATABASE=" .env | head -1
else
    echo "[2/5] Adding SaaS configuration to .env..."
    
    # Get database credentials from existing .env
    DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2 || echo "127.0.0.1")
    DB_PORT=$(grep "^DB_PORT=" .env | cut -d '=' -f2 || echo "3306")
    DB_USER=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2 || echo "root")
    DB_PASS=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2 || echo "")
    
    # Add SaaS configuration
    cat >> .env << EOF

# ========================================
# SaaS Mode Configuration
# ========================================
# Enable SaaS Mode (REQUIRED - This enables SaaS functionality)
LANDLORD_DB_DATABASE=lims_landlord

# Landlord Database Configuration (Optional - will use main DB credentials if not set)
LANDLORD_DB_HOST=$DB_HOST
LANDLORD_DB_PORT=$DB_PORT
LANDLORD_DB_USERNAME=$DB_USER
LANDLORD_DB_PASSWORD=$DB_PASS

# Central Domain (Optional - defaults to 'yourapp.com')
# Change this to your actual domain
CENTRAL_DOMAIN=yourapp.com

# Tenant Database Prefix (Optional - defaults to 'tenant_')
TENANT_DB_PREFIX=tenant_

# Free Trial Limit (Optional)
FREE_TRIAL_LIMIT=14
EOF
    
    echo "  -> SaaS configuration added to .env"
fi

echo "[3/5] Clearing application cache..."
php artisan config:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
php artisan route:clear > /dev/null 2>&1
echo "  -> Cache cleared"

echo "[4/5] Verifying landlord database connection..."
DB_CHECK=$(php artisan tinker --execute="try { DB::connection('landlord')->getPdo(); echo 'OK'; } catch (Exception \$e) { echo 'ERROR: ' . \$e->getMessage(); }" 2>&1)
if echo "$DB_CHECK" | grep -q "OK"; then
    echo "  -> Landlord database connection successful"
else
    echo "  -> WARNING: Could not connect to landlord database"
    echo "     You may need to create the database manually:"
    echo "     CREATE DATABASE lims_landlord CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
fi

echo "[5/5] Checking landlord migrations..."
MIGRATION_CHECK=$(php artisan migrate:status --path=database/migrations/landlord --database=landlord 2>&1 | grep -E "Ran|Pending" || echo "")
if echo "$MIGRATION_CHECK" | grep -q "Ran"; then
    echo "  -> Landlord migrations have been run"
else
    echo "  -> Running landlord migrations..."
    php artisan migrate --path=database/migrations/landlord --database=landlord
    if [ $? -eq 0 ]; then
        echo "  -> Migrations completed successfully"
    else
        echo "  -> ERROR: Migration failed"
    fi
fi

echo ""
echo "========================================"
echo "  SaaS Mode Setup Complete!"
echo "========================================"
echo ""
echo "Next Steps:"
echo "1. Update CENTRAL_DOMAIN in .env to your actual domain"
echo "2. Set up DNS wildcard: *.yourdomain.com -> your server IP"
echo "3. Configure SSL certificate for subdomains"
echo "4. Test tenant creation using: php artisan tinker"
echo ""
echo "For detailed instructions, see ENABLE_SAAS.md"
echo ""

