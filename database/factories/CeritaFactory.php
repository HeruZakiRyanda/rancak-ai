<?php

namespace Database\Factories;

use App\Models\Cerita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cerita>
 */
class CeritaFactory extends Factory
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
            'isi' => fake()->paragraphs(3, true),
            'gambar' => null,
        ];
    }
}
