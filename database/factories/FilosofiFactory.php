<?php

namespace Database\Factories;

use App\Models\Filosofi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Filosofi>
 */
class FilosofiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->unique()->sentence(3),
            'makna' => fake()->sentence(),
            'deskripsi' => fake()->paragraph(),
            'kategori' => 'Pepatah Adat',
            'gambar' => null,
        ];
    }
}
