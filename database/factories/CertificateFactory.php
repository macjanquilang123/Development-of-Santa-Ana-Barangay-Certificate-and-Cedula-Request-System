<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Certificate>
 */
class CertificateFactory extends Factory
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
            'purpose' => fake()->realText(),
            'request_type' => fake()->randomElement(['Barangay Indigency', 'Barangay Certification']),
            'name' => fake()->name(),
            'age' => fake()->numberBetween(16, 80),
            'citizenship' => fake()->randomElement(['Filipino', 'American', 'German']),
            'civil_status' => fake()->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
            'zone' => fake()->randomElement(['Zone1','Zone1', 'Zone2', 'Zone3', 'Zone4', 'Zone5', 'Zone6', 'Zone7', 'Zone8']),
            'barangay' => fake()->randomElement(['Barangay Uno', 'Barangay Dos', 'Barangay Tres', 'Barangay Kwatro', 'Barangay Singko']),
            'municipality' => fake()->randomElement(['Villanueva', 'Tagoloan', 'Jasaan', 'Balingoan']),
            'province' => fake()->randomElement(['Misamis Oriental', 'Misamis Occidental', 'Bukidnon', 'Agusan']),
            'sex' => fake()->randomElement(['Male', 'Female']),
            'zone_clearance' => fake()->filePath(),
            'date_released' => fake()->date(),
            'status' => fake()->randomElement(['Ready to Pickup', 'Rejected', 'On Process', 'Released'])
        ];
    }
}
