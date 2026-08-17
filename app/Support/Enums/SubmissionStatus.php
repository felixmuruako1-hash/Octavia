<?php

namespace App\Support\Enums;

/**
 * prompt.md §12: Draft/Submitted/Under Review/Reviewed/Resubmission
 * Required/Approved.
 */
enum SubmissionStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Reviewed = 'reviewed';
    case ResubmissionRequired = 'resubmission_required';
    case Approved = 'approved';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::Reviewed => 'Reviewed',
            self::ResubmissionRequired => 'Resubmission Required',
            self::Approved => 'Approved',
        };
    }
}
