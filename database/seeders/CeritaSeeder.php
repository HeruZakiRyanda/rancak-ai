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

            [
                'judul' => 'Danau Maninjau',
                'isi' => <<<'TEXT'
                    Legenda Danau Maninjau berasal dari Kabupaten Agam, Sumatra Barat, dan berkisah tentang Gunung Tinjau yang puncaknya memiliki kawah sangat luas. Di kaki gunung itu tinggal sepuluh bersaudara yatim piatu, terdiri dari sembilan lelaki yang dikenal sebagai Bujang Sembilan (Kukuban, Kudun, Bayua, Malintang, Galapuang, Balok, Batang, Bayang, dan Kaciak) serta seorang adik perempuan bernama Siti Rasani atau Sani. Mereka menggarap sawah warisan orang tua dan dibimbing oleh mamak mereka, Datuk Limbatang.

                    Sani dan Giran, putra Datuk Limbatang, saling mencintai dan hubungan mereka pun direstui keluarga. Namun Kukuban menyimpan dendam karena merasa dipermalukan ketika Giran menangkis tendangannya hingga kakinya patah dalam gelanggang silat. Ketika Datuk Limbatang datang melamar Sani untuk Giran, Kukuban dengan tegas menolak dan berkata bahwa Giran tidak pantas menjadi suami adiknya.

                    Suatu hari Kukuban bersama warga mendapati Sani dan Giran di ladang tepi sungai. Giran sedang mengobati luka gores di paha Sani yang terkena duri, tetapi Kukuban menuduh mereka berbuat tercela dan menggiring keduanya ke sidang adat. Meski membela diri, sidang memutuskan keduanya bersalah dan dihukum dibuang ke kawah Gunung Tinjau. Sebelum melompat, Giran berdoa agar tubuh mereka dihancurkan jika memang bersalah, tetapi jika tidak bersalah gunung itu meletus dan Bujang Sembilan dikutuk menjadi ikan.

                    Doa itu terkabul. Gunung Tinjau meletus dahsyat, menghancurkan kampung, dan kawahnya kemudian berubah menjadi Danau Maninjau. Nama-nama tokoh dalam legenda ini diabadikan menjadi nama nagari di sekitar danau, seperti Tanjung Sani, Bayua, Koto Malintang, dan Sungai Batang. Kisah ini mengajarkan bahwa dendam dan fitnah dapat membawa malapetaka bagi banyak orang.
                TEXT,
                'gambar' => '/images/danaumaninjau.jpg',
            ],

            [
                'judul' => 'Sabai Nan Aluih',
                'isi' => <<<'TEXT'
                    Kaba Sabai Nan Aluih berasal dari Padang Tarok, Agam. Sabai adalah putri Rajo Babanding, raja bijak yang sangat ia cintai. Kecantikan dan kelembutan Sabai tersiar hingga ke Kampung Situjuh, tempat sahabat lama ayahnya, Rajo Nan Panjang, tinggal. Rajo Nan Panjang yang sudah berusia tua mengutus orang untuk melamar Sabai, tetapi lamaran itu ditolak dengan halus karena usia mereka terpaut jauh. Merasa harga dirinya tersinggung, ia datang sendiri untuk melamar, ditolak lagi, lalu menantang Rajo Babanding berduel.

                    Di Padang Panahunan kedua raja bertarung sengit hingga para pengawal mereka tumbang. Ketika Rajo Babanding hampir menang, pengawal Rajo Nan Panjang secara licik menembak dadanya hingga tewas. Seorang gembala yang menyaksikan peristiwa itu segera memberi kabar kepada Sabai.

                    Tanpa ragu Sabai mengambil senapan dan bergegas ke Padang Panahunan. Di tengah jalan ia berpapasan dengan Rajo Nan Panjang yang malah menertawakannya dengan angkuh. Dengan hati membara karena marah, Sabai menodongkan senapannya dan menarik pelatuk. Rajo Nan Panjang terjatuh seketika, sedangkan para pengawalnya melarikan diri ketakutan.

                    Sabai berlari menuju ayahnya, tetapi ayahnya sudah tidak bernyawa. Ia menangis sejadi-jadinya di padang itu, menyadari bahwa keadilan telah ditegakkan namun harus dibayar dengan kehilangan orang yang paling dicintainya. Kaba ini mengajarkan keberanian membela kebenaran dan menjaga kehormatan keluarga.
                TEXT,
                'gambar' => '/images/sabainanaluih.png',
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
