<?php

use App\Providers\AppServiceProvider;
use App\Providers\CodingServiceProvider;
use App\Providers\DomainServiceProvider;
use App\Providers\EventServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\RateLimiterServiceProvider;
use App\Providers\TelescopeServiceProvider;

return [
    AppServiceProvider::class,
    CodingServiceProvider::class,
    EventServiceProvider::class,
    FortifyServiceProvider::class,
    HorizonServiceProvider::class,
    RateLimiterServiceProvider::class,
    TelescopeServiceProvider::class,
    DomainServiceProvider::class,
];
