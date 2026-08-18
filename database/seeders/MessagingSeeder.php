<?php

namespace Database\Seeders;

use App\Domain\Mentorship\Models\MentorAssignment;
use App\Domain\Messaging\Actions\SendMessage;
use App\Domain\Messaging\Actions\StartConversation;
use Illuminate\Database\Seeder;

class MessagingSeeder extends Seeder
{
    public function run(): void
    {
        // SendMessage broadcasts on every call (ShouldBroadcastNow); the
        // seeder shouldn't require a live Reverb server just to insert
        // demo data, so it broadcasts to the log instead for this run.
        config(['broadcasting.default' => 'log']);

        $start = app(StartConversation::class);
        $send = app(SendMessage::class);

        $assignments = MentorAssignment::with(['mentor', 'learner'])->where('status', 'active')->get();

        foreach ($assignments as $assignment) {
            $conversation = $start->direct($assignment->learner, $assignment->mentor);

            $exchange = [
                [$assignment->learner, 'Hi! Excited to start working with you.'],
                [$assignment->mentor, "Welcome aboard! Let's set up a time to go over your goals."],
                [$assignment->learner, "Sounds great, I'm free most afternoons this week."],
            ];

            foreach ($exchange as [$sender, $body]) {
                $send->handle($sender, $conversation, $body);
            }
        }

        $this->command?->info("Messaging seeded: {$assignments->count()} conversations.");
    }
}
