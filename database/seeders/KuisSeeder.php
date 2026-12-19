<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kuis;
class KuisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'pertanyaan' => 'Rumah adat suku Minangkabau disebut...',
                'pilihan_a' => 'Rumah Gadang',
                'pilihan_b' => 'Rumah Joglo',
                'pilihan_c' => 'Rumah Tongkonan',
                'pilihan_d' => 'Rumah Kebaya',
                'jawaban_benar' => 'a',
                'pembahasan' => 'Rumah Gadang adalah rumah adat khas Minangkabau dengan atap bergonjong.',
            ],

            [
                'pertanyaan' => 'Baju adat yang digunakan oleh wanita minang disebut...',
                'pilihan_a' => 'Teluk Belanga',
                'pilihan_b' => 'Pakaian Penghulu',
                'pilihan_c' => 'Ulee Balang',
                'pilihan_d' => 'Baju Kuruang Basiba',
                'jawaban_benar' => 'd',
                'pembahasan' => 'Baju adat yang digunakan oleh wanita minang adalah Baju Kuruang Basiba.',
            ],
            [
                'pertanyaan' => 'Legenda Malin Kundang berasal dari desa nelayan di daerah mana...',
                'pilihan_a' => 'Ngarai Sianok, Bukittinggi kota',
                'pilihan_b' => 'Pantai Gandoriah, Pariaman',
                'pilihan_c' => 'Danau Maninjau, Kabupaten Agam',
                'pilihan_d' => 'Pantai Air Manis, Padang',
                'jawaban_benar' => 'd',
                'pembahasan' => 'Legenda Malin Kundang berasal dari desa Air Manis di Padang, tempat Pantai Air Manis yang kini menjadi tujuan wisata.',
            ],
            [
                'pertanyaan' => 'Dalam Hikayat Cindua Mato, Cindua Mato menjadi hulubalang di kerajaan mana...',
                'pilihan_a' => 'Kesultanan Samudera Pasai',
                'pilihan_b' => 'Kesultanan Malaka',
                'pilihan_c' => 'Pagaruyuang',
                'pilihan_d' => 'Kerajaan Sriwijaya',
                'jawaban_benar' => 'c',
                'pembahasan' => 'Cindua Mato bersahabat dengan Dang Tuangku, putra pewaris Kerajaan Pagaruyuang, dan kelak menjadi hulubalang di sana.',
            ],
            [
                'pertanyaan' => 'Apa makna warna hitam pada baju penghulu?...',
                'pilihan_a' => 'Lambang duka atas wafatnya pemimpin terdahulu',
                'pilihan_b' => 'Lambang kepemimpinan yang tahan celaan dan pujian',
                'pilihan_c' => 'Lambang kekayaan yang dimiliki seluruh kaum penghulu',
                'pilihan_d' => 'Lambang keberanian yang tidak gentar di medan perang',
                'jawaban_benar' => 'b',
                'pembahasan' => 'Ungkapan adatnya menyebut hitam tahan tempa, putih tahan cuci. Seorang pemimpin harus siap menerima umpat dan puji.',
            ],
        ];
        foreach ($data as $item) {
            Kuis::updateOrCreate(
                ['pertanyaan' => $item['pertanyaan']],
                $item
            );
        }
    }
}
