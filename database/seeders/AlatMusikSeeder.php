<?php

namespace Database\Seeders;

use App\Models\AlatMusik;
use Illuminate\Database\Seeder;

class AlatMusikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Talempong',
                'slug' => 'talempong',
                'kategori' => 'Alat Musik Pukul',
                'kategori_slug' => 'pukul',
                'asal' => 'Sumatera Barat',
                'bahan' => 'Kuningan atau bambu',
                'deskripsi' => 'Alat musik pukul bernada dari kuningan yang menjadi ikon musik tradisional Minangkabau. Bunyinya nyaring dan meriah, biasa dimainkan dalam kelompok untuk mengiringi tari piring, randai, dan upacara adat.',
                'cara_memainkan' => 'Talempong dipukul dengan pemukul kayu berujung bundar. Nada-nadanya tersusun seperti gamelan dan dimainkan secara berkelompok dengan pola ritme yang saling melengkapi. Dalam bentuk talempong pacik, alat ini dibawa sambil berjalan saat mengiringi arak-arakan.',
                'gambar' => '/images/alat-musik/talempong.jpg',
            ],
            [
                'nama' => 'Saluang',
                'slug' => 'saluang',
                'kategori' => 'Alat Musik Tiup',
                'kategori_slug' => 'tiup',
                'asal' => 'Batusangkar, Tanah Datar',
                'bahan' => 'Bambu talang',
                'deskripsi' => 'Suling bambu khas Minangkabau dengan empat lubang nada. Suaranya lembut dan panjang, sering dimainkan sebagai pengiring dendang dalam pertunjukan seni maupun acara adat.',
                'cara_memainkan' => 'Saluang ditiup dari ujung bambu dengan teknik pernapasan berkesinambungan atau manyisiahan, sehingga bunyi dapat mengalir tanpa terputus. Pemain mengatur napas dan jari untuk membentuk melodi yang mengiringi dendang.',
                'gambar' => '/images/alat-musik/saluang.webp',
            ],
            [
                'nama' => 'Bansi',
                'slug' => 'bansi',
                'kategori' => 'Alat Musik Tiup',
                'kategori_slug' => 'tiup',
                'asal' => 'Sumatera Barat',
                'bahan' => 'Bambu kecil',
                'deskripsi' => 'Suling kecil dari bambu dengan nada yang lincah dan merdu. Bansi akrab dalam kehidupan masyarakat Minangkabau, sering dimainkan untuk menghibur diri, mengiringi nyanyian, atau tampil dalam pertunjukan musik.',
                'cara_memainkan' => 'Bansi ditiup dari ujungnya sambil jari menutup dan membuka lubang nada. Dengan nada yang lebih tinggi dan lincah dibanding saluang, bansi cocok untuk membawakan melodi yang riang.',
                'gambar' => '/images/alat-musik/bansi.jpg',
            ],
            [
                'nama' => 'Rabab',
                'slug' => 'rabab',
                'kategori' => 'Alat Musik Gesek',
                'kategori_slug' => 'gesek',
                'asal' => 'Pesisir Selatan, Sumatera Barat',
                'bahan' => 'Kayu, tempurung kelapa, kulit hewan, dan senar',
                'deskripsi' => 'Alat musik gesek khas Minangkabau yang biasa mengiringi Randai dan dendang. Suaranya lembut dan ekspresif, kerap digunakan untuk mengiringi cerita, pantun, atau nyanyian dalam pertunjukan rakyat.',
                'cara_memainkan' => 'Rabab dimainkan dengan cara digesek menggunakan busur sambil jari tangan menekan senar untuk mengatur nada. Permainannya biasanya berpadu dengan dendang yang menyampaikan cerita atau nasihat.',
                'gambar' => '/images/alat-musik/rabab.jpg',
            ],
            [
                'nama' => 'Sarunai',
                'slug' => 'sarunai',
                'kategori' => 'Alat Musik Tiup',
                'kategori_slug' => 'tiup',
                'asal' => 'Sumatera Barat',
                'bahan' => 'Kayu atau bambu dan daun kelapa',
                'deskripsi' => 'Alat musik tiup dengan suara nyaring dan lantang. Sarunai sering tampil dalam iringan upacara adat, arak-arakan, dan pertunjukan seni Minangkabau untuk menghidupkan suasana.',
                'cara_memainkan' => 'Sarunai ditiup melalui klep atau lidah getar yang terbuat dari daun kelapa, sementara jari menutup dan membuka lubang nada. Bunyinya yang melengking membuatnya mudah terdengar dalam keramaian.',
                'gambar' => '/images/alat-musik/sarunai.jpeg',
            ],
            [
                'nama' => 'Gandang Tambua',
                'slug' => 'gandang-tambua',
                'kategori' => 'Alat Musik Pukul',
                'kategori_slug' => 'pukul',
                'asal' => 'Pariaman, Sumatera Barat',
                'bahan' => 'Kayu dan kulit hewan',
                'deskripsi' => 'Gendang besar khas Pariaman yang menjadi penggerak utama dalam prosesi Tabuik. Bunyinya lantang dan rancak, dimainkan secara beramai-ramai untuk membangkitkan semangat kebersamaan.',
                'cara_memainkan' => 'Gandang Tambua dipukul dengan sepasang pemukul kayu pada bagian kulitnya. Dalam prosesi Tabuik, gendang ini dimainkan dalam kelompok besar bersama tasa dengan tempo yang dinamis dan saling bersahutan.',
                'gambar' => '/images/alat-musik/gandang-tambua.webp',
            ],
            [
                'nama' => 'Tasa',
                'slug' => 'tasa',
                'kategori' => 'Alat Musik Pukul',
                'kategori_slug' => 'pukul',
                'asal' => 'Pariaman, Sumatera Barat',
                'bahan' => 'Logam kuningan atau tembaga',
                'deskripsi' => 'Alat musik pukul dari logam berbentuk seperti gong kecil dengan bunyi nyaring. Dalam prosesi Tabuik Pariaman, tasa dimainkan bersama Gandang Tambua untuk mengiringi arak-arakan.',
                'cara_memainkan' => 'Tasa dipukul menggunakan pemukul khusus pada bagian tengah atau tepinya. Pemain biasanya memegang atau menggantung tasa, lalu memukulnya secara berirama mengikuti tempo Gandang Tambua.',
                'gambar' => '/images/alat-musik/tasa.jpg',
            ],
            [
                'nama' => 'Pupuik Batang Padi',
                'slug' => 'pupuik-batang-padi',
                'kategori' => 'Alat Musik Tiup',
                'kategori_slug' => 'tiup',
                'asal' => 'Sumatera Barat',
                'bahan' => 'Batang padi',
                'deskripsi' => 'Alat musik tiup sederhana yang dibuat dari batang padi. Suaranya unik dan akrab dimainkan anak-anak maupun petani di sawah, terutama saat musim panen tiba.',
                'cara_memainkan' => 'Pupuik Batang Padi dibuat dengan membuat celah tipis pada batang padi, lalu ditiup sambil jari mengatur getaran batang untuk menghasilkan nada. Permainannya sering menjadi hiburan di sawah dan nagari.',
                'gambar' => '/images/alat-musik/pupuik-batang-padi.jpg',
            ],
        ];

        foreach ($data as $item) {
            AlatMusik::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
