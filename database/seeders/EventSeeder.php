<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Pertunjukan Randai',
                'deskripsi' => 'Menyaksikan seni pertunjukan tradisional yang memadukan cerita, gerak, dan musik.',
                'kategori' => 'Seni & Pertunjukan',
                'kategori_slug' => 'seni',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/randai.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Festival Tradisi Adat',
                'deskripsi' => 'Mengenal prosesi adat dan nilai-nilai yang diwariskan oleh masyarakat Minangkabau.',
                'kategori' => 'Tradisi Adat',
                'kategori_slug' => 'adat',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/adatfestival.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Festival Kuliner Minang',
                'deskripsi' => 'Mengenal aneka makanan tradisional dan kekayaan cita rasa Ranah Minang.',
                'kategori' => 'Festival',
                'kategori_slug' => 'festival',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/festivalkuliner.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Pameran Warisan Budaya',
                'deskripsi' => 'Mengenal benda budaya, pakaian adat, kerajinan, dan peninggalan leluhur.',
                'kategori' => 'Tradisi Adat',
                'kategori_slug' => 'adat',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/museum.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Tabuik Pariaman',
                'deskripsi' => 'Prosesi adat di Pariaman untuk memperingati peristiwa Tabuik, ditandai arak-arakan tandu berbentuk makhluk berkepala manusia dan bersayap yang diiringi musik tasa dan tambua. Puncaknya, Tabuik dilarungkan ke laut di Pantai Gondoriah.',
                'kategori' => 'Tradisi Adat',
                'kategori_slug' => 'adat',
                'lokasi' => 'Pariaman',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/tabuik.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Pacu Jawi',
                'deskripsi' => 'Balapan sapi khas Tanah Datar yang digelar di sawah berlumpur. Joki berdiri di atas papan bajak sambil memegang ekor sepasang sapi untuk menjaga arah dan keseimbangan, sekaligus merayakan hasil panen.',
                'kategori' => 'Festival',
                'kategori_slug' => 'festival',
                'lokasi' => 'Tanah Datar',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/pacujawi.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Pacu Itiak',
                'deskripsi' => 'Tradisi balap itiak di Payakumbuh dan Limapuluh Kota, di mana itiak berlari di lintasan sawah diiringi sorak penonton. Kegiatan ini menjadi ajang kebersamaan masyarakat nagari.',
                'kategori' => 'Festival',
                'kategori_slug' => 'festival',
                'lokasi' => 'Payakumbuh',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/pacuitiak.png',
                'unggulan' => false,
            ],
            [
                'judul' => 'Mandi Balimau',
                'deskripsi' => 'Tradisi membersihkan diri dengan air dan jeruk nipis menjelang Ramadan, biasa dilakukan di sungai atau pemandian. Kegiatan ini menjadi bentuk syukur dan penyucian diri masyarakat Minangkabau.',
                'kategori' => 'Tradisi Adat',
                'kategori_slug' => 'adat',
                'lokasi' => 'Pesisir Selatan',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/balimau.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Pergelaran Silek Minang',
                'deskripsi' => 'Pertunjukan seni bela diri tradisional Minangkabau yang menampilkan gerak langkah, kudo-kudo, dan sabetan karih. Silek tidak hanya seni bela diri, tetapi juga sarana pendidikan karakter dan adat.',
                'kategori' => 'Seni & Pertunjukan',
                'kategori_slug' => 'seni',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/karih.jpg',
                'unggulan' => false,
            ],
            [
                'judul' => 'Batagak Pangulu',
                'deskripsi' => 'Upacara adat pengangkatan penghulu di Minangkabau yang dihadiri ninik mamak dan masyarakat nagari. Prosesi ini menegaskan peran penghulu sebagai pemimpin adat yang menjaga kebersamaan dan musyawarah.',
                'kategori' => 'Tradisi Adat',
                'kategori_slug' => 'adat',
                'lokasi' => 'Sumatera Barat',
                'jadwal' => 'Jadwal menyusul',
                'gambar' => '/images/penghulu.jpg',
                'unggulan' => false,
            ],
        ];

        foreach ($data as $item) {
            Event::updateOrCreate(
                ['judul' => $item['judul'], 'unggulan' => $item['unggulan']],
                $item
            );
        }
    }
}
