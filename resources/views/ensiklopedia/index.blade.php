
@extends('layouts.main')

@section('title', 'Ensiklopedia Budaya | RANCAK AI')

@section('content')

<section class="ensiklopedia-page">

    <!-- HERO -->
    <div class="ensiklopedia-hero">
        <div class="ensiklopedia-hero-content">
            <span class="ensiklopedia-label">
                <i class="fa-solid fa-book-open"></i>
                PUSAT PENGETAHUAN BUDAYA
            </span>

            <h1>
                Ensiklopedia
                <span>Budaya Minangkabau</span>
            </h1>

            <p>
                Kenali lebih dekat kekayaan budaya Minangkabau,
                mulai dari rumah adat, pakaian tradisional,
                kesenian, hingga warisan adat istiadat.
            </p>

            <a href="#koleksi-budaya" class="ensiklopedia-hero-btn">
                Jelajahi Koleksi
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="ensiklopedia-hero-image">
            <img src="{{ asset('images/rumah-gadang.jpg') }}"
                 alt="Rumah Gadang Minangkabau">
            <div class="hero-image-caption">
                <i class="fa-solid fa-landmark"></i>
                Warisan Budaya Minangkabau
            </div>
        </div>
    </div>


    <!-- PENGANTAR -->
    <div class="ensiklopedia-intro">
        <div class="intro-icon">
            <i class="fa-solid fa-book-bookmark"></i>
        </div>

        <div>
            <h2>Menelusuri Warisan Leluhur</h2>
            <p>
                Setiap budaya memiliki cerita, makna, dan nilai
                kehidupan yang diwariskan dari generasi ke generasi.
                Temukan pengetahuan budaya Minangkabau melalui
                ensiklopedia digital RANCAK AI.
            </p>
        </div>
    </div>


    <!-- KOLEKSI BUDAYA -->
    <div class="ensiklopedia-collection" id="koleksi-budaya">

        <div class="ensiklopedia-heading">
            <div>
                <span>KOLEKSI PENGETAHUAN</span>
                <h2>Jelajahi Budaya Minangkabau</h2>
            </div>

            <p>
                Pilih topik yang ingin kamu pelajari.
            </p>
        </div>


        <!-- PENCARIAN -->
        <div class="ensiklopedia-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="cariBudaya"
                   placeholder="Cari rumah adat, pakaian, kesenian...">
        </div>


        <!-- FILTER -->
        <div class="ensiklopedia-filters">
            <button class="ensiklopedia-filter active" data-filter="semua">
                Semua
            </button>
            <button class="ensiklopedia-filter" data-filter="arsitektur">
                Arsitektur
            </button>
            <button class="ensiklopedia-filter" data-filter="pakaian">
                Pakaian Adat
            </button>
            <button class="ensiklopedia-filter" data-filter="kesenian">
                Kesenian
            </button>
            <button class="ensiklopedia-filter" data-filter="tradisi">
                Tradisi
            </button>
            <button class="ensiklopedia-filter" data-filter="kuliner">
                Kuliner
            </button>
        </div>


        <!-- KARTU -->
        <div class="ensiklopedia-grid">

            <article class="budaya-card" data-category="arsitektur">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Rumah Gadang">
                    <span>Arsitektur</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">01 / ARSITEKTUR</span>
                    <h3>Rumah Gadang</h3>
                    <p>
                        Rumah adat Minangkabau dengan bentuk atap
                        khas yang menyerupai tanduk kerbau.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'rumah-gadang') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <article class="budaya-card" data-category="pakaian">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Pakaian adat Minangkabau">
                    <span>Pakaian Adat</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">02 / PAKAIAN</span>
                    <h3>Baju Bundo Kanduang</h3>
                    <p>
                        Pakaian adat perempuan Minangkabau
                        yang memiliki makna kehormatan dan tanggung jawab.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'bundo-kanduang') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <article class="budaya-card" data-category="kesenian">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Seni Randai">
                    <span>Kesenian</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">03 / KESENIAN</span>
                    <h3>Randai</h3>
                    <p>
                        Seni pertunjukan tradisional yang memadukan
                        cerita, gerak, musik, dan dialog.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'randai') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <article class="budaya-card" data-category="tradisi">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Tradisi adat Minangkabau">
                    <span>Tradisi</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">04 / TRADISI</span>
                    <h3>Adat Perkawinan</h3>
                    <p>
                        Rangkaian adat perkawinan yang mencerminkan
                        nilai kekeluargaan dan kebersamaan.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'adat-perkawinan') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <article class="budaya-card" data-category="kuliner">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Rendang Minangkabau">
                    <span>Kuliner</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">05 / KULINER</span>
                    <h3>Rendang</h3>
                    <p>
                        Masakan khas Minangkabau yang dikenal
                        dengan proses memasak dan rempahnya.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'rendang') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <article class="budaya-card" data-category="kesenian">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Tari tradisional Minangkabau">
                    <span>Kesenian</span>
                </div>

                <div class="budaya-card-content">
                    <span class="budaya-card-number">06 / KESENIAN</span>
                    <h3>Tari Piring</h3>
                    <p>
                        Tarian tradisional yang menggunakan piring
                        sebagai properti utama dalam pertunjukan.
                    </p>
                    <a href="{{ route('ensiklopedia.show', 'tari-piring') }}">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>

        </div>

        <p class="ensiklopedia-empty" id="hasilKosong" style="display:none;">
            Budaya yang kamu cari belum ditemukan.
        </p>

    </div>


    <!-- PENUTUP -->
    <section class="ensiklopedia-cta">
        <span>WARISAN UNTUK GENERASI</span>
        <h2>Kenali Budaya, Lestarikan Tradisi</h2>
        <p>
            Pengetahuan tentang budaya adalah langkah awal
            untuk menjaga identitas dan warisan Minangkabau.
        </p>
    </section>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('cariBudaya');
    const filterButtons = document.querySelectorAll('.ensiklopedia-filter');
    const cards = document.querySelectorAll('.budaya-card');
    const emptyMessage = document.getElementById('hasilKosong');

    let activeFilter = 'semua';

    function filterCards() {
        const keyword = searchInput.value.toLowerCase();
        let visibleCount = 0;

        cards.forEach(function (card) {
            const category = card.dataset.category;
            const content = card.textContent.toLowerCase();

            const matchesCategory =
                activeFilter === 'semua' || category === activeFilter;

            const matchesSearch = content.includes(keyword);

            if (matchesCategory && matchesSearch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterCards);

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            activeFilter = this.dataset.filter;
            filterCards();
        });
    });
});
</script>

@endsection
