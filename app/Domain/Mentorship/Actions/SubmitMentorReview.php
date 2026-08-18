<?php

namespace App\Domain\Mentorship\Actions;

use App\Domain\Mentorship\Models\MentorProfile;
use App\Domain\Mentorship\Models\MentorReview;
use App\Models\User;

class SubmitMentorReview
{
    public function handle(User $learner, User $mentor, int $rating, ?string $comment, ?int $sessionId = null): MentorReview
    {
        $review = MentorReview::create([
            'mentor_id' => $mentor->id,
            'learner_id' => $learner->id,
            'mentor_session_id' => $sessionId,
            'rating' => $rating,
            'comment' => $comment,
        ]);

        $profile = MentorProfile::firstOrCreate(['user_id' => $mentor->id]);
        $profile->update([
            'average_rating' => MentorReview::where('mentor_id', $mentor->id)->avg('rating') ?? 0,
            'total_reviews' => MentorReview::where('mentor_id', $mentor->id)->count(),
        ]);

        return $review;
    }
}
