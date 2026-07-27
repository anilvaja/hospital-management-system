<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share hospital settings globally with all views safely
        View::composer('*', function ($view) {
            try {
                $hospitalSetting = Setting::first() ?? new Setting([
                    'hospital_name' => 'Bharda Hospital',
                    'tagline' => 'Medical System',
                    'primary_color' => '#10b981',
                    'secondary_color' => '#0f172a',
                    'accent_color' => '#0d9488',
                    'theme_preset' => 'emerald',
                    'tax_percentage' => 18.00,
                    'currency_symbol' => '₹',
                    'currency_code' => 'INR',
                ]);
            } catch (\Throwable $e) {
                $hospitalSetting = new Setting([
                    'hospital_name' => 'Bharda Hospital',
                    'tagline' => 'Medical System',
                    'primary_color' => '#10b981',
                    'secondary_color' => '#0f172a',
                    'accent_color' => '#0d9488',
                    'theme_preset' => 'emerald',
                    'tax_percentage' => 18.00,
                    'currency_symbol' => '₹',
                    'currency_code' => 'INR',
                ]);
            }
            $view->with('hospitalSetting', $hospitalSetting);
        });
    }
}
