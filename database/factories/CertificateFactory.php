<?php

namespace Database\Factories;

use App\Domain\Certificates\Models\Certificate;
use App\Domain\Courses\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'certificate_number' => 'OCT-'.now()->format('Y').'-'.Str::upper(Str::random(8)),
            'issued_at' => now(),
        ];
    }
}
