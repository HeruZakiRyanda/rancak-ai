@extends('layouts.main')

@section('title', 'Ensiklopedia Budaya | RANCAK AI')

@section('content')

@php
    $kategoriList = $ensiklopedia->pluck('kategori')->filter()->unique()->values();
@endphp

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

            @foreach ($kategoriList as $kategori)
                <button class="ensiklopedia-filter" data-filter="{{ \Illuminate\Support\Str::slug($kategori) }}">
                    {{ $kategori }}
                </button>
            @endforeach
        </div>


        <!-- KARTU -->
        <div class="ensiklopedia-grid">

            @forelse ($ensiklopedia as $item)
                <article class="budaya-card" data-category="{{ \Illuminate\Support\Str::slug($item->kategori ?: 'budaya') }}">
                    <div class="budaya-card-image">
                        <img src="{{ asset($item->gambar ?: 'images/rumah-gadang.jpg') }}"
                             alt="{{ $item->nama }}" loading="lazy">
                        <span>{{ $item->kategori ?: 'Budaya' }}</span>
                    </div>

                    <div class="budaya-card-content">
                        <span class="budaya-card-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ strtoupper($item->kategori ?: 'Budaya') }}
                        </span>
                        <h3>{{ $item->nama }}</h3>
                        <p>
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}
                        </p>
                        <a href="{{ route('ensiklopedia.show', \Illuminate\Support\Str::slug($item->nama)) }}">
                            Baca Selengkapnya
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @empty
                <p class="ensiklopedia-empty" style="display:block;">
                    Belum ada koleksi budaya yang tersedia.
                </p>
            @endforelse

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

        emptyMessage.style.display = visibleCount === 0 && cards.length > 0 ? 'block' : 'none';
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
