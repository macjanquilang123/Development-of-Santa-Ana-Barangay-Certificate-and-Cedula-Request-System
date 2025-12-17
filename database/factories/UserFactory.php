<?php

namespace Database\Factories;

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
            'role' => 'resident',
            'name' => fake()->name(),
            'address' => fake()->address(),
            'contact_number' => fake()->phoneNumber(),
            'icr_number' => fake()->randomNumber(8),
            'sex' => fake()->randomElement(['Male', 'Female']),
            'citizenship' => fake()->randomElement(['Filipino', 'American', 'German']),
            'civil_status' => fake()->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
            'profession' => fake()->randomElement(['Software Engineer', 'Civil Engineer', 'Police', 'Teacher', 'Drug Pusher', 'Pusher']),
            'height' => fake()->numberBetween(140, 200),
            'weight' => fake()->numberBetween(30, 100),
            'birth_place' => fake()->address(),
            'birth_date' => fake()->date(),
            'image_path' => fake()->imageUrl(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     *
     * When this function is called from a seeder, it will populate those fields with these.
     * By default (not calling this function) this factory will seed as a resident role.
     *
     */
    public function captain(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'captain',
                'address' => null,
                'icr_number' => null,
                'sex' => null,
                'citizenship' => null,
                'civil_status' => null,
                'profession' => null,
                'height' => null,
                'weight' => null,
                'birth_place' => null,
                'birth_date' => null,
            ];
        });
    }

    /**
     *
     * When this function is called from a seeder, it will populate those fields with these.
     * By default (not calling this function) this factory will seed as a resident role.
     *
     */
    public function staff(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'staff',
                'address' => null,
                'icr_number' => null,
                'sex' => null,
                'citizenship' => null,
                'civil_status' => null,
                'profession' => null,
                'height' => null,
                'weight' => null,
                'birth_place' => null,
                'birth_date' => null,
            ];
        });
    }
}
