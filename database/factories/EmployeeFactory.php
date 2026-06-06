<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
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
            'user_id' => User::factory(),

            'name' => fake()->name(),

            'email' => fake()->unique()->safeEmail(),

            'phone' => fake()->numerify('##########'),

            'designation' => fake()->randomElement([
                'PHP Developer',
                'Laravel Developer',
                'Frontend Developer',
                'Backend Developer',
                'Project Manager',
            ]),

            'salary' => fake()->numberBetween(
                20000,
                150000
            ),

            'image' => null,
        ];
    }
}
