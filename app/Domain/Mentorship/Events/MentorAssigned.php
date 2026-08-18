<?php

namespace App\Domain\Mentorship\Events;

use App\Domain\Mentorship\Models\MentorAssignment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MentorAssigned
{
    use Dispatchable, SerializesModels;

    public function __construct(public MentorAssignment $assignment) {}
}
