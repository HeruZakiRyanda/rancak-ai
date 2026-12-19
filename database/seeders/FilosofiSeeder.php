<?php

namespace Database\Seeders;

use App\Models\Filosofi;
use Illuminate\Database\Seeder;

class FilosofiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sayings = [
            [
                'judul' => 'Alam Takambang Jadi Guru',
                'makna' => 'Alam dan pengalaman menjadi sumber pelajaran bagi kehidupan.',
                'deskripsi' => 'Pepatah ini mengajak masyarakat untuk belajar dari alam, pengalaman, dan peristiwa di sekitarnya.',
                'kategori' => 'Pepatah Adat',
            ],
            [
                'judul' => 'Adat Basandi Syarak, Syarak Basandi Kitabullah',
                'makna' => 'Adat Minangkabau berlandaskan syariat Islam dan Kitabullah.',
                'deskripsi' => 'Falsafah yang menggambarkan hubungan adat dan ajaran Islam dalam kehidupan masyarakat Minangkabau.',
                'kategori' => 'Falsafah',
            ],
            [
                'judul' => 'Dima Bumi Dipijak, Disinan Langik Dijunjuang',
                'makna' => 'Hormati aturan dan kebiasaan di tempat kita berada.',
                'deskripsi' => 'Pepatah ini mengajarkan sikap menghargai adat setempat ketika hidup atau berkunjung ke suatu daerah.',
                'kategori' => 'Pepatah Adat',
            ],
            [
                'judul' => 'Barek Samo Dipikua, Ringan Samo Dijinjiang',
                'makna' => 'Pekerjaan dan tanggung jawab sebaiknya ditanggung bersama.',
                'deskripsi' => 'Ungkapan tentang gotong royong, kebersamaan, dan saling membantu dalam kehidupan kaum dan masyarakat.',
                'kategori' => 'Pepatah Adat',
            ],
        ];

        foreach ($sayings as $saying) {
            Filosofi::query()->updateOrCreate(
                ['judul' => $saying['judul']],
                $saying,
            );
        }
    }
}
