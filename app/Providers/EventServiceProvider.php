<?php

namespace App\Providers;

use App\Domain\Learning\Events\LessonCompleted;
use App\Domain\Learning\Listeners\UpdateCourseProgress;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

/**
 * Domain models live outside app/Listeners (Laravel's auto-discovery
 * default), so every domain's event -> listener wiring is registered
 * here explicitly rather than relying on convention-based discovery.
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        LessonCompleted::class => [
            UpdateCourseProgress::class,
        ],
    ];
}
