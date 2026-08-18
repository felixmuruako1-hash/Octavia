<?php

namespace Database\Factories;

use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Courses\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CodeExercise>
 */
class CodeExerciseFactory extends Factory
{
    protected $model = CodeExercise::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'course_id' => Course::factory(),
            'title' => 'Reverse a string',
            'description' => 'Read a line from stdin and print it reversed.',
            'language' => 'python',
            'starter_code' => "line = input()\n# TODO: print the reversed string\n",
            'solution_code' => "line = input()\nprint(line[::-1])\n",
            'test_cases' => [
                ['input' => "hello\n", 'expected_output' => 'olleh'],
                ['input' => "Octavia\n", 'expected_output' => 'aivatcO'],
            ],
            'time_limit_seconds' => 10,
            'memory_limit_mb' => 128,
        ];
    }
}
