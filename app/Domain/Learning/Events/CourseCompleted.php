<?php

namespace App\Domain\Learning\Events;

use App\Domain\Learning\Models\CourseProgress;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public CourseProgress $progress) {}
}
