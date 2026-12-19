@extends('layouts.main')

@section('title', 'Ensiklopedia Minang | RANCAK AI')

@section('content')
<section class="ensiklopedia-page catalog-page">
    <header class="catalog-heading">
        <div class="catalog-title">
            <span class="catalog-title-icon" aria-hidden="true">
                <i class="fa-solid fa-book-open"></i>
            </span>
            <div>
                <p class="catalog-eyebrow">JELAJAHI WARISAN LELUHUR</p>
                <h1>Ensiklopedia Minang</h1>
                <p>Pelajari lebih dalam tentang budaya Minangkabau.</p>
            </div>
        </div>
    </header>

    <div class="catalog-tools">
        <label class="ensiklopedia-search catalog-search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span class="sr-only">Cari budaya</span>
            <input type="search" id="cariBudaya" placeholder="Cari topik budaya...">
        </label>

        <div class="ensiklopedia-filters catalog-filters" aria-label="Filter kategori budaya">
            <button type="button" class="ensiklopedia-filter active" data-filter="semua" aria-pressed="true">Semua</button>
            <button type="button" class="ensiklopedia-filter" data-filter="arsitektur" aria-pressed="false">Rumah Adat</button>
            <button type="button" class="ensiklopedia-filter" data-filter="pakaian" aria-pressed="false">Pakaian Adat</button>
            <button type="button" class="ensiklopedia-filter" data-filter="kesenian" aria-pressed="false">Kesenian</button>
            <button type="button" class="ensiklopedia-filter" data-filter="tradisi" aria-pressed="false">Tradisi</button>
            <button type="button" class="ensiklopedia-filter" data-filter="kuliner" aria-pressed="false">Kuliner</button>
        </div>
    </div>

    <div class="ensiklopedia-grid catalog-grid" id="koleksi-budaya">
        <article class="budaya-card catalog-card" data-category="arsitektur">
            <a href="{{ route('ensiklopedia.show', 'rumah-gadang') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/rumah-gadang2.jpg') }}" alt="Rumah Gadang Minangkabau" loading="lazy">
                    <span>Rumah Adat</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Rumah Gadang</h2>
                    <p>Simbol kehidupan keluarga dan kebersamaan masyarakat Minangkabau.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>

        <article class="budaya-card catalog-card" data-category="pakaian">
            <a href="{{ route('ensiklopedia.show', 'bundo-kanduang') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/baju-kurung.jpg') }}" alt="Busana adat perempuan Minangkabau" loading="lazy">
                    <span>Pakaian Adat</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Baju Bundo Kanduang</h2>
                    <p>Busana adat perempuan Minangkabau yang sarat dengan nilai kehormatan.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>

        <article class="budaya-card catalog-card" data-category="kesenian">
            <a href="{{ route('ensiklopedia.show', 'randai') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <span class="catalog-card-placeholder" aria-hidden="true"><i class="fa-solid fa-masks-theater"></i></span>
                    <span>Kesenian</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Randai</h2>
                    <p>Seni pertunjukan yang memadukan cerita, gerak, musik, dan dialog.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>

        <article class="budaya-card catalog-card" data-category="tradisi">
            <a href="{{ route('ensiklopedia.show', 'adat-perkawinan') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <img src="{{ asset('images/penghulu.jpg') }}" alt="Pakaian adat laki-laki Minangkabau" loading="lazy">
                    <span>Tradisi</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Adat Perkawinan</h2>
                    <p>Tradisi yang melibatkan keluarga dan kaum dalam kehidupan adat.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>

        <article class="budaya-card catalog-card" data-category="kuliner">
            <a href="{{ route('ensiklopedia.show', 'rendang') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <span class="catalog-card-placeholder" aria-hidden="true"><i class="fa-solid fa-bowl-food"></i></span>
                    <span>Kuliner</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Rendang</h2>
                    <p>Masakan khas Minangkabau yang dikenal dengan kekayaan rempahnya.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>

        <article class="budaya-card catalog-card" data-category="kesenian">
            <a href="{{ route('ensiklopedia.show', 'tari-piring') }}" class="catalog-card-link">
                <div class="budaya-card-image">
                    <span class="catalog-card-placeholder" aria-hidden="true"><i class="fa-solid fa-music"></i></span>
                    <span>Kesenian</span>
                </div>
                <div class="budaya-card-content">
                    <h2>Tari Piring</h2>
                    <p>Tarian tradisional Minangkabau yang menggunakan piring sebagai properti.</p>
                    <span class="catalog-card-more">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </a>
        </article>
    </div>

    <p class="ensiklopedia-empty" id="hasilKosong" hidden>
        Budaya yang kamu cari belum ditemukan.
    </p>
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
            const matchesCategory = activeFilter === 'semua' || category === activeFilter;
            const matchesSearch = content.includes(keyword);

            card.hidden = !(matchesCategory && matchesSearch);

            if (!card.hidden) {
                visibleCount++;
            }
        });

        emptyMessage.hidden = visibleCount > 0;
    }

    searchInput.addEventListener('input', filterCards);

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (item) {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');
            activeFilter = this.dataset.filter;
            filterCards();
        });
    });
});
</script>
@endsection
