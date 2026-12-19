<?php

namespace Database\Factories;

use App\Models\Ensiklopedia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ensiklopedia>
 */
class EnsiklopediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->words(2, true),
            'deskripsi' => fake()->paragraph(),
            'gambar' => null,
            'kategori' => fake()->randomElement(['Rumah Adat', 'Pakaian Adat', 'Makanan']),
        ];
    }
}
