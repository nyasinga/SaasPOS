<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Auth;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class Common
{
    use \App\Traits\TenantInfo;

    public function handle(Request $request, Closure $next)
    {
        if (!env('USER_VERIFIED') && session()->has('database')) {
            \Config::set('database.connections.mysql.database', session('database'));
            DB::purge('mysql');
        }

        //get general setting value
        try {
            $general_setting = Cache::remember('general_setting', 60*60*24*365, function () {
                return DB::table('general_settings')->latest()->first();
            });
        } catch (\Exception $e) {
            // If database connection fails or table doesn't exist, set to null
            $general_setting = null;
        }

        // Initialize subdomain variable - always share it even if null
        $subdomain = null;
        
        // Only proceed if general_setting exists and user is authenticated
        if ($general_setting && Auth::check()) {
            $todayDate = date("Y-m-d");
            if(config('database.connections.saleprosaas_landlord')) {
                try {
                    // Only get tenant ID if we're actually on a tenant domain
                    // tenant() will be null on central domains, which is expected
                    $tenant = tenant();
                    if ($tenant) {
                        $subdomain = $this->getTenantId();
                        if($general_setting->expiry_date) {
                            $expiry_date = date("Y-m-d", strtotime($general_setting->expiry_date));
                            if($todayDate > $expiry_date) {
                                auth()->logout();
                                // Redirect all expired accounts to demo-expired page
                                return redirect()->route('demo.expired');
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Silently handle tenant-related errors on central domains
                }
            }
        }
        
        // Always share subdomain (null if not on tenant domain)
        View::share('subdomain', $subdomain);
        //setting language
        View::composer(['backend.layout.0main_rtl', 'backend.layout.main'], function ($view) {
            $languages = Cache::rememberForever('languages_list', function () {
                if (Schema::hasTable('languages')) {
                    return Language::select('id', 'name')->orderBy('name')->get();
                }
                else {
                    return collect();
                }
            });

            $view->with('languages', $languages);
        });

        //setting theme
        if(isset($_COOKIE['theme'])) {
            View::share('theme', $_COOKIE['theme']);
        }
        else {
            View::share('theme', 'light');
        }
        try {
            $currency = Cache::remember('currency', 60*60*24*365, function () use ($general_setting) {
                if (!$general_setting) {
                    return null;
                }
                $settingData = DB::table('general_settings')->select('currency')->latest()->first();
                return $settingData ? \App\Models\Currency::find($settingData->currency) : null;
            });
        } catch (\Exception $e) {
            $currency = null;
        }

        View::share('general_setting', $general_setting);
        View::share('currency', $currency);
        
        // Only set config if general_setting exists
        if ($general_setting && $currency) {
            config(['staff_access' => $general_setting->staff_access, 'is_packing_slip' => $general_setting->is_packing_slip, 'date_format' => $general_setting->date_format, 'currency' => $currency->code, 'currency_position' => $general_setting->currency_position, 'decimal' => $general_setting->decimal, 'is_zatca' => $general_setting->is_zatca, 'company_name' => $general_setting->company_name, 'vat_registration_number' => $general_setting->vat_registration_number, 'without_stock' => $general_setting->without_stock, 'addons' => $general_setting->modules]);
        }

        try {
            $alert_product = DB::table('products')->where('is_active', true)->whereColumn('alert_quantity', '>', 'qty')->count();
            $dso_alert_product = DB::table('dso_alerts')->select('number_of_products')->whereDate('created_at', date("Y-m-d"))->first();
            if($dso_alert_product)
                $dso_alert_product_no = $dso_alert_product->number_of_products;
            else
                $dso_alert_product_no = 0;
            View::share(['alert_product' => $alert_product, 'dso_alert_product_no' => $dso_alert_product_no]);
        } catch (\Exception $e) {
            View::share(['alert_product' => 0, 'dso_alert_product_no' => 0]);
        }
        
        // Only access user-related data if user is authenticated
        if (Auth::check() && $general_setting) {
            try {
                $role = Cache::remember('user_role', 60*60*24*365, function () {
                    return DB::table('roles')->find(Auth::user()->role_id);
                });
                View::share('role', $role);
                $permission_list = Cache::remember('permissions', 60*60*24*365, function () {
                    return DB::table('permissions')->get();
                });
                View::share('permission_list', $permission_list);
                $role_has_permissions = Cache::remember('role_has_permissions', 60*60*24*365, function () {
                    return DB::table('role_has_permissions')->where('role_id', Auth::user()->role_id)->get();
                });
                View::share('role_has_permissions', $role_has_permissions);

                $role_has_permissions_list = Cache::remember('role_has_permissions_list'.Auth::user()->role_id, 60*60*24*365, function () {
                    return DB::table('permissions')->join('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')->where('role_id', Auth::user()->role_id)->select('permissions.name')->get();
                });
                View::share('role_has_permissions_list', $role_has_permissions_list);
            } catch (\Exception $e) {
                // Silently handle errors when accessing user-related data
            }
        }

        try {
            $categories_list = Cache::remember('category_list', 60*60*24*365, function () {
                return DB::table('categories')->where('is_active', true)->get();
            });
            View::share('categories_list', $categories_list);
        } catch (\Exception $e) {
            View::share('categories_list', collect());
        }

        return $next($request);
    }
}
