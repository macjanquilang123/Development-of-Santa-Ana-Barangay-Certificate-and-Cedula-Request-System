<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cedula>
 */
class CedulaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'process_by' => fake()->name(),
            'name' => fake()->name(),
            'address' => fake()->address(),
            'contact_number' => fake()->phoneNumber(),
            'icr_number' => fake()->randomNumber(8),
            'sex' => fake()->randomElement(['Male', 'Female']),
            'citizenship' => fake()->randomElement(['Filipino', 'American', 'German', 'Italian']),
            'civil_status' => fake()->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
            'profession' => fake()->randomElement(['Police', 'Pilot', 'Seaman', 'Captain', 'President', 'Security Guard', 'Project Manager']),
            'height' => fake()->numberBetween(140, 200),
            'weight' => fake()->numberBetween(30, 100),
            'birth_place' => fake()->address(),
            'birth_date' => fake()->date(),
            'date_released' => fake()->date(),
            'status' => fake()->randomElement(['Ready to Pickup', 'Rejected', 'On Process', 'Released'])
        ];
    }
}
