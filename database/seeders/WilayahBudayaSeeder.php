<?php

namespace Database\Seeders;

use App\Models\WilayahBudaya;
use Illuminate\Database\Seeder;

class WilayahBudayaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Luhak Agam',
                'slug' => 'agam',
                'jenis' => 'darek',
                'label' => 'Luhak',
                'deskripsi' => 'Salah satu dari Luhak Nan Tigo, wilayah inti budaya Minangkabau di sekitar Gunung Marapi dan Danau Maninjau. Wilayah ini dikenal dengan tradisi adat, seni, dan kuliner khas Agam.',
                'daerah' => 'Bukittinggi, Agam, Lubuk Basung, Maninjau',
            ],
            [
                'nama' => 'Luhak Limo Puluah Koto',
                'slug' => 'limapuluh-koto',
                'jenis' => 'darek',
                'label' => 'Luhak',
                'deskripsi' => 'Bagian dari Luhak Nan Tigo yang terletak di sisi timur dataran tinggi Minangkabau, dikenal dengan lanskap perbukitan seperti Lembah Harau serta tradisi adat yang kuat.',
                'daerah' => 'Payakumbuh, Limapuluh Kota, Harau',
            ],
            [
                'nama' => 'Luhak Tanah Datar',
                'slug' => 'tanah-datar',
                'jenis' => 'darek',
                'label' => 'Luhak',
                'deskripsi' => 'Pusat Luhak Nan Tigo yang melahirkan banyak tradisi adat Minangkabau. Di wilayah inilah terletak Pagaruyung, pusat kerajaan Minangkabau klasik, serta nagari tua Pariangan.',
                'daerah' => 'Batusangkar, Pagaruyung, Pariangan',
            ],
            [
                'nama' => 'Rantau Pasisia',
                'slug' => 'pasisia',
                'jenis' => 'rantau',
                'label' => 'Wilayah persebaran',
                'deskripsi' => 'Wilayah rantau di sepanjang pesisir barat Sumatra yang menjadi jalur perdagangan dan persebaran budaya Minangkabau dengan ciri khas masyarakat pesisir.',
                'daerah' => 'Padang, Pariaman, Painan',
            ],
            [
                'nama' => 'Rantau Daratan',
                'slug' => 'rantau-daratan',
                'jenis' => 'rantau',
                'label' => 'Wilayah persebaran',
                'deskripsi' => 'Wilayah rantau di kawasan daratan bagian timur Sumatra tempat masyarakat Minangkabau bermukim, berdagang, dan mengembangkan tradisinya dengan ciri setempat.',
                'daerah' => 'Kampar, Kuantan, Rokan, Indragiri',
            ],
        ];

        foreach ($data as $item) {
            WilayahBudaya::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
