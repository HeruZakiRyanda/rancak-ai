<?php

namespace Database\Seeders;

use App\Models\Ensiklopedia;
use Illuminate\Database\Seeder;

class EnsiklopediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'nama' => 'Rumah Gadang',
                'deskripsi' => <<<'TEXT'
                Rumah Gadang adalah nama untuk rumah adat Minangkabau yang merupakan rumah tradisional dan banyak dijumpai di Sumatera Barat, Indonesia. Rumah ini juga disebut dengan nama lain Rumah Bagonjong atau ada juga yang menyebut dengan nama Rumah Baanjuang oleh masyarakat setempat.
                
                Rumah Gadang sebagai tempat tinggal bersama, mempunyai ketentuan-ketentuan tersendiri. Jumlah kamar bergantung kepada jumlah perempuan yang tinggal di dalamnya. Setiap perempuan dalam kaum tersebut yang telah bersuami memperoleh sebuah kamar. Sementara perempuan tua dan anak-anak memperoleh tempat di kamar dekat dapur. Gadis remaja memperoleh kamar bersama di ujung yang lain.

                Rumah adat ini memiliki keunikan bentuk arsitektur dengan bentuk puncak atapnya runcing yang menyerupai tanduk kerbau dan dahulunya dibuat dari bahan ijuk yang dapat tahan sampai puluhan tahun, namun belakangan atap rumah ini banyak berganti dengan atap seng. Rumah Gadang ini dibuat berbentuk empat persegi panjang dan dibagi atas dua bagian, muka dan belakang. Bagian depan dari Rumah Gadang biasanya penuh dengan ukiran ornamen dan umumnya bermotif akar, bunga, daun serta bidang persegi empat dan genjang.[1] Sedangkan bagian luar belakang dilapisi dengan belahan bambu. Rumah tradisional ini dibina dari tiang-tiang panjang, bangunan rumah dibuat besar ke atas, tetapi tidak mudah runtuh oleh guncangan, dan setiap elemen dari Rumah Gadang mempunyai makna tersendiri yang dilatari oleh tambo yang ada dalam adat dan budaya masyarakat setempat.
                TEXT,
                'gambar' => '/images/rumah-gadang.jpg',
                'kategori' => 'Rumah Adat',
            ],

            [
                'nama' => 'Rangkiang',
                'deskripsi' => <<<'TEXT'
                Rangkiang adalah lumbung padi yang digunakan oleh masyarakat Minangkabau untuk menyimpan padi hasil panen. Bangunan ini pada umumnya dapat ditemui di halaman rumah gadang. Bentuknya mengikuti bentuk rumah gadang dengan atap bergonjong dan lantai yang ditinggikan dari atas tanah.
                
                Rangkiang didirikan di halaman rumah gadang, rumah adat tradisional Minangkabau. Seperti rumah gadang, bangunan ini memiliki atap berbentuk gonjong yang terbuat dari ijuk. Dindingnya terbuat dari anyaman bambu tanpa jendela dan pintu. Pada salah satu dinding singkok atau loteng, terdapat bukaan kecil berbentuk persegi tempat memasukkan padi hasil panen. Untuk menaikinya, digunakan tangga yang terbuat dari bambu. Tangga ini dapat dipindahkan bila tidak digunakan dan disimpan di bawah kolong rangkiang.

                Ukuran rangkiang berbeda-beda menurut jenisnya. Rangkiang Si Bayau-bayau merupakan yang terbesar dari semua rangkiang. Rangkiang ini ditopang oleh enam tiang atau lebih, seperti pada rangkiang Istana Pagaruyung yang memiliki dua belas tiang. Rangkiang Si Tangguang Lapa dan Rangkiang Si Tinjau Lauik berbentuk identik dan sama-sama ditopang oleh empat tiang. Adapun Rangkiang Kaciak memiliki ukuran lebih kecil dan rendah.
                TEXT,
                'gambar' => '/images/rangkiang.jpg',
                'kategori' => 'Rumah Adat',
            ],

            [
                'nama' => 'Karih',
                'deskripsi' => <<<'TEXT'
                Karih adalah senjata tradisional Minangkabau yang menyerupai keris dan memiliki nilai budaya tinggi. Senjata ini tidak hanya berfungsi sebagai perlindungan tetapi juga simbol kehormatan bagi pemiliknya. Dalam adat Minangkabau, Karih sering digunakan dalam upacara adat, seperti pengangkatan penghulu atau prosesi pernikahan. Ukiran pada gagang dan sarungnya mencerminkan status sosial serta filosofi budaya Minangkabau. Karih merupakan warisan budaya yang tetap dijaga hingga kini. Sebagai bagian dari sejarah dan identitas Minangkabau, Karih masih diproduksi oleh para pandai besi tradisional. Proses pembuatannya memerlukan keahlian khusus karena melibatkan teknik tempa yang diwariskan turun-temurun. Kini, Karih tidak hanya dimiliki oleh kaum adat, tetapi juga dikoleksi oleh pecinta benda pusaka. Upaya pelestariannya terus dilakukan agar generasi mendatang tetap mengenal dan menghargai warisan leluhur ini.
                
                Karih mempunyai beberapa ciri khas, yaitu memiliki jumlah luk atau lekukan yang sedikit (bahkan nyari lusur), sudut luk yang lebar, dan hulunya yang berukir melengkung ke bawah. Dimasa mapau, senjata tradisional khas Provinsi Sumatera Barat ini dipakai para bangsawan dan para penghulu kerajaan, tetapi saat ini Karih hanya dipakai sebagai perlengkapan pakaian adat para pengantin pria Minang. Bentuk Karih sarungnya dihiasi oleh ukiran-ukiran indah dengan motif yang berbeda. Begitu juga dengan tangkai atau ulunnya. Sementara warnanya dominan bewarna coklat gelap atau terang, menyerupai warna kulit kayu bagian dalam. Karih itu akan diselipkan di pinggang bagian kanan depan, beserta dengan sarungnya. Keberadaan senjata tradisional Sumatera Barat yang satu ini menjadi ciri khas orang Minang, di manapun mereka berada.

                Karih adalah salah satu senjata tradisional Minangkabau yang mirip dengan keris. Ia merupakan senjata tikam berjenis belati, yang kedua sisinya sama-sama tajam. Bentuknya pun sangat khas dan mudah dibedakan dengan jenis senjata lainnya. Karih ini juga tidak simetris, karena di bagian pangkalnya melebar dan mengecil hingga ke ujung. Bilahnya lebih dominan melekuk-lekuk membentuk seni khas Minangkabau. Pada awal kemunculannya, Karih dipergunakan sebagai senjata peperangan, serta melindungi diri dari serangan musuh ketika keluar rumah. Dahulu, alat ini terbilang serbaguna bagi kehidupan orang Minang, termasuk untuk membantu memasak di dapur.
                TEXT,
                'gambar' => '/images/karih.jpg',
                'kategori' => 'Senjata',
            ],
            [
                'nama' => 'Kerambit',
                'deskripsi' => <<<'TEXT'
                Kerambit (dalam bahasa Minangkabau dikenal sebagai kurambik) adalah senjata tajam tradisional khas Minangkabau, Sumatera Barat, yang memiliki bilah melengkung menyerupai cakar harimau. Senjata ini termasuk jenis pisau belati berukuran kecil sehingga mudah dibawa dan lincah digunakan dalam pertarungan jarak dekat.

                Ciri khas kerambit terletak pada gagangnya yang melengkung dengan cincin kecil di ujungnya. Cincin tersebut berfungsi sebagai tempat memasukkan jari telunjuk sehingga senjata dapat dicengkeram kuat, diputar, dan diayunkan dengan cepat tanpa mudah lepas. Gagang kerambit umumnya diukir dengan motif khas Minangkabau, sementara bilahnya dibuat melengkung tajam seperti kuku atau cakar.

                Dalam budaya Minangkabau, kerambit tidak hanya digunakan sebagai senjata pertahanan diri, tetapi juga menjadi bagian dari seni bela diri silek. Kemahirannya menuntut latihan gerak, kepekaan, dan pengendalian diri agar senjata ini digunakan untuk menjaga kehormatan serta melindungi diri.
                TEXT,
                'gambar' => '/images/Kerambit.jpg',
                'kategori' => 'Senjata',
            ],
            [
                'nama' => 'Baju Kuruang Basiba',
                'deskripsi' => <<<'TEXT'
                    Baju Kurung Basiba merupakan salah satu warisan busana tradisional Minangkabau yang hingga kini masih dijaga dan dilestarikan. Tidak sekadar pakaian adat, Baju Kurung Basiba mengandung nilai-nilai filosofis, adat, dan ajaran agama Islam yang menjadi pedoman hidup masyarakat Minangkabau.

                    Sebagai masyarakat yang mayoritas memeluk agama Islam, orang Minangkabau menjadikan ajaran Islam sebagai landasan utama dalam kehidupan sosial dan budaya. Hal ini tercermin dalam falsafah hidup Adat Basandi Syara’, Syara’ Basandi Kitabullah, yang bermakna bahwa adat bersendikan syariat dan syariat bersumber dari Al-Qur’an. Dalam konteks tersebut, busana dipandang bukan hanya sebagai penutup tubuh, tetapi juga simbol moral, identitas, serta cerminan akhlak pemakainya.

                    Baju Kurung Basiba hadir sebagai bentuk nyata perpaduan antara adat dan tuntunan agama. Pakaian ini dirancang dengan potongan longgar, menutup aurat, serta tidak menampakkan lekuk tubuh. Desain tersebut sejalan dengan prinsip berpakaian dalam Islam yang menekankan kesopanan dan kesederhanaan, khususnya bagi perempuan.
                TEXT,
                'gambar' => '/images/baju-kurung.jpg',
                'kategori' => 'Pakaian Adat',
            ],
            [
                'nama' => 'Pakaian Penghulu',
                'deskripsi' => <<<'TEXT'
                    Destar, baju, dan sarawa. Destar (deta) adalah tutup kepala yang bentuknya berbeda menurut daerah dan kedudukan pemakainya, misalnya deta gadang atau saluak batimbo untuk penghulu. Kerutan destar melambangkan banyaknya undang-undang dan akal budi yang harus dikuasai penghulu. Kerutan itu juga mengingatkan bahwa ia harus berpikir dulu sebelum bicara atau bertindak. Baju penghulu berwarna hitam, lambang kepemimpinan yang harus tahan menerima celaan dan pujian. Lengannya besar, dengan benang makau yang menandakan orang besar punya pengiring. Lehernya lebar sebagai tanda alam yang lapang, dan wibawanya tidak goyah seperti gunung yang tak runtuh oleh kabut. Sarawa (celana) berukuran besar, menandakan kesanggupan memenuhi segala panggilan dan kewajiban dalam masyarakat dengan tetap berpatutan.

                    Sasampiang, cawek, dan sandang. Sasampiang adalah kain yang biasanya berwarna merah, lambang keberanian, dengan benang makau kecil yang menggambarkan ilmu dan keberanian di atas kebenaran. Panjangnya sampai lutut, menandakan penghulu berhati lapang terhadap perbuatan baik anak kemenakannya, tetapi "miskin" di hadapan kebenaran. Cawek (ikat pinggang) melambangkan kecakapan penghulu mengikat anak kemenakan dengan cara halus dan tenang, serta menjaga pusaka kaum. Sandang adalah kain segi empat yang disampirkan di bahu. Ia melambangkan kesiapan penghulu menerima kembali anak kemenakan yang sudah insaf dan tunduk pada adat, serta mencukupi apa yang kurang, baik moril maupun materil.

                    Keris dan tungkek. Keris hanya boleh dipakai penghulu dan diselipkan condong ke kiri. Letak ini bermakna penghulu harus berpikir dulu dan tidak cepat marah atau main kekerasan. Gagangnya (gambo) melambangkan penghulu sebagai tempat bertumpu dan mengadu bagi anak kemenakan. Mata kerisnya yang berkelok menandakan penghulu harus punya siasat. Ketajamannya tidak melukai, artinya penghulu tidak fanatik dan percaya pada ilmunya sendiri, dan wibawanya datang dari perbuatannya sendiri. Tongkat melambangkan penopang adat dan pusaka. Ia dibawa bukan karena penghulu sudah tua, tetapi karena ia dituakan oleh kaum, suku, dan nagarinya, sehingga "didahulukan selangkah dan ditinggikan seranting".
                TEXT,
                'gambar' => '/images/penghulu.jpg',
                'kategori' => 'Pakaian Adat',
            ],
            [
                'nama' => 'Rendang',
                'deskripsi' => <<<'TEXT'
                   Rendang (Minangkabau: randang; Jawi: رندڠ) adalah hidangan lauk pauk yang berasal dari Minangkabau, Indonesia dengan bahan dasar daging (ayam, bebek, telur, rusa, sapi, kerbau, dan lainnya) yang melalui proses memasak dengan suhu rendah dalam waktu lama dengan menggunakan aneka rempah-rempah dan santan. Hidangan ini terlahir akibat perilaku sedari lampau suku Minangkabau yang gemar merantau ke sana kemari sehingga butuh banyak perbekalan, terutama hidangan yang awet, tahan lama, dan bercita rasa sesuai lidah asli orang Minang. Awal mula olahan rendang menggunakan daging rusa. Namun, karena rusa mulai sulit didapat, bahan dasarnya beralih menjadi daging sapi atau kerbau.
                TEXT,
                'gambar' => '/images/rendang.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Sala lauak',
                'deskripsi' => <<<'TEXT'
                  Sala lauak adalah makanan gorengan khas Pariaman, Sumatera Barat yang berbahan dasar tepung beras berwarna kuning kecoklatan karena mempunyai campuran bahan yang berasal dari kunyit. Makanan ini berbentuk bola, mirip comro di Jawa Barat. Nama lain sala lauak adalah sala bulek (gorengan bulat).[1] Sala lauak biasanya dijadikan kudapan tanpa makanan pendamping apa pun atau juga dapat dijadikan sebagai pendamping makanan khas Minangkabau lainnya seperti lontong sayur, soto atau sate khas Pariaman.
                TEXT,
                'gambar' => '/images/sala.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Sate Padang',
                'deskripsi' => <<<'TEXT'
                 Sate padang adalah sebutan untuk tiga jenis varian sate di Sumatera Barat, yaitu Sate Padang, Sate Padang Panjang, dan Sate Pariaman.[butuh rujukan] Namun karena adanya ekslusivitas istilah makanan, istilah sate padang tidak digunakan di Sumatera Barat yang hanya merujuk pada sate daging, lidah, dan jeroan; sedangkan istilah ini hanya digunakan di luar Sumatera Barat.
                TEXT,
                'gambar' => '/images/satepadang.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Pinyaram',
                'deskripsi' => <<<'TEXT'
                Panyaram, atau Paniaram adalah salah satu kue atau jajanan tradisional khas suku Minangkabau yang berasal dari dataran Minangkabau, Sumatera Barat, Indonesia. Kue ini berbahan dasar tepung beras dan gula jawa atau gula aren yang digoreng. Kue pinyaram memiliki bentuk yang cenderung tebal menggembung di bagian tengah, dan tipis di bagian pinggirannya. Dalam leluri suku Minangkabau, jajanan ini termasuk salah satu makanan adat yang kerap dihidangkan dalam upacara-upacara adat budaya Minang, maupun dalam hari-hari raya dan perayaan khusus seperti Lebaran, peringatan Maulid Nabi, dan pesta pernikahan
                TEXT,
                'gambar' => '/images/pinyaram.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Lamang',
                'deskripsi' => <<<'TEXT'
                 Lamang adalah kudapan tradisional khas Minangkabau (Sumatra Barat) berbahan dasar beras ketan, santan, dan garam yang dimasak dengan cara dibakar di dalam ruas bambu muda berlapis daun pisang. Di Padang dan sekitarnya, hidangan ini paling sering dinikmati sebagai lamang tapai (dipadukan dengan tapai ketan hitam yang manis-asam)—untuk ulasan lengkap dan variasi rasanya,
                TEXT,
                'gambar' => '/images/lamang.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Balado Bilih',
                'deskripsi' => <<<'TEXT'
                 Balado bilih adalah lauk khas Ranah Minang (terutama identik dengan kawasan Danau Singkarak) yang memadukan ikan bilih goreng renyah dengan sambal balado pedas-gurih
                TEXT,
                'gambar' => '/images/ikanbilis.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Kue Singgang',
                'deskripsi' => <<<'TEXT'
                Kue singgang (sering juga disebut bika atau bika bakar) adalah jajanan tradisional khas Minangkabau yang bercita rasa gurih-manis dengan aroma kelapa dan daun alas yang khas—lihat detail bahan dan cara tradisionalnya 
                TEXT,
                'gambar' => '/images/kuesinggang.jpeg',
                'kategori' => 'Makanan',
            ],
            [
                'nama' => 'Kain Songket',
                'deskripsi' => <<<'TEXT'
                Songket atau sungkit adalah jenis tenun tradisional Indonesia yang berasal dari Sumatra.Songket digolongkan dalam keluarga tenunan brokat. Songket ditenun dengan tangan menggunakan benang emas dan perak. Benang logam metalik yang tertenun berlatar kain menimbulkan efek kemilau cemerlang. Bahan kain yang umum digunakan dalam pembuatan Songket yakni meliputi sutra, katun, dan katun sutra.

                Secara etimologi, istilah "songket" berasal dari lakuran kata dalam bahasa Melayu Palembang yakni "songsong" + "teket" yang artinya "songsong" dan "sulam" secara berturutan, hal ini berkaitan atau merujuk pada metode pembuatan tenunan Songket itu sendiri; yakni dengan mengaitkan dan mengambil sejumput kain tenun, dan kemudian menyelipkan benang emas.

                Proses penenunan songket secara sejarah dikaitkan dengan kawasan permukiman dan budaya Palembang maupun Minangkabau yang berasal dari pulau Sumatra.[20] Menurut Hikayat Palembang, asal mula kain songket bermula dari kemaharajaan Sriwijaya. Bahan utama pembuatan songket seperti sutra biasanya diproduksi oleh petani ulat sutra lokal, tetapi untuk menghasilkan kualitas songket yang lebih bagus masyarakat lokal juga mengekspor bahan sutra dari Tiongkok, sedangkan untuk benang emas biasanya diproduksi oleh para masyarakat lokal dengan mengolah emas yang dihasilkan dari beberapa daerah di pulau
                TEXT,
                'gambar' => '/images/songket.png',
                'kategori' => 'Kain Tradisional',
            ],
            [
                'nama' => 'Sulaman Koto Gadang',
                'deskripsi' => <<<'TEXT'
                Sulaman Koto Gadang adalah seni menyulam khas nagari Koto Gadang, Kabupaten Agam, Sumatera Barat. Sulaman ini dikenal dengan motif flora dan fauna yang penuh warna serta dikerjakan dengan tangan menggunakan benang sutra, benang emas, dan benang perak yang berkilau.

                Motif sulaman Koto Gadang umumnya terinspirasi dari alam Minangkabau, seperti bunga, daun, burung, dan kupu-kupu. Karya sulaman ini banyak digunakan untuk memperindah selendang, kain, kebaya, serta perlengkapan pakaian adat dan cendera mata. Keahlian menyulam di Koto Gadang diwariskan secara turun-temurun dan menjadi salah satu warisan budaya kebanggaan masyarakat Minangkabau.
                TEXT,
                'gambar' => '/images/sulamankotogadang.jpg',
                'kategori' => 'Kain Tradisional',
            ],
            [
                'nama' => 'Batik Tanah Liek',
                'deskripsi' => <<<'TEXT'
                Batik Tanah Liek (tanah liat) adalah batik tradisional khas Minangkabau, Sumatera Barat, yang memanfaatkan lumpur atau tanah liat sebagai bahan pewarna alami. Warna khas yang dihasilkan adalah hitam, kuning, dan merah kecokelatan yang tahan lama.

                Motif Batik Tanah Liek banyak mengangkat ragam hias Minangkabau seperti kaluak paku, pucuk rebung, itiak pulang patang, dan motif flora-fauna. Proses pembuatannya masih dilakukan secara tradisional dengan canting dan pewarnaan alami, sehingga setiap lembar kain memiliki ciri khas tersendiri. Batik Tanah Liek kini terus dilestarikan sebagai salah satu kekayaan wastra Minangkabau.
                TEXT,
                'gambar' => '/images/batiktanahliek.jpg',
                'kategori' => 'Kain Tradisional',
            ],
            [
                'nama' => 'Tenun Silungkang',
                'deskripsi' => <<<'TEXT'
                Tenun Silungkang adalah kain tenun songket khas Silungkang, Sawahlunto, Sumatera Barat. Kain ini ditenun dengan tangan menggunakan benang sutra atau katun yang dipadukan dengan benang emas dan perak, sehingga menghasilkan corak yang mewah dan berkilau.

                Motif Tenun Silungkang umumnya berupa pucuk rebung, kaluak paku, bungo, dan ragam hias geometris khas Minangkabau. Tenun Silungkang sering digunakan sebagai kain penghias acara adat, pakaian tradisional, dan selendang. Keahlian menenun ini telah diwariskan turun-temurun dan menjadi identitas budaya masyarakat Silungkang.
                TEXT,
                'gambar' => '/images/silungkang.jpeg',
                'kategori' => 'Kain Tradisional',
            ],
            [
                'nama' => 'Songket Pandai Sikek',
                'deskripsi' => <<<'TEXT'
                Songket Pandai Sikek adalah songket tradisional khas nagari Pandai Sikek, Kabupaten Tanah Datar, Sumatera Barat. Songket ini terkenal dengan keindahan motif dan kerapian tenunannya karena dikerjakan dengan tangan menggunakan benang emas dan benang sutra berkualitas tinggi.

                Motif Songket Pandai Sikek banyak diambil dari alam dan adat Minangkabau, seperti pucuk rebung, kaluak paku, dan motif geometris yang tersusun rapi. Dalam adat Minangkabau, songket Pandai Sikek menjadi simbol kehormatan dan keanggunan, serta biasa dikenakan pada upacara adat seperti pernikahan dan pengangkatan penghulu. Hingga kini songket ini tetap dijaga sebagai warisan budaya Minangkabau.
                TEXT,
                'gambar' => '/images/pandaisikek.jpg',
                'kategori' => 'Kain Tradisional',
            ],
            [
                'nama' => 'Itiak Pulang Patang',
                'deskripsi' => <<<'TEXT'
                Itik pulang petang (bahasa Minang: itiak pulang patang) adalah motif atau ragam hias yang identik dengan Minangkabau. Bentuknya berupa itik yang disamarkan (stilsasi) dan berpola pengulangan berderet. Motif ini terutama diterapkan pada ukiran kayu di bangunan tradisional Minangkabau dan kain songket.

                Itik pulang petang termasuk dalam kategori motif Minangkabau yang diambil dari bentuk alam, yakni hewan, dan dibuat dengan teknik stilasi. Bentuk tersebut disusun membentuk pola seperti deretan itik. Filosofinya adalah keserasian dan keteraturan yang dicontohkan oleh itik. Itik selalu berombongan ketika berangkat mencari makan maupun ketika pulang pada petang hari. Rombongan itik berjalan beriringan tanpa saling mendahului.

                Motif itik pulang petang merupakan bagian dari ornamen bangunan tradisional Minangkabau, terutama rumah gadang. Motif ini dipahatkan pada kayu dan menjadi penghias dinding rumah gadang pada bidang-bidang kecil,[8] seperti di sisi bawah jendela.
                TEXT,
                'gambar' => '/images/itiik-pulang.jpg',
                'kategori' => 'Corak Tradisional',
            ],
            [
                'nama' => 'Pucuak Rabuang',
                'deskripsi' => <<<'TEXT'
                Pucuak rabuang (pucuk rebung) adalah salah satu motif dasar ragam hias Minangkabau yang berbentuk tunas bambu. Motif ini tersusun dari bentuk segitiga menyerupai pucuk bambu yang lazim dipakai sebagai pinggiran atau bidang hias pada kain songket, tenun, dan ukiran rumah gadang.

                Dalam falsafah Minangkabau, pucuak rabuang melambangkan pertumbuhan, harapan, dan kehidupan baru. Bambu yang tumbuh berumpun dan meninggi juga dimaknai sebagai semangat untuk terus berkembang serta kebersamaan dalam masyarakat.
                TEXT,
                'gambar' => '/images/pucuakrabuang.jpg',
                'kategori' => 'Corak Tradisional',
            ],
            [
                'nama' => 'Sirih Gadang',
                'deskripsi' => <<<'TEXT'
                Sirih gadang adalah motif ragam hias tradisional Minangkabau yang mengambil bentuk daun sirih dengan ukuran besar dan digayakan secara indah. Motif ini banyak dijumpai pada ukiran kayu rumah gadang, kain songket, dan tenun tradisional.

                Daun sirih memiliki kedudukan penting dalam adat Minangkabau, termasuk dalam tradisi manyirih dan menyambut tamu. Karena itu, motif sirih gadang melambangkan penghormatan, persaudaraan, dan kebersamaan, sekaligus mencerminkan adat Minangkabau yang menjunjung tinggi kesopanan.
                TEXT,
                'gambar' => '/images/sirihgadang.jpg',
                'kategori' => 'Corak Tradisional',
            ],
            [
                'nama' => 'Kaluak Paku',
                'deskripsi' => <<<'TEXT'
                Kaluak paku adalah motif ragam hias Minangkabau yang menyerupai pakis atau tumbuhan paku yang melengkung. Motif ini termasuk salah satu motif tua yang banyak digunakan pada ukiran rumah gadang, songket, tenun, dan ornamen tradisional Minangkabau.

                Lengkungan kaluak paku melambangkan keteguhan, kelenturan, dan kewaspadaan dalam menjalani kehidupan. Bentuknya yang terus tumbuh dan lentur menjadi gambaran sikap masyarakat Minangkabau yang kuat memegang adat, tetapi tetap bijak dan mampu menyesuaikan diri dengan perkembangan zaman.
                TEXT,
                'gambar' => '/images/kaluakpaku.jpg',
                'kategori' => 'Corak Tradisional',
            ],
            [
                'nama' => 'Aka Cino',
                'deskripsi' => <<<'TEXT'
                Aka cino adalah motif ragam hias tradisional Minangkabau yang berbentuk sulur akar menjalar berkelok-kelok. Motif ini biasa dihadirkan sebagai pengisi bidang pada ukiran rumah gadang, kain songket, dan tenun dengan pola yang mengalir dan saling bertaut.

                Sulur akar yang menjalar melambangkan kesinambungan kehidupan, pertumbuhan, dan ikatan persaudaraan yang terus terjaga. Motif aka cino juga menggambarkan keindahan alam yang menjadi sumber inspirasi seni ukir dan wastra Minangkabau.
                TEXT,
                'gambar' => '/images/akacino.jpg',
                'kategori' => 'Corak Tradisional',
            ],


        ];
        foreach ($data as $item) {
            Ensiklopedia::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
