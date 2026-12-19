
@extends('layouts.main')

@section('title', 'Detail Budaya | RANCAK AI')

@section('content')

@php
    $dataBudaya = [
        'rumah-gadang' => [
            'kategori' => 'Arsitektur Tradisional',
            'judul' => 'Rumah Gadang',
            'subjudul' => 'Rumah adat sebagai simbol kehidupan dan kebersamaan masyarakat Minangkabau.',
            'gambar' => 'images/rumah-gadang2.jpg',
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Sejarah Rumah Gadang',
                    'paragraf' => 'Rumah Gadang merupakan rumah adat masyarakat Minangkabau. Rumah ini menjadi tempat tinggal keluarga besar sekaligus pusat berlangsungnya berbagai kegiatan adat dan kekeluargaan.'
                ],
                [
                    'judul' => 'Ciri Khas Arsitektur',
                    'paragraf' => 'Ciri yang paling dikenal adalah bentuk atap melengkung dan meruncing seperti tanduk kerbau. Bangunannya memiliki bentuk rumah panggung dengan ukiran yang menghiasi bagian tertentu.'
                ],
                [
                    'judul' => 'Fungsi dan Makna',
                    'paragraf' => 'Rumah Gadang bukan hanya tempat tinggal. Rumah ini juga menjadi simbol identitas keluarga, tempat musyawarah, serta ruang berlangsungnya berbagai kegiatan adat.'
                ],
            ],
        ],

        'bundo-kanduang' => [
            'kategori' => 'Pakaian Adat',
            'judul' => 'Baju Bundo Kanduang',
            'subjudul' => 'Busana adat perempuan Minangkabau yang sarat dengan nilai kehormatan.',
            'gambar' => 'images/baju-kurung.jpg',
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Pengertian',
                    'paragraf' => 'Baju Bundo Kanduang merupakan busana adat perempuan Minangkabau yang dikenakan dalam berbagai kegiatan adat dan upacara tertentu.'
                ],
                [
                    'judul' => 'Ciri Khas',
                    'paragraf' => 'Busana ini dikenal dengan penggunaan penutup kepala atau tingkuluak serta kelengkapan pakaian adat yang memiliki ciri khas di setiap daerah.'
                ],
                [
                    'judul' => 'Makna Budaya',
                    'paragraf' => 'Pakaian ini mencerminkan kehormatan, tanggung jawab, dan kedudukan perempuan dalam kehidupan keluarga serta masyarakat Minangkabau.'
                ],
            ],
        ],

        'randai' => [
            'kategori' => 'Kesenian Tradisional',
            'judul' => 'Randai',
            'subjudul' => 'Seni pertunjukan Minangkabau yang memadukan cerita, gerak, musik, dan dialog.',
            'gambar' => null,
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Pengertian Randai',
                    'paragraf' => 'Randai adalah seni pertunjukan tradisional Minangkabau yang menggabungkan unsur cerita, gerakan, musik, dan dialog.'
                ],
                [
                    'judul' => 'Unsur Pertunjukan',
                    'paragraf' => 'Pertunjukan Randai melibatkan pemain, gerakan melingkar, dialog, serta iringan musik dan dendang yang mendukung jalannya cerita.'
                ],
                [
                    'judul' => 'Nilai Budaya',
                    'paragraf' => 'Randai menjadi media penyampaian cerita rakyat, nasihat, dan nilai kehidupan masyarakat Minangkabau.'
                ],
            ],
        ],

        'adat-perkawinan' => [
            'kategori' => 'Tradisi Adat',
            'judul' => 'Adat Perkawinan Minangkabau',
            'subjudul' => 'Tradisi perkawinan yang melibatkan keluarga dan kaum dalam kehidupan adat.',
            'gambar' => 'images/penghulu.jpg',
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Pengertian',
                    'paragraf' => 'Adat perkawinan Minangkabau merupakan rangkaian tradisi yang mengatur proses pernikahan dengan melibatkan keluarga dan kaum dari kedua pihak.'
                ],
                [
                    'judul' => 'Rangkaian Tradisi',
                    'paragraf' => 'Pelaksanaan adat dapat mencakup kegiatan maresek, maminang, akad nikah, dan berbagai prosesi adat lainnya. Tata cara dapat berbeda menurut nagari dan kesepakatan keluarga.'
                ],
                [
                    'judul' => 'Nilai Budaya',
                    'paragraf' => 'Tradisi perkawinan mengandung nilai musyawarah, kekeluargaan, tanggung jawab, dan penghormatan terhadap adat.'
                ],
            ],
        ],

        'rendang' => [
            'kategori' => 'Kuliner Tradisional',
            'judul' => 'Rendang',
            'subjudul' => 'Kuliner khas Minangkabau dengan kekayaan rempah dan teknik memasak.',
            'gambar' => null,
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Asal dan Pengenalan',
                    'paragraf' => 'Rendang merupakan masakan khas Minangkabau yang dikenal luas karena penggunaan rempah dan proses memasaknya yang bertahap.'
                ],
                [
                    'judul' => 'Proses Memasak',
                    'paragraf' => 'Rendang dimasak menggunakan santan dan berbagai rempah hingga bumbu meresap dan kuahnya mengering sesuai jenis rendang yang dibuat.'
                ],
                [
                    'judul' => 'Makna Budaya',
                    'paragraf' => 'Rendang sering dikaitkan dengan nilai musyawarah, kesabaran, kebersamaan, dan penghormatan dalam tradisi masyarakat Minangkabau.'
                ],
            ],
        ],

        'tari-piring' => [
            'kategori' => 'Kesenian Tradisional',
            'judul' => 'Tari Piring',
            'subjudul' => 'Tarian tradisional Minangkabau yang menggunakan piring sebagai properti.',
            'gambar' => null,
            'lokasi' => 'Sumatera Barat',
            'isi' => [
                [
                    'judul' => 'Pengertian Tari Piring',
                    'paragraf' => 'Tari Piring merupakan salah satu tarian tradisional Minangkabau yang menggunakan piring sebagai properti dalam gerakan tari.'
                ],
                [
                    'judul' => 'Gerakan dan Pertunjukan',
                    'paragraf' => 'Tarian ini menampilkan gerakan tangan dan tubuh yang dinamis dengan piring yang dipegang oleh penari, biasanya diiringi musik tradisional.'
                ],
                [
                    'judul' => 'Nilai Budaya',
                    'paragraf' => 'Tari Piring menjadi salah satu bentuk ekspresi seni dan identitas budaya masyarakat Minangkabau.'
                ],
            ],
        ],
    ];

    $budaya = $dataBudaya[$slug] ?? null;
@endphp

@if ($budaya)
<section class="detail-budaya-page culture-detail-page">
    <div class="detail-layout">
        <aside class="detail-category-sidebar" aria-label="Kategori budaya">
            <h2>Kategori Budaya</h2>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya" class="{{ $slug === 'rumah-gadang' ? 'active' : '' }}">
                <i class="fa-solid fa-house" aria-hidden="true"></i> Rumah Adat
            </a>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya" class="{{ $slug === 'bundo-kanduang' ? 'active' : '' }}">
                <i class="fa-solid fa-shirt" aria-hidden="true"></i> Pakaian Adat
            </a>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya" class="{{ in_array($slug, ['randai', 'tari-piring'], true) ? 'active' : '' }}">
                <i class="fa-solid fa-person-dancing" aria-hidden="true"></i> Kesenian Tradisional
            </a>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya" class="{{ $slug === 'adat-perkawinan' ? 'active' : '' }}">
                <i class="fa-solid fa-people-group" aria-hidden="true"></i> Tradisi Adat
            </a>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya" class="{{ $slug === 'rendang' ? 'active' : '' }}">
                <i class="fa-solid fa-bowl-food" aria-hidden="true"></i> Makanan Khas
            </a>
            <a href="{{ route('ensiklopedia.index') }}#koleksi-budaya">
                <i class="fa-solid fa-book-open" aria-hidden="true"></i> Sejarah & Filosofi
            </a>
        </aside>

        <div class="detail-content-area">
            <div class="detail-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('ensiklopedia.index') }}">Ensiklopedia</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <span>{{ $budaya['judul'] }}</span>
            </div>

            <div class="detail-content-heading">
                <div>
                    <span class="detail-budaya-category">{{ $budaya['kategori'] }}</span>
                    <h1>{{ $budaya['judul'] }}</h1>
                    <p>{{ $budaya['subjudul'] }}</p>
                </div>
                <span class="detail-heading-mark" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
            </div>

            <div class="detail-feature-layout">
                <div class="detail-budaya-image">
                    @if ($budaya['gambar'])
                        <img src="{{ asset($budaya['gambar']) }}" alt="{{ $budaya['judul'] }}">
                    @else
                        <div class="detail-image-placeholder" aria-hidden="true">
                            <i class="fa-solid {{ $slug === 'rendang' ? 'fa-bowl-food' : 'fa-masks-theater' }}"></i>
                            <span>{{ $budaya['kategori'] }}</span>
                        </div>
                    @endif
                </div>
                <aside class="detail-sidebar-quote">
                    <span>FILOSOFI</span>
                    <p>Alam Takambang Jadi Guru</p>
                    <small>Alam terkembang menjadi guru.</small>
                </aside>
            </div>

            <section class="detail-characteristics">
                <h2>Ciri Khas</h2>
                @foreach ($budaya['isi'] as $bagian)
                    <article class="detail-characteristic">
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                        <div>
                            <h3>{{ $bagian['judul'] }}</h3>
                            <p>{{ $bagian['paragraf'] }}</p>
                        </div>
                    </article>
                @endforeach
            </section>

            <a href="{{ route('ensiklopedia.index') }}" class="detail-back-btn">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Kembali ke Ensiklopedia
            </a>
        </div>
    </div>
</section>

@else

<section class="detail-not-found">
    <i class="fa-solid fa-book-open"></i>
    <h2>Budaya Tidak Ditemukan</h2>
    <p>Maaf, informasi budaya yang kamu cari belum tersedia.</p>
    <a href="{{ route('ensiklopedia.index') }}">
        Kembali ke Ensiklopedia
    </a>
</section>

@endif

@endsection
