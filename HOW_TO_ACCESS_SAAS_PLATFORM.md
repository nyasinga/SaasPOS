# How to Access the SaaS Platform

## Overview

The LIMS-POS SaaS platform operates in two modes:

1. **Central Domain (Landlord Portal)** - Where you manage tenants, packages, and subscriptions
2. **Tenant Subdomains** - Where individual tenants access their isolated LIMS-POS instance

## Access Methods

### 1. Central Domain Access (Landlord/Admin Portal)

**URL**: Your main domain (configured in `CENTRAL_DOMAIN` env variable)

#### Default Access:
- **URL**: `http://yourdomain.com` or `http://localhost` (for local development)
- **Purpose**: Landlord/admin portal for managing the SaaS platform
- **What You Can Do**:
  - Manage tenants (create, edit, delete)
  - Manage packages/subscriptions
  - View tenant payments
  - Access all regular LIMS-POS features (runs on default database)

#### Example:
```
http://localhost              → Central domain (landlord portal)
http://yourapp.com            → Central domain (landlord portal)
http://www.yourapp.com        → Central domain (landlord portal)
```

#### Current Configuration:
- Check your `.env` file for `CENTRAL_DOMAIN` setting
- Default central domains (from `config/tenancy.php`):
  - `localhost`
  - `127.0.0.1`
  - `::1`
  - `lims-pos.test`
  - Your `CENTRAL_DOMAIN` env value
  - Your `APP_URL` hostname

### 2. Tenant Subdomain Access

**URL Format**: `http://{tenant-id}.yourdomain.com`

#### Accessing Tenant Instances:
Each tenant gets their own subdomain that automatically switches to their isolated database.

#### Example:
```
http://company1.yourapp.com   → Tenant "company1" instance
http://tenant-abc.localhost   → Tenant "tenant-abc" instance (local dev)
http://test-company.localhost → Tenant "test-company" instance (local dev)
```

## Step-by-Step Access Guide

### For Local Development

#### 1. Access Central Domain (Landlord Portal)

```bash
# Start your local server
php artisan serve

# Access the central domain
http://localhost:8000
```

**Note**: When you access the central domain:
- Uses the default database connection
- No tenant isolation
- All existing routes work normally
- You can manage tenants via the application

#### 2. Create a Test Tenant

```bash
php artisan tinker
```

```php
use App\Models\landlord\Tenant;

// Create a tenant
$tenant = Tenant::create([
    'id' => 'test-company',
    'package_id' => 1,
    'subscription_type' => 'monthly',
    'company_name' => 'Test Company',
    'email' => 'test@example.com',
]);

// Create domain for tenant
$tenant->domains()->create([
    'domain' => 'test-company.localhost',
]);

// Run migrations for tenant
Artisan::call('tenants:migrate', ['--tenants' => 'test-company']);

// Seed tenant database (optional)
Artisan::call('tenants:seed', ['--tenants' => 'test-company']);
```

#### 3. Access Tenant Subdomain

For local development, you need to configure your hosts file:

**Windows** (`C:\Windows\System32\drivers\etc\hosts`):
```
127.0.0.1    test-company.localhost
```

**Linux/Mac** (`/etc/hosts`):
```
127.0.0.1    test-company.localhost
```

Then access:
```
http://test-company.localhost:8000
```

### For Production

#### 1. Configure DNS

Set up wildcard DNS pointing to your server:

**DNS Record**:
```
Type: A
Name: *
Value: YOUR_SERVER_IP
```

Or in your DNS provider:
- Add wildcard subdomain `*.yourdomain.com` → Server IP

#### 2. Configure Web Server

**Apache** (`/etc/apache2/sites-available/yourdomain.conf`):
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias *.yourdomain.com
    DocumentRoot /path/to/lims-pos/public
    
    <Directory /path/to/lims-pos/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Nginx** (`/etc/nginx/sites-available/yourdomain`):
```nginx
server {
    listen 80;
    server_name yourdomain.com *.yourdomain.com;
    root /path/to/lims-pos/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### 3. SSL Certificate (Recommended)

Get a wildcard SSL certificate for `*.yourdomain.com` and configure it in your web server.

#### 4. Access Points

**Central Domain (Landlord Portal)**:
```
https://yourdomain.com          → Admin/Landlord portal
https://www.yourdomain.com      → Admin/Landlord portal
```

**Tenant Subdomains**:
```
https://company1.yourdomain.com → Company 1's instance
https://company2.yourdomain.com → Company 2's instance
https://tenant-abc.yourdomain.com → Tenant ABC's instance
```

## Understanding the Access Flow

### Central Domain (Main Domain)

1. User visits `yourdomain.com`
2. `ConditionalTenancy` middleware detects central domain
3. **Skips** tenancy initialization
4. Uses default database connection
5. Loads regular LIMS-POS application
6. Can access all features + tenant management

### Tenant Subdomain

1. User visits `company1.yourdomain.com`
2. `ConditionalTenancy` middleware detects subdomain
3. Looks up tenant from `domains` table
4. **Initializes** tenancy for that tenant
5. Switches database connection to `tenant_company1`
6. Loads tenant-specific LIMS-POS instance
7. All data is isolated to that tenant

## Verifying Access

### Check Central Domain Access

```bash
# Visit in browser
http://localhost

# Should load normally without tenant switching
# Check database connection
php artisan tinker
```

```php
// Should show default database
DB::connection()->getDatabaseName();

// Should NOT be in tenant context
tenant(); // Should return null
```

### Check Tenant Subdomain Access

```bash
# Visit tenant subdomain
http://test-company.localhost:8000

# Check tenant context
php artisan tinker
```

```php
// Should show tenant database
DB::connection()->getDatabaseName(); // Should be 'tenant_test-company'

// Should be in tenant context
tenant(); // Should return Tenant model
tenant('id'); // Should return 'test-company'
```

## Common Access Scenarios

### Scenario 1: Accessing as Landlord/Admin

**URL**: `http://yourdomain.com`

**What happens**:
- Regular LIMS-POS application loads
- Uses default database
- You can create/manage tenants
- Access all admin features

### Scenario 2: Accessing as Tenant

**URL**: `http://company1.yourdomain.com`

**What happens**:
- LIMS-POS application loads
- Automatically switches to `tenant_company1` database
- Completely isolated data
- Tenant-specific settings and data

### Scenario 3: First-Time Tenant Setup

1. **Create tenant via Tinker or Admin Panel**:
   ```php
   $tenant = Tenant::create([...]);
   $tenant->domains()->create(['domain' => 'company1.yourdomain.com']);
   ```

2. **Run tenant migrations**:
   ```bash
   php artisan tenants:migrate --tenants=company1
   ```

3. **Access tenant subdomain**:
   ```
   http://company1.yourdomain.com
   ```

4. **Complete tenant setup**:
   - First-time login
   - Configure settings
   - Start using the application

## Troubleshooting Access Issues

### Issue: Central domain shows tenant database

**Solution**:
- Check `CENTRAL_DOMAIN` in `.env`
- Verify domain is in `config/tenancy.php` central_domains array
- Clear config cache: `php artisan config:clear`

### Issue: Tenant subdomain not working

**Possible Causes**:
1. **DNS not configured**: Set up wildcard DNS
2. **Domain not created**: Check `domains` table
3. **Tenant database not created**: Run migrations
4. **Web server not configured**: Check virtual host config

**Solution**:
```bash
# Check if domain exists
php artisan tinker
```

```php
DB::connection('landlord')->table('domains')->get();

# Check if tenant database exists
DB::select("SHOW DATABASES LIKE 'tenant_%'");

# Run migrations if needed
Artisan::call('tenants:migrate', ['--tenants' => 'tenant-id']);
```

### Issue: Local subdomain not resolving

**Solution**:
1. Edit hosts file (see Step-by-Step guide above)
2. Use `.test` domain instead (Laravel Valet)
3. Use `.local` domain (Laravel Valet)

### Issue: Getting 404 on tenant subdomain

**Possible Causes**:
- Tenant not found
- Domain not configured
- Middleware issue

**Debug**:
```bash
php artisan route:list | grep tenant
```

Check middleware is loading:
```php
// In tinker
app('router')->getMiddlewareGroups()['web'];
```

## Quick Access Checklist

- [ ] Central domain accessible (`yourdomain.com`)
- [ ] Wildcard DNS configured (`*.yourdomain.com`)
- [ ] Web server configured for subdomains
- [ ] SSL certificate installed (production)
- [ ] Tenant created in database
- [ ] Domain record created for tenant
- [ ] Tenant migrations run
- [ ] Tenant subdomain accessible (`tenant.yourdomain.com`)

## Additional Resources

- See `ENABLE_SAAS.md` for setup instructions
- See `SAAS_MODE_STATUS.md` for current status
- See `SAAS_SETUP_INSTRUCTIONS.md` for detailed setup

---

**Need Help?**
- Check middleware logs
- Verify database connections
- Test with `php artisan tinker`
- Review `config/tenancy.php` settings

