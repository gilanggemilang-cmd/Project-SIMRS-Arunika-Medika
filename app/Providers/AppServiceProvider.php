<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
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
        View::share('lowStockCount', 0);

        try {
            if (Schema::hasTable('obat')) {
                View::share('lowStockCount', (int) DB::table('obat')->where('stok', '<', 10)->count());
            }
        } catch (\Throwable $e) {
            View::share('lowStockCount', 0);
        }
    }
}
