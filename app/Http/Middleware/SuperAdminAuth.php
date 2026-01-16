<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\View;
use DB;
use Cache;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\App;

class SuperAdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated using the landlord guard
        if(Auth::guard('landlord')->check()) {
            // Set locale
            if(isset($_COOKIE['language'])) {
                App::setLocale($_COOKIE['language']);
            } 
            else {
                try {
                    // Use landlord connection for superadmin routes
                    $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                    if (Schema::connection($connection)->hasTable('languages')) {
                        $language = DB::connection($connection)->table('languages')->where('is_default', true)->first();
                        App::setLocale($language->language ?? 'en');
                    } else {
                        App::setLocale('en');
                    }
                } catch (\Exception $e) {
                    App::setLocale('en');
                }
            }
            
            // Load translations for superadmin (landlord database)
            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                if (Schema::connection($connection)->hasTable('translations')) {
                    $currentLocale = App::getLocale();
                    $translations = Cache::rememberForever("translations_landlord_{$currentLocale}", function () use ($currentLocale, $connection) {
                        $translationModel = new Translation();
                        $translationModel->setConnection($connection);
                        return $translationModel->where('locale', $currentLocale)
                            ->get()
                            ->mapWithKeys(function ($item) {
                                return [$item->group . '.' . $item->key => $item->value];
                            })
                            ->toArray();
                    });
                    
                    if (!empty($translations)) {
                        app('translator')->addLines($translations, $currentLocale);
                    }
                }
            } catch (\Exception $e) {
                // If translations can't be loaded, continue without them
            }
            //setting theme
            if(isset($_COOKIE['theme'])) {
                View::share('theme', $_COOKIE['theme']);
            }
            else {
                View::share('theme', 'light');
            }
            //get general setting value (use landlord connection for superadmin)
            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                $general_setting = DB::connection($connection)->table('general_settings')->latest()->first();
                $default_language = DB::connection($connection)->table('languages')->where('is_default', true)->first();
                if($default_language)
                    $lang_id = $default_language->id;
                else
                    $lang_id = 1;
                
                // If general_setting is null, create a default object
                if(!$general_setting) {
                    $general_setting = (object)[
                        'site_title' => 'SalePro SaaS',
                        'site_logo' => null,
                        'theme' => 'default.css',
                        'is_rtl' => false,
                        'date_format' => 'Y-m-d',
                        'developed_by' => 'LionCoders'
                    ];
                }
                
                View::share('general_setting', $general_setting);
                View::share('lang_id', $lang_id);
                config(['date_format' => $general_setting->date_format, 'lang_id' => $lang_id]);
            } catch (\Exception $e) {
                // If tables don't exist, set defaults
                $general_setting = (object)[
                    'site_title' => 'SalePro SaaS',
                    'site_logo' => null,
                    'theme' => 'default.css',
                    'is_rtl' => false,
                    'date_format' => 'Y-m-d',
                    'developed_by' => 'LionCoders'
                ];
                View::share('general_setting', $general_setting);
                View::share('lang_id', 1);
            }

            // Share user role and permissions if user is authenticated (use landlord connection)
            // Note: Landlord users may not have role_id, so we'll skip role/permission sharing for now
            // If you need roles/permissions for landlord users, you'll need to add those tables to landlord DB
            View::share('role', null);
            View::share('permission_list', collect());
            View::share('role_has_permissions', collect());
            View::share('role_has_permissions_list', collect());

            // Share currency if available (use landlord connection)
            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                $currency = Cache::remember('currency_landlord', 60*60*24*365, function () use ($connection) {
                    $settingData = DB::connection($connection)->table('general_settings')->select('currency')->latest()->first();
                    return $settingData ? \App\Models\Currency::on($connection)->find($settingData->currency) : null;
                });
                View::share('currency', $currency);
            } catch (\Exception $e) {
                View::share('currency', null);
            }

            // Share other common variables (use landlord connection)
            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                $alert_product = DB::connection($connection)->table('products')->where('is_active', true)->whereColumn('alert_quantity', '>', 'qty')->count();
                $dso_alert_product = DB::connection($connection)->table('dso_alerts')->select('number_of_products')->whereDate('created_at', date("Y-m-d"))->first();
                if($dso_alert_product)
                    $dso_alert_product_no = $dso_alert_product->number_of_products;
                else
                    $dso_alert_product_no = 0;
                View::share(['alert_product' => $alert_product, 'dso_alert_product_no' => $dso_alert_product_no]);
            } catch (\Exception $e) {
                View::share(['alert_product' => 0, 'dso_alert_product_no' => 0]);
            }

            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                $categories_list = Cache::remember('category_list_landlord', 60*60*24*365, function () use ($connection) {
                    return DB::connection($connection)->table('categories')->where('is_active', true)->get();
                });
                View::share('categories_list', $categories_list);
            } catch (\Exception $e) {
                View::share('categories_list', collect());
            }

            // Share languages - ensure it's always set using View Composer for landlord layouts (use landlord connection)
            View::composer(['landlord.layout.main'], function ($view) {
                try {
                    $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                    $languages = Cache::rememberForever('languages_list_landlord', function () use ($connection) {
                        if (Schema::connection($connection)->hasTable('languages')) {
                            return Language::on($connection)->select('id', 'name')->orderBy('name')->get();
                        }
                        else {
                            return collect();
                        }
                    });
                } catch (\Exception $e) {
                    $languages = collect();
                }
                $view->with('languages', $languages ?? collect());
            });
            
            // Also share globally as fallback
            try {
                $connection = config('database.connections.landlord') ? 'landlord' : config('database.default');
                $languages = Cache::rememberForever('languages_list_landlord', function () use ($connection) {
                    if (Schema::connection($connection)->hasTable('languages')) {
                        return Language::on($connection)->select('id', 'name')->orderBy('name')->get();
                    }
                    else {
                        return collect();
                    }
                });
            } catch (\Exception $e) {
                $languages = collect();
            }
       View::share('languages', $languages ?? collect());
       
       // Share central domain for tenant views
       $centralDomain = env('CENTRAL_DOMAIN', 'saleprosaas.com');
       // Remove port if present
       $centralDomain = preg_replace('/:\d+$/', '', $centralDomain);
       View::share('central_domain', $centralDomain);

       return $next($request);
        }
        return redirect('superadmin-login');
    }
}
