<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fname' => $this->faker->firstName,
            'lname' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail(),
            'verification_code' => $this->faker->numerify('######'),
            'type' => $this->faker->randomElement(User::$types),
            'phone' => $this->faker->unique()->phoneNumber,
            'DoB' => $this->faker->date(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'code_expire_at' => $this->faker->time(),
            'remember_token' => Str::random(6),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
