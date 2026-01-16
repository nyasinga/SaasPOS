# Enable SaaS Mode - Quick Guide

## Current Status

✅ **Already Configured:**
- Stancl Tenancy package is installed (`stancl/tenancy: ^3.9`)
- Landlord models exist (`app/Models/landlord/`)
- Database connections configured (`config/database.php`)
- Landlord migrations ready (`database/migrations/landlord/`)
- Tenancy configuration ready (`config/tenancy.php`)
- Middleware set up (`app/Http/Middleware/ConditionalTenancy.php`)
- Service provider registered (`config/app.php`)

## Steps to Enable SaaS Mode

### Step 1: Configure Environment Variables

Add these variables to your `.env` file:

```env
# Enable SaaS Mode (REQUIRED - This enables SaaS functionality)
LANDLORD_DB_DATABASE=lims_landlord

# Landlord Database Configuration (Optional - will use main DB credentials if not set)
LANDLORD_DB_HOST=127.0.0.1
LANDLORD_DB_PORT=3306
LANDLORD_DB_USERNAME=root
LANDLORD_DB_PASSWORD=your_password

# Central Domain (Optional - defaults to 'yourapp.com')
CENTRAL_DOMAIN=yourapp.com

# Tenant Database Prefix (Optional - defaults to 'tenant_')
TENANT_DB_PREFIX=tenant_

# Free Trial Limit (Optional)
FREE_TRIAL_LIMIT=14
```

**Note:** The SaaS mode is enabled when `LANDLORD_DB_DATABASE` is set. Other variables are optional and will fallback to your main database settings.

### Step 2: Create Landlord Database

Run the landlord database creation migration:

```bash
php artisan migrate --path=database/migrations/landlord/0000_00_00_000000_create_landlord_database.php --database=landlord
```

Or manually create the database:

```sql
CREATE DATABASE IF NOT EXISTS `lims_landlord` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 3: Run Landlord Migrations

```bash
php artisan migrate --path=database/migrations/landlord --database=landlord
```

### Step 4: Verify SaaS Mode is Enabled

Check if SaaS mode is active:

```bash
php artisan tinker
```

```php
// Check if landlord connection works
DB::connection('landlord')->getPdo();

// Check if tenants table exists
DB::connection('landlord')->table('tenants')->count();

// Check middleware is loaded
app('router')->getMiddlewareGroups();
```

### Step 5: Clear Application Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

## Testing SaaS Mode

### Create a Test Tenant

```bash
php artisan tinker
```

```php
use App\Models\landlord\Tenant;

// Create a tenant
$tenant = Tenant::create([
    'id' => 'test-tenant',
    'package_id' => 1,
    'subscription_type' => 'monthly',
    'company_name' => 'Test Company',
    'email' => 'test@example.com',
]);

// Create domain for tenant
$tenant->domains()->create([
    'domain' => 'test-tenant.yourapp.com',
]);

// Run migrations for tenant
Artisan::call('tenants:migrate', ['--tenants' => 'test-tenant']);

// Seed tenant database (if you have seeders)
Artisan::call('tenants:seed', ['--tenants' => 'test-tenant']);
```

## How It Works

1. **SaaS Mode Detection:** The application checks for `LANDLORD_DB_DATABASE` in the environment. If set, SaaS mode is enabled.

2. **Middleware:** `ConditionalTenancy` middleware automatically:
   - Skips tenancy on central domains (main domain)
   - Initializes tenancy on subdomains (tenant domains)

3. **Database Isolation:** Each tenant gets their own database with prefix `tenant_` + tenant ID.

4. **Domain Routing:** Subdomains automatically route to the correct tenant database.

## Troubleshooting

### SaaS mode not enabling
- Verify `LANDLORD_DB_DATABASE` is set in `.env`
- Clear config cache: `php artisan config:clear`
- Check landlord database connection: `php artisan db:show --database=landlord`

### Tenant database not switching
- Verify domain is created in `domains` table
- Check DNS configuration for subdomains
- Clear route cache: `php artisan route:clear`

### Migration errors
- Ensure landlord database exists
- Check database credentials in `.env`
- Verify user has CREATE DATABASE permission

## Next Steps

After enabling SaaS mode:
1. Set up DNS wildcard: `*.yourapp.com` → your server IP
2. Configure SSL certificate for subdomains
3. Create package management UI
4. Set up payment gateway integration
5. Create tenant registration flow

