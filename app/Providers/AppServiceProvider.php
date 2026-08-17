<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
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
        // Never trust client-provided IDs/roles/prices; catch silent data-loss
        // bugs (mass assignment misses, missing relations) loudly in dev/test
        // rather than in production per prompt.md §27/§50.
        Model::shouldBeStrict(! $this->app->isProduction());

        Model::unguard(false);

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
