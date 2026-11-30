<?php
namespace App\Providers;

use App\Models\EcoleSetting;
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
        View::composer('*', function ($view) {
            static $ecoleLoaded = false;
            static $ecole       = null;

            if (! $ecoleLoaded) {
                $ecole       = EcoleSetting::first();
                $ecoleLoaded = true;
            }

            $view->with('ecole', $ecole);
        });
    }
}