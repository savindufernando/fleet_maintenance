<?php

namespace Database\Factories;

use App\Models\ServiceParts;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceParts>
 */
class ServicePartsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'part_name' => fake()->unique()->words(2, true),
            'part_cost' => fake()->randomFloat(2, 0, 9999),
        ];
    }
}
