<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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

        // Domain models live under app/Domain/{Domain}/Models rather than
        // App\Models, so Factory's default "swap App\Models\ for
        // Database\Factories\" convention can't find them in either
        // direction. Every factory lives flat in database/factories/
        // named `{Model}Factory` regardless of the model's namespace, so
        // both resolvers match on class basename instead of namespace.
        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'Database\\Factories\\'.class_basename($modelName).'Factory'
        );

        Factory::guessModelNamesUsing(function (Factory $factory) {
            $factoryBasename = class_basename($factory::class);
            $modelBasename = Str::beforeLast($factoryBasename, 'Factory');

            $domainGuess = collect(File::directories(app_path('Domain')))
                ->map(fn ($domainPath) => 'App\\Domain\\'.class_basename($domainPath)."\\Models\\{$modelBasename}")
                ->first(fn ($class) => class_exists($class));

            return $domainGuess ?? "App\\Models\\{$modelBasename}";
        });
    }
}
