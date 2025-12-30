<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Subject;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(3),
            'image' =>$this->faker->numberBetween(1, 12),

            'price' => $this->faker->randomFloat(2, 10, 500),
            // 'lessons' => $this->faker->numberBetween(5, 50) . ' lessons',
            // 'students' => $this->faker->numberBetween(10, 1000) . ' students',
            'subject_id' => Subject::factory(),
            'user_id' => User::factory(),
        ];
    }
}
