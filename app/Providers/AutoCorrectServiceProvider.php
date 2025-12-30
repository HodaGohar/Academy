<?php

namespace App\Providers;

use App\Services\AutoCorrectService;
use Illuminate\Support\ServiceProvider;

class AutoCorrectServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AutoCorrectService::class, function ($app) {
            return new AutoCorrectService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
