<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

/**
 * Realistic development data per prompt.md §42. Grows alongside each
 * domain phase (courses, mentorship, messaging, community, ...) — kept as
 * a single seeder rather than one-per-domain so the demo dataset stays
 * internally consistent (the same demo learners show up enrolled in demo
 * courses, assigned to demo mentors, posting in demo community threads).
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->administrator()->create([
            'name' => 'Ada Lovelace',
            'email' => 'admin@octavia.test',
        ]);

        $instructors = User::factory()->count(3)->instructor()->create();
        $mentors = User::factory()->count(6)->mentor()->create();
        $learners = User::factory()->count(24)->learner()->create();

        $this->command?->info(sprintf(
            'Demo identities seeded: 1 admin (%s), %d instructors, %d mentors, %d learners.',
            $admin->email,
            $instructors->count(),
            $mentors->count(),
            $learners->count(),
        ));

        $this->call(CoursesSeeder::class);
        $this->call(AssessmentsSeeder::class);
        $this->call(MentorshipSeeder::class);
        $this->call(MessagingSeeder::class);
        $this->call(CommunitySeeder::class);

        // Every seeder above dispatches real domain events (LessonCompleted,
        // AssignmentSubmitted, MentorAssigned, MessageSent, ...), whose
        // listeners and any notifications they send are genuinely queued
        // across high/default/notifications — and some of those chain
        // further (GenerateCertificate on `notifications` dispatches
        // SendCertificateIssuedNotification onto `default`), so a single
        // pass over each queue isn't enough to catch jobs spawned by a
        // later queue. Two full passes covers that one level of fan-out
        // without a worker needing to run during `db:seed`.
        foreach ([1, 2] as $pass) {
            foreach (['high', 'default', 'notifications'] as $queue) {
                Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => $queue]);
            }
        }
    }
}
