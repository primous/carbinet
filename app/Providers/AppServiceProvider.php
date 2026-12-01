<?php

namespace App\Providers;

use App\Models\ParametreCabinet;
use App\Models\Pilier;
use App\Models\Service;
use App\Observers\CabinetCacheObserver;
use App\Support\CabinetSettings;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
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
        Model::shouldBeStrict(! app()->isProduction());

        ParametreCabinet::observe(CabinetCacheObserver::class);
        Pilier::observe(CabinetCacheObserver::class);
        Service::observe(CabinetCacheObserver::class);

        // Coordonnées du cabinet (paramètres de l'admin) disponibles dans toutes les vues : $cabinet['phone'], etc.
        View::composer('*', function ($view): void {
            $view->with('cabinet', CabinetSettings::all());
        });

        Event::listen(Login::class, function (Login $event): void {
            if (method_exists($event->user, 'forceFill')) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }
}
