<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Auditeur;
use App\Models\Recrutement;
use App\Observers\RecrutementObserver;
use App\Models\TestAdmi;
use App\Observers\TestAdmiObserver;
use Illuminate\Support\Facades\Blade;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enregistrement des observers
        Recrutement::observe(RecrutementObserver::class);
          TestAdmi::observe(TestAdmiObserver::class);
           Blade::if('permission', function ($permission) {
        return auth()->check() && auth()->user()->hasPermission($permission);
    });

    }



    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }


}
