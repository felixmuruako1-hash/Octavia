<?php

namespace App\Domain\Assessments\Events;

use App\Domain\Assessments\Models\QuizAttempt;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuizCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public QuizAttempt $attempt) {}
}
