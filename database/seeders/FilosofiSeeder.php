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
        $data = [
            [
                'judul' => 'Adat Basandi Syarak, Syarak Basandi Kitabullah',
                'makna' => 'Adat bersendikan syariat, syariat bersendikan Al-Quran dan Sunnah.',
                'deskripsi' => <<<'TEXT'
Falsafah ini menjadi landasan utama kehidupan masyarakat Minangkabau. Segala aturan adat selalu merujuk pada syariat Islam, sehingga antara adat dan agama tidak boleh bertentangan.

Dengan falsafah ini, setiap keputusan adat diambil dengan pertimbangan agama, akal sehat, dan musyawarah. Adat yang baik adalah adat yang membawa kemaslahatan bagi seluruh nagari.
TEXT,
                'kategori' => 'Falsafah Hidup',
                'gambar' => '/images/rumah-gadang.svg',
            ],
            [
                'judul' => 'Alam Takambang Jadi Guru',
                'makna' => 'Segala aspek dari alam menjadi sumber dalam menata kehidupan adat Minangkabau seperti sosial, ekonomi, politik, hukum, pendidikan, dan kehidupan beragama.',
                'deskripsi' => <<<'TEXT'
Masyarakat Minangkabau memandang alam sebagai sumber ilmu dan pelajaran. Dari tanda-tanda alam, orang Minang belajar tentang keseimbangan, kesabaran, dan hukum sebab-akibat.

Pepatah ini mengajarkan agar manusia peka mengamati alam, menghormatinya, dan mengambil hikmah dari setiap kejadian di sekitarnya.
TEXT,
                'kategori' => 'Falsafah Hidup',
                'gambar' => '/images/rumah-gadang.svg',
            ],
            [
                'judul' => 'Kato Nan Ampek',
                'makna' => 'Empat jenis tutur kata yang harus dijaga sesuai lawan bicara.',
                'deskripsi' => <<<'TEXT'
Kato Nan Ampek adalah pedoman berbicara dalam adat Minangkabau. Pertama, kato mandaki — tutur kata kepada orang yang lebih tua dan dihormati. Kedua, kato manurun — tutur kata kepada orang yang lebih muda.

Ketiga, kato malereng — tutur kata kepada lawan bicara yang sederajat namun perlu kehati-hatian. Keempat, kato mandata — tutur kata kepada teman sebaya. Keempatnya mengajarkan kesantunan dan penghormatan dalam berkomunikasi.
TEXT,
                'kategori' => 'Etika & Kesantunan',
                'gambar' => null,
            ],
            [
                'judul' => 'Raso jo Pareso',
                'makna' => 'Perasaan yang selalu disertai pertimbangan dan pemeriksaan diri.',
                'deskripsi' => <<<'TEXT'
Raso jo Pareso menggabungkan kepekaan perasaan dengan ketelitian akal. Seseorang yang berpegang pada falsafah ini tidak hanya mengikuti perasaan semata, tetapi juga mempertimbangkan baik buruknya tindakan.

Falsafah ini mengajarkan empati kepada sesama, sekaligus sikap hati-hati agar keputusan yang diambil tidak menyakiti orang lain dan tetap sesuai dengan aturan adat.
TEXT,
                'kategori' => 'Etika & Kesantunan',
                'gambar' => null,
            ],
            [
                'judul' => 'Bajanjang Naik, Batanggo Turun',
                'makna' => 'Berjenjang naik, bertangga turun.',
                'deskripsi' => <<<'TEXT'
Pepatah ini mengajarkan bahwa setiap urusan diselesaikan melalui tingkatan yang benar, sesuai dengan kedudukan dan jalur musyawarah yang sudah ditentukan dalam adat.

Dalam praktiknya, seorang anak kemenakan yang punya persoalan sebaiknya berbicara kepada mamaknya, sebelum dibawa ke ninik mamak atau penghulu. Dengan begitu keputusan diambil dengan tertib dan disegani bersama.
TEXT,
                'kategori' => 'Musyawarah & Kepemimpinan',
                'gambar' => null,
            ],
            [
                'judul' => 'Duduak Samo Randah, Tagak Samo Tinggi',
                'makna' => 'Duduk sama rendah, berdiri sama tinggi — setiap orang sederajat dalam musyawarah.',
                'deskripsi' => <<<'TEXT'
Pepatah ini menggambarkan prinsip kesetaraan dalam adat Minangkabau. Dalam musyawarah, semua peserta memiliki kedudukan yang sama untuk menyampaikan pendapat, tanpa memandang pangkat, harta, atau keturunan.

Maknanya, keputusan bersama harus lahir dari kesepakatan yang setara. Penghulu, ninik mamak, alim ulama, hingga anak kemenakan duduk dalam satu ruang yang sama untuk mencapai mufakat demi kepentingan nagari.
TEXT,
                'kategori' => 'Musyawarah & Kepemimpinan',
                'gambar' => null,
            ],
            [
                'judul' => 'Ilak Salangkah, Maju Saribu Langkah',
                'makna' => 'Mundur selangkah untuk maju seribu langkah.',
                'deskripsi' => <<<'TEXT'
Pepatah ini mengajarkan strategi: sesekali mengalah atau mundur bukan tanda lemah, melainkan cara untuk mencapai tujuan yang lebih besar di kemudian hari.

Dalam Hikayat Cindua Mato, hulubalang kerajaan Pagaruyuang ini rela mengalah dan menjadi budak untuk menyelidiki kelemahan lawannya, sebelum akhirnya memenangkan pertempuran. Kesabaran dan kecerdikan mengalahkan kesombongan.
TEXT,
                'kategori' => 'Kebijaksanaan',
                'gambar' => null,
            ],
        ];

        foreach ($data as $item) {
            Filosofi::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
