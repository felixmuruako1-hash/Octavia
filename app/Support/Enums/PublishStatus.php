<?php

namespace App\Support\Enums;

/**
 * Shared by Course and LearningPath (prompt.md §7: Draft/Review/
 * Published/Archived). Only Published content is ever visible to
 * learners — every learner-facing query filters on this.
 */
enum PublishStatus: string
{
    case Draft = 'draft';
    case Review = 'review';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
