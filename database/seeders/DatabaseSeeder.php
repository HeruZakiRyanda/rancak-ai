<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            EnsiklopediaSeeder::class,
            CeritaSeeder::class,
            BahasaSeeder::class,
            FilosofiSeeder::class,
            KuisSeeder::class,
            TekatekiSeeder::class,
            EventSeeder::class,
            WilayahBudayaSeeder::class,
            AlatMusikSeeder::class,
        ]);
    }
}
