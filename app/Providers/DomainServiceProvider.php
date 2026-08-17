<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Central place to wire cross-domain bindings: event/listener maps, policy
 * registrations, and service-interface bindings (e.g. CodeExecutionService)
 * accumulate here as each app/Domain/* module is built, keeping individual
 * domains free of framework bootstrapping concerns.
 */
class DomainServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $policies = [];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            \Illuminate\Support\Facades\Gate::policy($model, $policy);
        }
    }
}
