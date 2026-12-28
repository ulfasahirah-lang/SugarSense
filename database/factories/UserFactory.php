<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'weight'            => fake()->randomFloat(1, 45, 100),
            'height'            => fake()->randomFloat(1, 150, 185),
            'age'               => fake()->numberBetween(18, 60),
            'gender'            => fake()->randomElement(['male', 'female']),
            'activity_level'    => fake()->randomElement(['sedentary', 'light', 'moderate', 'active']),
            'daily_sugar_limit' => fake()->randomFloat(1, 20, 35),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
