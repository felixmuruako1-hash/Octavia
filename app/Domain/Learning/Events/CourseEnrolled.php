<?php

namespace App\Domain\Learning\Events;

use App\Domain\Learning\Models\CourseEnrollment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseEnrolled
{
    use Dispatchable, SerializesModels;

    public function __construct(public CourseEnrollment $enrollment) {}
}
