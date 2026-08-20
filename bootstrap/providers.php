<?php

use App\Providers\AppServiceProvider;
use App\Providers\CodingServiceProvider;
use App\Providers\DomainServiceProvider;
use App\Providers\EventServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\RateLimiterServiceProvider;
use App\Providers\TelescopeServiceProvider;
use Laravel\Telescope\TelescopeApplicationServiceProvider;

return array_values(array_filter([
    AppServiceProvider::class,
    CodingServiceProvider::class,
    EventServiceProvider::class,
    FortifyServiceProvider::class,
    HorizonServiceProvider::class,
    RateLimiterServiceProvider::class,
    // laravel/telescope lives in require-dev; a --no-dev production install
    // (see Dockerfile) never puts it in vendor/, so its class is absent and
    // TelescopeServiceProvider (which extends a Telescope base class) would
    // otherwise crash the app on boot regardless of TELESCOPE_ENABLED, which
    // only gates recording, not class availability.
    class_exists(TelescopeApplicationServiceProvider::class) ? TelescopeServiceProvider::class : null,
    DomainServiceProvider::class,
]));
