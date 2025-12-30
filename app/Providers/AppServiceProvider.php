<?php

namespace App\Providers;

use App\Models\Lesson;
use App\Models\OQAnswer;
use App\Observers\OQAnswerObserver;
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
        OQAnswer::observe(OQAnswerObserver::class);
        Lesson::observe(OQAnswerObserver::class);
    }
}
