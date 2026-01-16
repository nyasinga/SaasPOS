<?php

namespace App\Http\Controllers;

use App\Models\landlord\Tenant;
use App\Models\landlord\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Stancl\Tenancy\Database\Models\Domain;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants.
     */
    public function index()
    {
        try {
            $tenants = Tenant::with('package')->latest()->get();
            $packages = Package::all();
        } catch (\Exception $e) {
            $tenants = collect();
            $packages = collect();
        }
        return view('landlord.tenants.index', compact('tenants', 'packages'));
    }

    /**
     * Show the form for creating a new tenant.
     */
    public function create()
    {
        try {
            $packages = Package::all();
        } catch (\Exception $e) {
            $packages = collect();
        }
        return view('landlord.tenants.create', compact('packages'));
    }

    /**
     * Store a newly created tenant.
     */
    public function store(Request $request)
    {
        // Log the request to see if it's reaching the controller
        \Log::info('TenantController@store called', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'has_csrf' => $request->has('_token'),
            'all_data' => $request->except(['password', '_token']),
            'input_keys' => array_keys($request->all()),
        ]);
        
        // Generate tenant ID from subdomain or company name
        $tenantId = $request->subdomain;
        if (empty($tenantId)) {
            // Auto-generate from company name
            $tenantId = strtolower($request->company_name);
            $tenantId = preg_replace('/[^a-z0-9\s-]/', '', $tenantId);
            $tenantId = preg_replace('/\s+/', '-', $tenantId);
            $tenantId = preg_replace('/-+/', '-', $tenantId);
            $tenantId = trim($tenantId, '-');
        }

        // Custom validation for landlord database
        $validator = \Validator::make(array_merge($request->all(), ['id' => $tenantId]), [
            'id' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $exists = \DB::connection('landlord')->table('tenants')->where('id', $value)->exists();
                    if ($exists) {
                        $fail(__('db.The subdomain has already been taken.'));
                    }
                }
            ],
            'package_id' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->package_id) {
                        $exists = \DB::connection('landlord')->table('packages')->where('id', $value)->exists();
                        if (!$exists) {
                            $fail(__('db.The selected package is invalid.'));
                        }
                    }
                }
            ],
            'company_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:255',
            'password' => 'required|string|min:6|max:255',
            'subscription_type' => 'required|in:free_trial,monthly,yearly,lifetime',
            'subdomain' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            \Log::warning('Tenant validation failed', [
                'errors' => $validator->errors()->toArray(),
                'input' => $request->except(['password', '_token']),
            ]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        \Log::info('Tenant validation passed, proceeding with creation');

        try {
            // Calculate expiry date based on subscription type
            $expiryDate = null;
            if ($request->subscription_type == 'free_trial') {
                $trialDays = env('FREE_TRIAL_LIMIT', 14);
                $expiryDate = now()->addDays($trialDays);
            } elseif ($request->subscription_type == 'monthly') {
                $expiryDate = now()->addMonth();
            } elseif ($request->subscription_type == 'yearly') {
                $expiryDate = now()->addYear();
            }
            // lifetime doesn't have expiry

            // Create tenant record in landlord database
            \Log::info('Creating tenant', [
                'tenant_id' => $tenantId,
                'package_id' => $request->package_id,
                'company_name' => $request->company_name,
            ]);
            
            // Check database connection first
            try {
                \DB::connection('landlord')->getPdo();
                \Log::info('Landlord database connection successful');
            } catch (\Exception $e) {
                \Log::error('Landlord database connection failed', ['error' => $e->getMessage()]);
                throw new \Exception('Cannot connect to landlord database: ' . $e->getMessage());
            }
            
            $tenant = new Tenant();
            $tenant->setConnection('landlord');
            $tenant->id = $tenantId;
            $tenant->package_id = $request->package_id;
            $tenant->company_name = $request->company_name;
            $tenant->email = $request->email;
            $tenant->phone_number = $request->phone_number;
            $tenant->subscription_type = $request->subscription_type;
            $tenant->expiry_date = $expiryDate ? $expiryDate->format('Y-m-d') : null;
            
            \Log::info('Tenant model attributes before save', $tenant->getAttributes());
            
            // Save tenant and check if it was successful
            try {
                $saved = $tenant->save();
                \Log::info('Tenant save result', [
                    'saved' => $saved, 
                    'tenant_id' => $tenant->id,
                    'exists_after_save' => $tenant->exists,
                ]);
                
                if (!$saved || !$tenant->exists) {
                    throw new \Exception('Failed to save tenant to database. Tenant model does not exist after save.');
                }
            } catch (\Illuminate\Database\QueryException $e) {
                \Log::error('Database query exception during tenant save', [
                    'error' => $e->getMessage(),
                    'sql' => $e->getSql(),
                    'bindings' => $e->getBindings(),
                ]);
                throw $e;
            }

            // Create domain for the tenant (subdomain access)
            $centralDomain = env('CENTRAL_DOMAIN', 'saleprosaas.com');
            // Remove port if present for domain
            $centralDomain = preg_replace('/:\d+$/', '', $centralDomain);
            $domain = $tenantId . '.' . $centralDomain;
            
            $tenant->domains()->create([
                'domain' => $domain,
            ]);

            // Create tenant database explicitly using the database manager
            try {
                $databaseManager = $tenant->database()->manager();
                $databaseName = $tenant->database()->getName();
                
                // Set the connection for the database manager (use default connection, not landlord)
                // Tenant databases are created on the same server as the default connection
                $baseConnection = config('tenancy.database.template_tenant_connection');
                if ($baseConnection === null || $baseConnection === '') {
                    $baseConnection = config('database.default');
                }
                if ($baseConnection === null || $baseConnection === '') {
                    $baseConnection = 'mysql'; // Fallback to mysql
                }
                
                \Log::info('Setting database connection for tenant creation', [
                    'connection' => $baseConnection,
                    'template_tenant_connection' => config('tenancy.database.template_tenant_connection'),
                    'database_default' => config('database.default'),
                ]);
                
                if (!is_string($baseConnection) || empty($baseConnection)) {
                    throw new \Exception('Database connection name is invalid. Please check your database configuration.');
                }
                
                $databaseManager->setConnection($baseConnection);
                
                // Check if database already exists
                if (!$databaseManager->databaseExists($databaseName)) {
                    $databaseManager->createDatabase($tenant);
                    \Log::info("Tenant database created: {$databaseName}");
                } else {
                    \Log::info("Tenant database already exists: {$databaseName}");
                }
            } catch (\Exception $e) {
                // Log the error but continue - we'll try to run migrations anyway
                \Log::error('Tenant database creation error: ' . $e->getMessage());
                // Re-throw if it's a critical error (but not if database already exists)
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate') === false) {
                    throw $e;
                }
            }

            // Get tenant database name for verification
            $tenantDatabaseName = $tenant->database()->getName();
            \Log::info('Tenant database name', [
                'tenant_id' => $tenant->id,
                'database_name' => $tenantDatabaseName,
            ]);
            
            // Run migrations on tenant database using tenant's run method
            // This ensures the tenant connection is properly configured before migrations
            \Log::info('Starting tenant migrations', ['tenant_id' => $tenant->id]);
            try {
                $tenant->run(function () use ($tenant, $tenantDatabaseName) {
                    // Verify we're connected to the correct database
                    // Ensure tenant connection is available and set as default for the migration run
                    $tenantConnectionConfig = config('database.connections.tenant');
                    if (!$tenantConnectionConfig) {
                        throw new \Exception('Tenant database connection is not configured.');
                    }

                    // Reset any stale tenant connection and set it as default
                    \DB::purge('tenant');
                    \DB::setDefaultConnection('tenant');

                    $currentDefaultConnection = config('database.default');
                    $actualDatabase = \DB::connection('tenant')->getDatabaseName();
                    \Log::info('Running migrations in tenant context', [
                        'tenant_id' => $tenant->id,
                        'expected_database' => $tenantDatabaseName,
                        'actual_database' => $actualDatabase,
                        'current_default_connection' => $currentDefaultConnection,
                        'tenant_connection_config' => $tenantConnectionConfig,
                    ]);
                    
                    if ($actualDatabase !== $tenantDatabaseName) {
                        throw new \Exception("Connected to wrong database! Expected: {$tenantDatabaseName}, Got: {$actualDatabase}");
                    }
                    
                    // Check tables before migration
                    $tablesBefore = \DB::connection('tenant')->select('SHOW TABLES');
                    $tableNamesBefore = array_map(function($table) {
                        return array_values((array)$table)[0];
                    }, $tablesBefore);
                    
                    \Log::info('Tables before migration', [
                        'tenant_id' => $tenant->id,
                        'count' => count($tableNamesBefore),
                    ]);
                    
                    // Run migrations fresh (drops all tables and re-runs)
                    $exitCode = \Artisan::call('migrate:fresh', [
                        '--force' => true,
                        '--database' => 'tenant',
                    ]);
                    
                    $output = \Artisan::output();
                    
                    // Verify tables were created
                    $tablesAfter = \DB::connection('tenant')->select('SHOW TABLES');
                    $tableNamesAfter = array_map(function($table) {
                        return array_values((array)$table)[0];
                    }, $tablesAfter);
                    
                    \Log::info('Tenant migrations completed', [
                        'tenant_id' => $tenant->id,
                        'exit_code' => $exitCode,
                        'database' => \DB::connection('tenant')->getDatabaseName(),
                        'tables_before' => count($tableNamesBefore),
                        'tables_after' => count($tableNamesAfter),
                        'table_names' => array_slice($tableNamesAfter, 0, 10), // Log first 10 tables
                        'output' => $output,
                    ]);
                    
                    if ($exitCode !== 0) {
                        throw new \Exception('Migration failed with exit code: ' . $exitCode . '. Output: ' . $output);
                    }
                    
                    if (count($tableNamesAfter) === 0) {
                        throw new \Exception('No tables were created after migration. Output: ' . $output);
                    }
                    
                    // Double-check we're still on the correct database
                    $finalDatabase = \DB::connection('tenant')->getDatabaseName();
                    if ($finalDatabase !== $tenantDatabaseName) {
                        throw new \Exception("Database changed during migration! Expected: {$tenantDatabaseName}, Got: {$finalDatabase}");
                    }
                });
                
            } catch (\Exception $e) {
                \Log::error('Tenant migration error', [
                    'tenant_id' => $tenant->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw new \Exception('Failed to run migrations: ' . $e->getMessage());
            }

            // Get package data to extract role_permission_values
            $package = Package::find($request->package_id);
            $package_permissions_role = [];
            
            if ($package && !empty($package->role_permission_values)) {
                // Process role_permission_values format: (1,1),(2,1),(3,1) etc.
                $pack_perm_role_pairs = explode('),(', trim($package->role_permission_values, '()'));
                
                // Convert each pair into an associative array
                if (!empty($pack_perm_role_pairs) && $pack_perm_role_pairs != [""]) {
                    $package_permissions_role = array_map(function ($pk_perm_role_p) {
                        $parts = explode(',', trim($pk_perm_role_p));
                        if (count($parts) >= 2) {
                            return [
                                'permission_id' => (int) trim($parts[0]),
                                'role_id' => (int) trim($parts[1]),
                            ];
                        }
                        return null;
                    }, $pack_perm_role_pairs);
                    
                    // Filter out any null values
                    $package_permissions_role = array_filter($package_permissions_role, function($item) {
                        return $item !== null;
                    });
                    $package_permissions_role = array_values($package_permissions_role); // Re-index array
                }
            }
            
            // Get general settings from default database for tenant initialization
            // (General settings are typically in the main app database, not landlord)
            $general_setting = null;
            try {
                $general_setting = \DB::connection(config('database.default'))->table('general_settings')->latest()->first();
            } catch (\Exception $e) {
                \Log::warning('Could not fetch general settings from default database', ['error' => $e->getMessage()]);
            }
            
            // Seed tenant database with initial data including user account
            $tenantData = [
                // General settings
                'site_title' => ($general_setting && isset($general_setting->site_title)) ? $general_setting->site_title : ($request->company_name . ' - SalePro POS'),
                'site_logo' => ($general_setting && isset($general_setting->site_logo)) ? $general_setting->site_logo : '20250102042651.png',
                'package_id' => $request->package_id,
                'subscription_type' => $request->subscription_type,
                'developed_by' => ($general_setting && isset($general_setting->developed_by)) ? $general_setting->developed_by : 'Lioncoders',
                'modules' => (is_array($package->features) && isset($package->features['modules'])) 
                    ? $package->features['modules'] 
                    : ($package->features ?? null), // Get modules from package features if available
                'expiry_date' => $expiryDate ? $expiryDate->format('Y-m-d') : null,
                
                // User information
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'phone' => $request->phone_number,
                'company_name' => $request->company_name,
                
                // Package permissions
                'package_permissions_role' => $package_permissions_role,
            ];
            
            // Set tenant data for seeder
            \Database\Seeders\Tenant\TenantDatabaseSeeder::$tenantData = $tenantData;
            
            // Run seeder using tenants:seed command which properly handles tenant context
            \Log::info('Starting tenant seeding', ['tenant_id' => $tenant->id]);
            try {
                $exitCode = Artisan::call('tenants:seed', [
                    '--tenants' => $tenant->id,
                    '--class' => \Database\Seeders\Tenant\TenantDatabaseSeeder::class,
                ]);
                
                $output = Artisan::output();
                
                // Verify seeding ran on correct database
                $tenant->run(function () use ($tenant, $tenantDatabaseName) {
                    $actualDatabase = \DB::connection()->getDatabaseName();
                    \Log::info('Tenant seeding verification', [
                        'tenant_id' => $tenant->id,
                        'expected_database' => $tenantDatabaseName,
                        'actual_database' => $actualDatabase,
                    ]);
                    
                    if ($actualDatabase !== $tenantDatabaseName) {
                        throw new \Exception("Seeding ran on wrong database! Expected: {$tenantDatabaseName}, Got: {$actualDatabase}");
                    }
                });
                
            \Log::info('Tenant seeding completed', [
                'tenant_id' => $tenant->id,
                'exit_code' => $exitCode,
                'output' => $output,
            ]);
            
            // Ensure required tenant defaults exist & clear cached config
            $tenant->run(function () use ($tenant, $tenantData) {
                $cacheKey = "general_setting:tenant:{$tenant->id}";
                Cache::forget($cacheKey);
                Cache::forget('general_setting'); // legacy key cleanup

                $hasGeneralSettings = \DB::table('general_settings')->exists();
                if (!$hasGeneralSettings) {
                    $defaultModules = [
                        'dashboard','product','purchase','sale','expense',
                        'income','quotation','transfer','return','accounting',
                        'hrm','people','reports','settings',
                    ];

                    $modulesValue = $tenantData['modules'] ?? null;
                    if (is_array($modulesValue)) {
                        $modulesValue = implode(',', array_filter(array_map(function ($item) {
                            return is_array($item) ? json_encode($item) : $item;
                        }, $modulesValue), function ($item) {
                            return $item !== null && $item !== '';
                        }));
                    }
                    if (empty($modulesValue)) {
                        $modulesValue = implode(',', $defaultModules);
                    }

                    $subscriptionType = $tenantData['subscription_type'] ?? 'monthly';
                    $expiryDate = $tenantData['expiry_date'] ?? now()->addDays(30)->format('Y-m-d');

                    \DB::table('general_settings')->insert([
                        'id' => 1,
                        'site_title' => $tenantData['site_title'] ?? ($tenant->company_name . ' - SalePro POS'),
                        'site_logo' => $tenantData['site_logo'] ?? '20250102042651.png',
                        'is_rtl' => 0,
                        'currency' => '1',
                        'package_id' => $tenantData['package_id'] ?? 0,
                        'subscription_type' => $subscriptionType,
                        'staff_access' => 'own',
                        'without_stock' => 'no',
                        'date_format' => 'd/m/Y',
                        'developed_by' => $tenantData['developed_by'] ?? 'Lioncoders',
                        'invoice_format' => 'standard',
                        'decimal' => 2,
                        'state' => 1,
                        'theme' => 'default.css',
                        'modules' => $modulesValue,
                        'currency_position' => 'prefix',
                        'expiry_date' => $expiryDate,
                        'expiry_type' => 'days',
                        'expiry_value' => '0',
                        'is_zatca' => null,
                        'company_name' => $tenantData['company_name'] ?? $tenant->company_name,
                        'vat_registration_number' => null,
                        'is_packing_slip' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
                
                if ($exitCode !== 0) {
                    throw new \Exception('Seeding failed with exit code: ' . $exitCode . '. Output: ' . $output);
                }
            } catch (\Exception $e) {
                \Log::error('Tenant seeding error', [
                    'tenant_id' => $tenant->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw new \Exception('Failed to seed tenant database: ' . $e->getMessage());
            }

            \Log::info('Tenant created successfully', ['tenant_id' => $tenant->id]);
            
            return redirect()->route('superadmin.tenants.index')
                ->with('message', __('db.Client created successfully. Database initialized, migrations completed, and admin user created.'));
        } catch (\Exception $e) {
            \Log::error('Error creating tenant', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['password']),
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', __('db.Error creating client: ') . $e->getMessage());
        }
    }

    /**
     * Display the specified tenant.
     */
    public function show($id)
    {
        $tenant = Tenant::with('package', 'payments')->findOrFail($id);
        return view('landlord.tenants.show', compact('tenant'));
    }

    /**
     * Show the form for editing the specified tenant.
     */
    public function edit($id)
    {
        $tenant = Tenant::findOrFail($id);
        try {
            $packages = Package::all();
        } catch (\Exception $e) {
            $packages = collect();
        }
        return view('landlord.tenants.edit', compact('tenant', 'packages'));
    }

    /**
     * Update the specified tenant.
     */
    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);
        
        // Custom validation for landlord database
        $validator = \Validator::make($request->all(), [
            'package_id' => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->package_id) {
                        $exists = \DB::connection('landlord')->table('packages')->where('id', $value)->exists();
                        if (!$exists) {
                            $fail(__('db.The selected package is invalid.'));
                        }
                    }
                }
            ],
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:255',
            'subscription_type' => 'nullable|in:monthly,yearly,lifetime',
            'expiry_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $tenant->update($request->only([
                'package_id',
                'company_name',
                'email',
                'phone_number',
                'subscription_type',
                'expiry_date'
            ]));

            return redirect()->route('superadmin.tenants.index')
                ->with('message', __('db.Tenant updated successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('db.Error updating tenant: ') . $e->getMessage());
        }
    }

    /**
     * Remove the specified tenant.
     */
    public function destroy($id)
    {
        try {
            $tenant = Tenant::findOrFail($id);
            $tenant->delete();
            
            return redirect()->route('superadmin.tenants.index')
                ->with('message', __('db.Tenant deleted successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('db.Error deleting tenant: ') . $e->getMessage());
        }
    }
}

