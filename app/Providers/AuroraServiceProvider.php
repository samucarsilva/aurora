<?php

namespace App\Providers;

use App\Models\Aurora;

use Exception;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AuroraServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap any application services.
     */

    public function boot(): void
    {
        try {

            $defaults = $this->getDefaultSettings();
            $settings = $defaults;

            if (Schema::hasTable('aurora')) {
                
                // Keeping the settings in the cache.

                $dbSettings = Cache::rememberForever('platform_settings', function () {
                    return Aurora::pluck('value', 'key')->all();
                });

                $settings = array_merge($defaults, $dbSettings);

                View::share('config', $settings);

            }
            
            View::share('config', $settings);

        } catch (Exception $e) {
            
            Log::error('Error loading platform settings: ' . $e->getMessage());
            View::share('config', $this->getDefaultSettings());

        }
    }

    /**
     * Get default settings when database is unavailable.
     */

    private function getDefaultSettings(): array
    {
        return [
            'site_name' => config('app.name', trans('aurora.platform.name')),
            'logo_path' => null,
        ];
    }

}