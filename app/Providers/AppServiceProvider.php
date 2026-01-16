<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use App\Models\Translation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Stancl\Tenancy\Events\TenancyBootstrapped;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Config;
use App\Models\GeneralSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    public function boot()
    {
        Schema::defaultStringLength(191);
        $this->app->bind(\App\ViewModels\ISmsModel::class, \App\ViewModels\SmsModel::class);

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }


        if (app()->runningInConsole()) {
            return;
        }

        $translationLogic = function () {
            try {
                if (!DB::connection()->getDatabaseName()) {
                    return;
                }
            } catch (\Exception $e) {
                // Skip logic if DB connection fails
                return;
            }

            try {
                if (isset($_COOKIE['language'])) {
                    App::setLocale($_COOKIE['language']);
                }
                elseif (Schema::hasTable('languages')) {
                    $language = DB::table('languages')->where('is_default', true)->first();
                    App::setLocale($language->language ?? 'en');
                }
                else {
                    App::setLocale('en');
                }

                if (Schema::hasTable('translations')) {
                    $currentLocale = App::getLocale();

                    $translations = Cache::rememberForever("translations_{$currentLocale}", function () use ($currentLocale) {
                        return \App\Models\Translation::getTrnaslactionsByLocale($currentLocale);
                    });

                    if (!empty($translations)) {
                        app('translator')->addLines($translations, $currentLocale);
                    }
                }
            } catch (\Exception $e) {
                // Optional: log the error
                // Log::error($e->getMessage());
            }
        };

        if (config('database.connections.saleprosaas_landlord')) {
            // In SaaS mode, load translations for tenant domains
            Event::listen(TenancyBootstrapped::class, function () use ($translationLogic) {
                $translationLogic();
            });
            // Also load translations immediately for central domain (superadmin routes)
            // This ensures translations work on non-tenant routes
            $translationLogic();
        } else {
            $translationLogic();
        }


        try {
            // Always use the default database connection for general_settings
            // On central domains, this should be the regular app database (not landlord)
            // The landlord database is only for tenant metadata
            $connection = config('database.default');
            
            // Check if table exists and get settings
            if (Schema::connection($connection)->hasTable('general_settings')) {
                $settings = GeneralSetting::on($connection)->first();
                if ($settings && $settings->timezone) {
                    Config::set('app.timezone', $settings->timezone);
                    date_default_timezone_set($settings->timezone);
                }
            }
        } catch (\Exception $e) {
            // Silently handle errors - don't break the app if settings can't be loaded
        }
    }


}


