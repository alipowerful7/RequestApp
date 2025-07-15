<?php

namespace App\Providers;

use App\Services\CircuitBreaker;
use App\Services\WebsiteService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            'App\Repositories\Website\WebsiteRepositoryInterface',
            'App\Repositories\Website\WebsiteRepository'
        );


        $this->app->bind('circuitBreaker', function () {
            return new CircuitBreaker();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
