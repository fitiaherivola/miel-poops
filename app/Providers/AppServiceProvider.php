<?php

namespace App\Providers;

use App\Services\AlerteService;
use Illuminate\Support\Facades\Auth;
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
        // À l'affichage de la cloche, les échéances du responsable sont vérifiées :
        // aucune commande à lancer pour les voir dans l'interface.
        View::composer('components.cloche', function () {
            $user = Auth::user();

            if ($user?->isResponsable() && $user->exploitation_id) {
                app(AlerteService::class)->echeances($user->exploitation_id);
            }
        });
    }
}
