<?php

namespace Database\Factories;

use App\Models\Bahasa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bahasa>
 */
class BahasaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'indonesia' => fake()->unique()->word(),
            'minang' => fake()->word(),
            'kategori' => 'kata benda',
            'contoh' => null,
        ];
    }
}
