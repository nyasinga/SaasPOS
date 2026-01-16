# SaaS Implementation Guide for LIMS-POS

## Current State Analysis

Your application already has some SaaS infrastructure:
- ✅ `TenantInfo` trait with tenant creation logic
- ✅ References to Stancl Tenancy package (not installed)
- ✅ Subdomain handling logic
- ✅ Landlord database connection check
- ❌ Tenancy package not installed in `composer.json`
- ❌ Landlord models not found
- ❌ Configuration incomplete

## SaaS Architecture Options

### Option 1: Multi-Database Tenancy (RECOMMENDED)
**Best for:** Maximum data isolation, compliance requirements, scalability

**Pros:**
- Complete data isolation per tenant
- Easier backups per tenant
- Better for GDPR/compliance
- Can scale horizontally
- Can migrate tenants individually

**Cons:**
- More complex database management
- Higher resource usage
- More complex migrations

### Option 2: Single Database with Tenant ID
**Best for:** Smaller scale, simpler management, faster setup

**Pros:**
- Simpler database management
- Easier migrations
- Lower resource usage
- Faster development

**Cons:**
- Data isolation through application logic only
- More complex queries (always filter by tenant_id)
- Harder to export/migrate individual tenants
- Risk of data leakage if queries miss tenant filter

### Option 3: Schema-Based (PostgreSQL only)
**Best for:** PostgreSQL databases, need balance between isolation and simplicity

**Pros:**
- Good isolation
- Easier than multi-database
- Good for PostgreSQL

**Cons:**
- PostgreSQL only
- Some limitations

## Recommended: Multi-Database with Stancl Tenancy

### Step 1: Install Stancl Tenancy Package

```bash
composer require stancl/tenancy
```

### Step 2: Publish Configuration

```bash
php artisan vendor:publish --tag=tenancy-config
php artisan vendor:publish --tag=tenancy-migrations
```

### Step 3: Set Up Database Structure

#### Landlord Database (Central Database)
Stores tenant information, packages, subscriptions.

#### Tenant Databases
Each tenant gets their own database with identical schema.

### Step 4: Configure Environment

Add to `.env`:

```env
# Enable SaaS mode
TENANCY_ENABLED=true
CENTRAL_DOMAIN=yourapp.com
WILDCARD_SUBDOMAIN=true

# Landlord database connection
LANDLORD_DB_CONNECTION=landlord
LANDLORD_DB_HOST=127.0.0.1
LANDLORD_DB_PORT=3306
LANDLORD_DB_DATABASE=lims_landlord
LANDLORD_DB_USERNAME=root
LANDLORD_DB_PASSWORD=

# Tenant database prefix
TENANT_DB_PREFIX=tenant_
```

### Step 5: Update Database Configuration

Update `config/database.php`:

```php
'connections' => [
    // ... existing connections ...

    'landlord' => [
        'driver' => 'mysql',
        'host' => env('LANDLORD_DB_HOST', '127.0.0.1'),
        'port' => env('LANDLORD_DB_PORT', '3306'),
        'database' => env('LANDLORD_DB_DATABASE', 'lims_landlord'),
        'username' => env('LANDLORD_DB_USERNAME', 'root'),
        'password' => env('LANDLORD_DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'strict' => true,
        'engine' => null,
    ],

    'saleprosaas_landlord' => [
        'driver' => 'mysql',
        'host' => env('LANDLORD_DB_HOST', '127.0.0.1'),
        'port' => env('LANDLORD_DB_PORT', '3306'),
        'database' => env('LANDLORD_DB_DATABASE', 'lims_landlord'),
        'username' => env('LANDLORD_DB_USERNAME', 'root'),
        'password' => env('LANDLORD_DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'strict' => true,
        'engine' => null,
    ],
],
```

### Step 6: Create Landlord Models

Create `app/Models/landlord/Tenant.php`:

```php
<?php

namespace App\Models\landlord;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    protected $fillable = [
        'id',
        'package_id',
        'subscription_type',
        'company_name',
        'phone_number',
        'email',
        'expiry_date',
    ];

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'package_id',
            'subscription_type',
            'company_name',
            'phone_number',
            'email',
            'expiry_date',
        ];
    }
}
```

Create `app/Models/landlord/Package.php`:

```php
<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $connection = 'landlord';
    protected $table = 'packages';

    protected $fillable = [
        'name',
        'price',
        'is_free_trial',
        'features',
        'role_permission_values',
    ];

    protected $casts = [
        'features' => 'array',
        'is_free_trial' => 'boolean',
    ];
}
```

Create `app/Models/landlord/TenantPayment.php`:

```php
<?php

namespace App\Models\landlord;

use Illuminate\Database\Eloquent\Model;

class TenantPayment extends Model
{
    protected $connection = 'landlord';
    protected $table = 'tenant_payments';

    protected $fillable = [
        'tenant_id',
        'amount',
        'paid_by',
        'transaction_id',
        'status',
    ];
}
```

### Step 7: Configure Tenancy

Update `config/tenancy.php` (after publishing):

```php
'tenant_model' => \App\Models\landlord\Tenant::class,
'domain_model' => \Stancl\Tenancy\Database\Models\Domain::class,

'central_domains' => [
    env('CENTRAL_DOMAIN', 'yourapp.com'),
],

'database' => [
    'central_connection' => env('DB_CONNECTION', 'mysql'),
    'template_tenant_connection' => null,
    'prefix_base' => 'tenant_',
    'suffix_base' => '',
    'prefix_static_length' => false,
    'prefix_random_length' => false,
],

'bootstrappers' => [
    \Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper::class,
    \Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper::class,
    \Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper::class,
    \Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper::class,
],
```

### Step 8: Update Middleware

Update `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        // ... existing middleware ...
        \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
        \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
    ],
    // ...
];
```

### Step 9: Create Landlord Database Migrations

Create `database/migrations/landlord/xxxx_create_tenants_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    public function up()
    {
        Schema::connection('landlord')->create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->integer('package_id')->nullable();
            $table->string('subscription_type')->nullable();
            $table->string('company_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->date('expiry_date')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::connection('landlord')->dropIfExists('tenants');
    }
}
```

### Step 10: Update Routes

Update `routes/web.php`:

```php
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

// Central domain routes (landlord)
Route::middleware([PreventAccessFromCentralDomains::class])->group(function () {
    // Landing page, signup, pricing, etc.
});

// Tenant routes
Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    // All your existing tenant routes
});
```

## Implementation Checklist

### Phase 1: Setup (Week 1)
- [ ] Install Stancl Tenancy package
- [ ] Create landlord database
- [ ] Create landlord models
- [ ] Set up database configurations
- [ ] Configure tenancy settings

### Phase 2: Database Structure (Week 1-2)
- [ ] Create landlord migrations
- [ ] Create tenant template database
- [ ] Test tenant database creation
- [ ] Set up migrations path for tenants

### Phase 3: Domain & Subdomain Setup (Week 2)
- [ ] Configure wildcard DNS
- [ ] Set up domain middleware
- [ ] Test subdomain routing
- [ ] Configure SSL for subdomains

### Phase 4: Tenant Management (Week 2-3)
- [ ] Create tenant registration flow
- [ ] Implement tenant creation logic
- [ ] Set up package/subscription system
- [ ] Create tenant admin panel

### Phase 5: Data Isolation (Week 3)
- [ ] Test data isolation
- [ ] Update all queries to be tenant-aware
- [ ] Set up tenant-specific file storage
- [ ] Configure tenant-specific caching

### Phase 6: Billing & Subscriptions (Week 4)
- [ ] Integrate payment gateway
- [ ] Set up subscription management
- [ ] Implement expiry checking
- [ ] Create renewal flow

### Phase 7: Testing & Deployment (Week 4-5)
- [ ] Test tenant creation
- [ ] Test tenant deletion
- [ ] Test subscription renewal
- [ ] Load testing
- [ ] Deploy to staging
- [ ] Deploy to production

## Alternative: Single Database Approach

If you prefer single database with tenant_id:

1. Add `tenant_id` to all tables
2. Create global scope for automatic filtering
3. Update all models to use tenant scope
4. Simpler but less isolation

Would you like me to implement any of these approaches?

