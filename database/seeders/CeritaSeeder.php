<?php

namespace Database\Seeders;

use App\Models\Cerita;
use Illuminate\Database\Seeder;

class CeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'judul' => 'Malin Kundang',
                'isi' => <<<'TEXT'
                    Legenda Malin Kundang berasal dari desa nelayan Air Manis di Padang, Sumatra Barat, yang kini dikenal sebagai Pantai Air Manis. Malin dibesarkan seorang diri oleh ibunya, Mande Rubayah, setelah ayahnya merantau dan tidak pernah kembali. Karena sering "dikundang-kundang" atau dibawa ke mana-mana oleh ibunya, ia dijuluki Malin Kundang. Setelah dewasa, ia ingin merantau untuk memperbaiki hidup keluarga. Ibunya awalnya menolak karena takut ia tidak akan kembali seperti ayahnya, tetapi akhirnya mengizinkannya dengan berat hati.

                    Dalam perantauannya, kapal Malin terdampar di sebuah pantai. Di sana ia bekerja keras hingga menjadi kaya raya, memiliki banyak pekerja dan kapal dagang, lalu menikahi putri seorang saudagar. Selama itu ia tidak pernah mengirim kabar, sementara ibunya terus menunggu dan berdoa di tepi pantai. Suatu hari, Malin berlayar dengan kapal megah bersama istrinya dan berlabuh di kampung halamannya. Ibu Mande mengenalinya dari bekas luka di lengannya dan memeluknya. Namun karena malu di depan istrinya, yang ia bohongi dengan mengaku berasal dari keluarga bangsawan, Malin mendorong ibunya, menghinanya, lalu pergi berlayar.

                    Dengan hati hancur, Ibu Mande berdoa agar Malin dikutuk menjadi batu jika benar pemuda itu anaknya. Tak lama kemudian badai besar datang dan menghancurkan kapal Malin. Puing-puingnya berubah menjadi batu, termasuk satu bongkahan berbentuk manusia yang sedang menunduk, yang oleh warga dipercaya sebagai tubuh Malin. Kisah ini mengajarkan agar anak selalu menghormati orang tua, tidak sombong atas keberhasilan, dan selalu jujur.
                TEXT,
                'gambar' => '/images/malin-kundang.jpg',
            ],

            [
                'judul' => 'Cindua Mato',
                'isi' => <<<'TEXT'
                    Hikayat Cindua Mato adalah salah satu hikayat Minang yang paling terkenal, berkisah tentang kecerdikan seorang hulubalang. Cindua Mato dan Dang Tuangku, putra pewaris Kerajaan Pagaruyuang, bersahabat sejak kecil. Dang Tuangku kelak menjadi pewaris takhta, sedangkan Cindua Mato menjadi hulubalang kerajaan. Suatu hari mereka mendengar kabar bahwa tunangan Dang Tuangku, Putri Bungsu, akan dinikahi Imbang Jayo. Kabar itu benar, dan Bundo Kanduang, pemimpin Pagaruyuang, menerima undangan pesta pernikahan mereka.

                    Cindua Mato diutus mengantarkan seserahan dan hadiah pernikahan. Meski berat hati, ia menaatinya. Di pesta itu ia menggunakan ilmunya untuk memunculkan badai dan hujan lebat, lalu memanfaatkan kekacauan untuk menculik Putri Bungsu dan membawanya ke Pagaruyuang. Imbang Jayo pun mengepung Pagaruyuang dengan pasukannya, dan perang pecah. Imbang Jayo tewas, dan untuk menghindari korban lebih banyak, kedua pihak sepakat menggantinya dengan duel antarpendekar. Cindua Mato maju melawan Tiang Bungkuak.

                    Cindua Mato kalah dan dijadikan budak, Pagaruyuang dibakar, dan Dang Tuangku serta Bundo Kanduang melarikan diri. Namun, kekalahan itu ternyata bagian dari siasatnya. Sebagai budak, ia menyelidiki kelemahan Tiang Bungkuak dan mengetahui bahwa hanya keris milik Tiang Bungkuak sendiri yang dapat melukainya. Cindua Mato mencuri keris itu saat tuannya tidur, lalu membunuhnya dalam duel. Dengan begitu, ia bebas dari status budak dan kembali ke Pagaruyuang.

                    Pesan utama hikayat ini adalah kecerdikan: mengalah sejenak demi kemenangan yang lebih besar. Hal ini sejalan dengan pepatah Minang "Ilak salangkah, untuak maju saribu langkah", yang berarti mundur selangkah untuk maju seribu langkah.
                TEXT,
                'gambar' => '/images/rangkiang.jpg',
            ],

            [
                'judul' => 'Anggun Nan Tongga',
                'isi' => <<<'TEXT'
                    Kaba Anggun Nan Tongga adalah cerita populer Minangkabau tentang petualangan dan kisah cinta Anggun Nan Tongga (Magek Jabang) dan Gondan Gondoriah. Di daerah Melayu, cerita ini dikenal sebagai Hikayat Anggun Cik Tunggal. Nan Tongga berasal dari Pariaman. Ibunya meninggal tak lama setelah melahirkannya, ayahnya pergi bertapa ke Gunung Ledang, dan ia diasuh bibinya, Suto Suri. Sejak kecil ia sudah dijodohkan dengan Gondan Gondoriah, putri mamaknya. Ia tumbuh menjadi pemuda tampan, cerdas, mahir berkuda dan silat, serta pandai mengaji.

                    alam sebuah pertandingan yang digelar Nangkodoh Baha, Nan Tongga mengalahkannya di semua permainan. Karena malu dan marah, Nangkodoh Baha mengejeknya karena tiga mamaknya (Mangkudun Sati, Nangkodoh Rajo, dan Katik Intan) ditawan bajak laut di Pulau Binuang Sati. Nan Tongga bertekad merantau mencari mereka. Gondoriah meminta ia membawa pulang 120 benda dan hewan langka, antara lain burung nuri yang bisa bicara dan kain cindai yang tak basah oleh air. Dengan kapal Dandang Panjang, ditemani Bujang Salamat dan nakhoda Malin Cik Ameh, ia tiba di Binuang Sati. Panglima Bajau, penguasa pulau itu, tewas di tangan Bujang Salamat, dan pulau itu pun takluk. Nan Tongga menemukan Nangkodoh Rajo dikurung dalam kandang babi, lalu membebaskannya.

                    Malin Cik Ameh kemudian dikirim pulang, tetapi ia berkhianat. Ia terpesona pada Gondoriah, lalu berbohong bahwa Nan Tongga ditawan, dan menjadikan dirinya raja di sana. Lamarannya ditolak Gondoriah. Sementara itu, di Kota Tanau, Nan Tongga bertemu pamannya yang menjadi raja. Putri pamannya, Andami Sutan, hanya mau menyerahkan burung nuri ajaib jika Nan Tongga menikahinya, dan Nan Tongga pun menurut. Burung itu lalu terbang ke Pariaman dan mengabarkan pernikahan tersebut kepada Gondoriah, yang sangat sedih. Nan Tongga akhirnya meninggalkan istrinya yang sedang hamil karena rindu pada kampung halaman. Gondoriah sempat lari ke Gunung Ledang, tetapi luluh setelah dibujuk Nan Tongga.

                    Saat hendak menikah, mereka meminta restu Tuanku Haji Mudo, yang menyatakan bahwa keduanya saudara sepersusuan karena Nan Tongga pernah menyusu pada ibu Gondoriah. Menurut hukum Islam, mereka tidak boleh menikah di dunia dan hanya bisa berjodoh di akhirat. Ketika keluarga mengirim orang untuk mencari mereka, hanya Bujang Salamat yang ditemukan. Ia mengatakan bahwa Nan Tongga, Gondoriah, dan Tuanku Haji Mudo sudah naik ke langit.
                TEXT,
                'gambar' => '/images/anggun-nan-tongga.jpg',
            ],

        ];
        foreach ($data as $item) {
            Cerita::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
