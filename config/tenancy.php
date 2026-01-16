<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Tenant Model
    |--------------------------------------------------------------------------
    |
    | This option defines the tenant model class.
    |
    */

    'tenant_model' => \App\Models\landlord\Tenant::class,

    /*
    |--------------------------------------------------------------------------
    | Domain Model
    |--------------------------------------------------------------------------
    |
    | This option defines the domain model class.
    |
    */

    'domain_model' => \Stancl\Tenancy\Database\Models\Domain::class,

    /*
    |--------------------------------------------------------------------------
    | Central Domains
    |--------------------------------------------------------------------------
    |
    | These domains are treated as central domains, meaning they won't trigger
    | tenancy initialization.
    |
    */

    'central_domains' => array_values(array_filter(array_unique(array_merge([
        env('CENTRAL_DOMAIN', 'yourapp.com'),
        'www.' . env('CENTRAL_DOMAIN', 'yourapp.com'),
        'localhost',
        '127.0.0.1',
        '::1',
        '127.0.0.1:8000',
        'www.127.0.0.1:8000',
    ], env('APP_URL') ? [parse_url(env('APP_URL'), PHP_URL_HOST)] : [])))), 

    /*
    |--------------------------------------------------------------------------
    | Tenancy Database
    |--------------------------------------------------------------------------
    |
    | Configuration for tenant database creation and management.
    |
    */

    'database' => [
        /*
         * Central database connection name.
         */
        'central_connection' => env('LANDLORD_DB_CONNECTION', 'landlord'),

        /*
         * Template tenant connection name. When set to null, the package will
         * use the default database connection as the template.
         */
        'template_tenant_connection' => null,

        /*
         * Prefix for tenant database names.
         */
        'prefix_base' => env('TENANT_DB_PREFIX', 'tenant_'),

        /*
         * Suffix for tenant database names.
         */
        'suffix_base' => '',

        /*
         * Should we make the prefix static (same length)?
         */
        'prefix_static_length' => false,

        /*
         * Should we add random characters to make the prefix longer?
         */
        'prefix_random_length' => false,

        /*
         * Suffix separator.
         */
        'suffix_separator' => '',

        /*
         * Manager class for tenant databases.
         */
        'managers' => [
            'mysql' => \Stancl\Tenancy\TenantDatabaseManagers\MySQLDatabaseManager::class,
            'pgsql' => \Stancl\Tenancy\TenantDatabaseManagers\PostgreSQLDatabaseManager::class,
            'sqlite' => \Stancl\Tenancy\TenantDatabaseManagers\SQLiteDatabaseManager::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tenancy Bootstrappers
    |--------------------------------------------------------------------------
    |
    | These classes will be instantiated on every tenant request.
    |
    */

    'bootstrappers' => [
        \Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper::class,
        \Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper::class,
        \Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper::class,
        \Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Tenancy
    |--------------------------------------------------------------------------
    |
    | This option enables cache tenancy, which will prefix cache keys with
    | the tenant id.
    |
    */

    'cache' => [
        'tag_base' => 'tenant',
        'prefix_base' => 'tenant',
    ],

    /*
    |--------------------------------------------------------------------------
    | Filesystem Tenancy
    |--------------------------------------------------------------------------
    |
    | This option enables filesystem tenancy, which will prefix file paths
    | with the tenant id.
    |
    */

    'filesystem' => [
        'suffix_base' => 'tenant',
        'disks' => [
            'local',
            'public',
        ],
        'root_override' => [
            'local' => '%storage_path%/app/',
            'public' => '%storage_path%/app/public/',
            // 's3' => 'tenant',
        ],
        'suffix_storage_path' => true,
        'asset_helper_tenancy' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Tenancy
    |--------------------------------------------------------------------------
    |
    | This option enables Redis tenancy, which will prefix Redis keys with
    | the tenant id.
    |
    */

    'redis' => [
        'prefix_base' => 'tenant',
        'prefixed_connections' => [
            'default',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Configure which features should be enabled.
    |
    */

    'features' => [
        \Stancl\Tenancy\Features\UserImpersonation::class,
        // \Stancl\Tenancy\Features\TenantRedirect::class, // Commented out - class may not exist in this version
        \Stancl\Tenancy\Features\CrossDomainRedirect::class,
        // \Stancl\Tenancy\Features\ViteBundler::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Identification Middleware
    |--------------------------------------------------------------------------
    |
    | This middleware identifies tenants based on the request.
    |
    */

    'identification_middleware' => [
        \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
        // \Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain::class,
        // \Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain::class,
        // \Stancl\Tenancy\Middleware\InitializeTenancyByPath::class,
        // \Stancl\Tenancy\Middleware\InitializeTenancyByRequestData::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Parameters
    |--------------------------------------------------------------------------
    |
    | Parameters used when running migrations for tenants.
    |
    */

    'migration_parameters' => [
        '--force' => true,
        '--path' => [
            database_path('migrations'),
        ],
        '--realpath' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Seeder Parameters
    |--------------------------------------------------------------------------
    |
    | Parameters used when running seeders for tenants.
    |
    */

    'seeder_parameters' => [
        '--force' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tenancy Event Listeners
    |--------------------------------------------------------------------------
    |
    | Event listeners for tenancy events.
    |
    */

    'listeners' => [],

    /*
    |--------------------------------------------------------------------------
    | Queue Tenancy
    |--------------------------------------------------------------------------
    |
    | This option enables queue tenancy, which will set the tenant context
    | for queued jobs.
    |
    */

    'queue' => [
        'serialize_tenant' => true,
    ],
];

