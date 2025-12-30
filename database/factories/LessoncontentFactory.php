<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LessonContent>
 */
class LessoncontentFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'content' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(Lesson::$types),
            'lesson_id' => Lesson::factory(),
        ];
    }
}
