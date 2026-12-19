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

        ];
        foreach ($data as $item) {
            Ensiklopedia::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
