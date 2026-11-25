<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Auditeur;
use App\Models\Recrutement;
use App\Observers\RecrutementObserver;
use App\Models\TestAdmi;
use App\Observers\TestAdmiObserver;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

//     DB::listen(function ($query) {
//     static $n = 0;
//     $n++;

//     $caller = '?';
//     foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 40) as $frame) {
//         $file = str_replace('\\', '/', $frame['file'] ?? '');
//         if (str_contains($file, '/app/') || str_contains($file, 'storage/framework/views')) {
//             $caller = basename($file) . ':' . ($frame['line'] ?? '?');
//             break;
//         }
//     }

//     Log::info("#{$n} | " . round($query->time, 1) . "ms | {$caller} | {$query->sql}");
// });
    }



    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }


}
