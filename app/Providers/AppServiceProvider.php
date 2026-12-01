<?php

namespace App\Providers;

use App\Models\EcoleSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $ecole;
            static $loaded = false;

            if (!$loaded) {
                $ecole = Schema::hasTable('ecole_settings')
                    ? EcoleSetting::first()
                    : null;

                $loaded = true;
            }

            $view->with('ecole', $ecole);
        });
    }
}