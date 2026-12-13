<?php
namespace App\Providers;

use App\Models\EcoleSetting;
use Illuminate\Support\Facades\Auth;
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

        \Illuminate\Support\Facades\Mail::extend(
            'brevo',
            function (array $config = []) {
                return new \App\Mail\Transport\BrevoTransport(
                    (string) config('services.brevo.key')
                );
            }
        );

        View::composer('*', function ($view) {
            static $settingsBySchool = [];

            $user = Auth::user();

            // L'administrateur SaaS n'appartient à aucune école.
            // On lui présente les paramètres de l'école sélectionnée
            // ultérieurement depuis son espace Super Admin.
            $ecoleId = $user?->ecole_id;

            if (! $ecoleId) {
                $ecole = null;
            } else {
                if (! array_key_exists($ecoleId, $settingsBySchool)) {
                    $settingsBySchool[$ecoleId] = Schema::hasTable('ecole_settings')
                        ? EcoleSetting::where('ecole_id', $ecoleId)->first()
                        : null;
                }

                $ecole = $settingsBySchool[$ecoleId];
            }

            $view->with('ecole', $ecole);
        });
    }
}