<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->numerify('#######').fake()->randomLetter(),
            'email' => fake()->unique()->safeEmail(),
            'name' => fake()->name(),
            'title' => fake()->jobTitle(),
            'reports_to_id' => null,
            'sort_order' => 0,
        ];
    }

    public function reportingTo(\App\Models\Employee $manager): static
    {
        return $this->state(fn () => [
            'reports_to_id' => $manager->id,
        ]);
    }
}
