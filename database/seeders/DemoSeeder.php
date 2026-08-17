<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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
    }
}
