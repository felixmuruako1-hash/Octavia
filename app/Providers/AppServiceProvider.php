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
        // Catch silent data-loss bugs (mass assignment misses, N+1 lazy
        // loads) loudly in dev/test rather than in production, per
        // prompt.md §27/§50. Deliberately skips
        // preventAccessingMissingAttributes(): Eloquent's create() never
        // hydrates nullable columns that weren't explicitly passed, so that
        // specific check fires on every ordinary `Model::create([...])`
        // call rather than on real bugs.
        if (! $this->app->isProduction()) {
            Model::preventLazyLoading();
            Model::preventSilentlyDiscardingAttributes();
        }

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
