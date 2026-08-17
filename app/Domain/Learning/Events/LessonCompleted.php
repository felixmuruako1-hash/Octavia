<?php

namespace App\Domain\Learning\Events;

use App\Domain\Learning\Models\LessonProgress;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LessonCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public LessonProgress $progress) {}
}
