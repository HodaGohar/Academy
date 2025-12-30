<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            // 'type' => $this->faker->randomElement(Lesson::$types),
            'cover_image' => $this->faker->imageUrl(640, 480, 'education', true),
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
        ];
    }
}
