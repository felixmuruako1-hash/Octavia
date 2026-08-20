<?php

namespace Database\Factories;

use App\Domain\Courses\Models\Lesson;
use App\Domain\Courses\Models\LessonContentBlock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LessonContentBlock>
 */
class LessonContentBlockFactory extends Factory
{
    protected $model = LessonContentBlock::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'type' => 'html',
            'body' => '<p>'.fake()->paragraph().'</p>',
            'order' => 0,
        ];
    }

    public function image(): static
    {
        return $this->state(fn () => [
            'type' => 'image',
            'body' => null,
        ]);
    }
}
