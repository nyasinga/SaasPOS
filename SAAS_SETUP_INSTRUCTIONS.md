# SaaS Setup Instructions

## Prerequisites

1. Fix `composer.lock` file (it has a syntax error)
2. Install Stancl Tenancy package
3. Set up landlord database
4. Configure environment variables

## Step-by-Step Installation

### Step 1: Fix Composer Lock File

The `composer.lock` file has a JSON syntax error. You can either:
- Delete it and regenerate: `rm composer.lock && composer install`
- Or manually fix the syntax error on line 2782

### Step 2: Install Stancl Tenancy Package

```bash
composer require stancl/tenancy
```

### Step 3: Publish Tenancy Configuration (Optional)

The configuration file is already created at `config/tenancy.php`. If you need to regenerate it:

```bash
php artisan vendor:publish --tag=tenancy-config
php artisan vendor:publish --tag=tenancy-migrations
```

### Step 4: Create Landlord Database

1. Create a new database for the landlord (central) database:
```sql
CREATE DATABASE lims_landlord CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Or use your database management tool to create it.

### Step 5: Configure Environment Variables

Add these to your `.env` file:

```env
# Central Domain
CENTRAL_DOMAIN=yourapp.com
WILDCARD_SUBDOMAIN=true

# Server Type (cpanel or plesk)
SERVER_TYPE=cpanel

# cPanel Configuration
CPANEL_USER_NAME=your_username
CPANEL_API_KEY=your_api_key
ROOT_DOMAIN=yourapp.com

# Landlord Database
LANDLORD_DB_HOST=127.0.0.1
LANDLORD_DB_PORT=3306
LANDLORD_DB_DATABASE=lims_landlord
LANDLORD_DB_USERNAME=root
LANDLORD_DB_PASSWORD=your_password

# Tenant Database Prefix
TENANT_DB_PREFIX=tenant_

# Free Trial
FREE_TRIAL_LIMIT=14
```

### Step 6: Run Landlord Migrations

```bash
php artisan migrate --path=database/migrations/landlord --database=landlord
```

### Step 7: Create Service Provider Registration (if needed)

If the tenancy package doesn't auto-register, add to `config/app.php`:

```php
'providers' => [
    // ...
    Stancl\Tenancy\TenancyServiceProvider::class,
],
```

### Step 8: Set Up DNS (for Subdomain Support)

1. **Wildcard DNS**: Add an A record pointing `*.yourapp.com` to your server IP
2. **SSL Certificates**: Set up wildcard SSL certificate for `*.yourapp.com`

### Step 9: Test Tenant Creation

You can test tenant creation using Tinker:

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

// Seed tenant database
Artisan::call('tenants:seed', ['--tenants' => 'test-tenant']);
```

## Verifying Installation

1. **Check landlord database**: Verify tables `tenants`, `domains`, `packages`, `tenant_payments` exist
2. **Check middleware**: Verify tenancy middleware is in Kernel.php
3. **Test subdomain**: Visit `test-tenant.yourapp.com` and verify tenant database is used

## Tenant Management Commands

```bash
# Migrate all tenants
php artisan tenants:migrate

# Migrate specific tenant
php artisan tenants:migrate --tenants=tenant-id

# Seed all tenants
php artisan tenants:seed

# Seed specific tenant
php artisan tenants:seed --tenants=tenant-id

# List all tenants
php artisan tenants:list

# Run command for all tenants
php artisan tenants:run "php artisan your:command"
```

## Important Notes

1. **Database Isolation**: Each tenant gets their own database with identical schema
2. **File Storage**: Files are isolated per tenant in separate directories
3. **Cache**: Cache keys are prefixed with tenant ID
4. **Queue Jobs**: Queue jobs automatically include tenant context
5. **Migrations**: Run migrations separately for landlord and tenants

## Troubleshooting

### Error: Class 'Stancl\Tenancy\...' not found
- Run `composer require stancl/tenancy`
- Run `composer dump-autoload`

### Error: Connection refused for landlord database
- Check database credentials in `.env`
- Verify landlord database exists
- Test connection: `php artisan db:show --database=landlord`

### Error: Tenant not found
- Verify domain is created: `App\Models\landlord\Tenant::first()->domains`
- Check DNS configuration
- Verify subdomain points to your server

### Tenant database not switching
- Clear config cache: `php artisan config:clear`
- Clear route cache: `php artisan route:clear`
- Verify middleware is in Kernel.php

## Next Steps

1. Create package management UI
2. Set up payment gateway integration
3. Create tenant registration flow
4. Implement subscription renewal system
5. Add tenant admin panel
6. Set up automated backups for tenant databases

