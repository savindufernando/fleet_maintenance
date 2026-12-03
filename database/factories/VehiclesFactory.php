<?php

namespace Database\Factories;

use App\Models\Vehicles;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Vehicles>
 */
class VehiclesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'make' => fake()->word(),
            'model' => fake()->word(),
            'year' => fake()->numberBetween(2000, (int) now()->format('Y')),
            'vin' => strtoupper(Str::random(17)),
            'license_plate' => strtoupper(fake()->unique()->bothify('??##??')),
            'vehicle_type' => fake()->word(),
        ];
    }
}
