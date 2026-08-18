<?php

namespace Database\Seeders;

use App\Domain\Mentorship\Actions\AssignMentorToLearner;
use App\Domain\Mentorship\Actions\ScheduleMentorSession;
use App\Domain\Mentorship\Actions\SubmitMentorReview;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Models\User;
use App\Support\Enums\UserRole;
use Illuminate\Database\Seeder;

class MentorshipSeeder extends Seeder
{
    public function run(): void
    {
        $mentors = User::role(UserRole::Mentor->value)->get();
        $learners = User::role(UserRole::Learner->value)->get();

        foreach ($mentors as $mentor) {
            MentorProfile::factory()->create(['user_id' => $mentor->id]);
        }

        $assign = app(AssignMentorToLearner::class);
        $schedule = app(ScheduleMentorSession::class);
        $review = app(SubmitMentorReview::class);

        foreach ($learners->random(min(12, $learners->count())) as $learner) {
            $mentor = $mentors->random();
            $assign->handle($mentor, $learner);

            $session = $schedule->handle($mentor, $learner, now()->addDays(fake()->numberBetween(1, 14)), 30, 'Career check-in', 'https://meet.google.com/'.fake()->lexify('???-????-???'));

            if (fake()->boolean(50)) {
                $review->handle($learner, $mentor, fake()->numberBetween(4, 5), fake()->sentence());
            }
        }

        $this->command?->info('Mentorship seeded: profiles, assignments, sessions, reviews.');
    }
}
