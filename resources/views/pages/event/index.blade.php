
@extends('layouts.main')

@section('title', 'Event Budaya | RANCAK AI')

@section('content')

<section class="event-page">

    <!-- HEADER HALAMAN -->
    <div class="event-hero">

        <div class="event-hero-content">

            <span class="event-label">
                <i class="fa-solid fa-calendar-days"></i>
                AGENDA BUDAYA MINANGKABAU
            </span>

            <h1>
                Temukan dan Ikuti
                <span>Event Budaya Minangkabau</span>
            </h1>

            <p>
                Jelajahi berbagai kegiatan, festival, pertunjukan seni,
                dan tradisi budaya yang memperkenalkan kekayaan
                warisan Minangkabau.
            </p>

        </div>

        <div class="event-hero-image">

            <img src="{{ asset('images/rumah-gadang.jpg') }}"
                 alt="Rumah Gadang Minangkabau">

        </div>

    </div>


    <!-- FILTER KATEGORI -->
    <div class="event-filter-section">

        <div>
            <span>JELAJAHI KEGIATAN</span>
            <h2>Agenda Budaya</h2>
        </div>

        <div class="event-filters">

            <button class="event-filter active" data-filter="semua">
                Semua Event
            </button>

            <button class="event-filter" data-filter="festival">
                Festival
            </button>

            <button class="event-filter" data-filter="seni">
                Seni & Pertunjukan
            </button>

            <button class="event-filter" data-filter="adat">
                Tradisi Adat
            </button>

        </div>

    </div>


    <!-- EVENT UNGGULAN -->
    <div class="featured-event">

        <div class="featured-event-image">

            <img src="{{ asset('images/rumah-gadang.jpg') }}"
                 alt="Ilustrasi festival budaya Minangkabau">

            <span class="featured-badge">
                EVENT UNGGULAN
            </span>

        </div>

        <div class="featured-event-content">

            <span class="event-category">
                FESTIVAL BUDAYA
            </span>

            <h2>Festival Budaya Minangkabau</h2>

            <p>
                Kegiatan budaya yang memperkenalkan seni,
                tradisi, kuliner, dan berbagai warisan
                masyarakat Minangkabau.
            </p>

            <div class="event-meta">

                <div>
                    <i class="fa-solid fa-calendar"></i>
                    <span>Jadwal diumumkan penyelenggara</span>
                </div>

                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Sumatera Barat</span>
                </div>

            </div>

            <a href="#daftar-event" class="event-detail-btn">
                Lihat Agenda
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>


    <!-- DAFTAR EVENT -->
    <div class="event-list-section" id="daftar-event">

        <div class="event-section-heading">

            <div>
                <span>KEGIATAN BUDAYA</span>
                <h2>Jelajahi Berbagai Event</h2>
            </div>

            <p>
                Kenali beragam kegiatan yang menjadi bagian
                dari kehidupan budaya Minangkabau.
            </p>

        </div>


        <div class="event-grid">


            <!-- EVENT 1 -->
            <article class="event-card" data-category="festival">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Festival budaya Minangkabau">

                    <span class="event-card-category">
                        Festival
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Festival Budaya Minangkabau</h3>

                    <p>
                        Perayaan kekayaan seni, budaya,
                        dan tradisi masyarakat Minangkabau.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>


            <!-- EVENT 2 -->
            <article class="event-card" data-category="seni">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Pertunjukan seni Randai">

                    <span class="event-card-category">
                        Seni & Pertunjukan
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Pertunjukan Randai</h3>

                    <p>
                        Menyaksikan seni pertunjukan tradisional
                        yang memadukan cerita, gerak, dan musik.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>


            <!-- EVENT 3 -->
            <article class="event-card" data-category="adat">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Tradisi adat Minangkabau">

                    <span class="event-card-category">
                        Tradisi Adat
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Festival Tradisi Adat</h3>

                    <p>
                        Mengenal prosesi adat dan nilai-nilai
                        yang diwariskan oleh masyarakat Minangkabau.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>


            <!-- EVENT 4 -->
            <article class="event-card" data-category="festival">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Festival kuliner Minangkabau">

                    <span class="event-card-category">
                        Festival
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Festival Kuliner Minang</h3>

                    <p>
                        Mengenal aneka makanan tradisional
                        dan kekayaan cita rasa Ranah Minang.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>


            <!-- EVENT 5 -->
            <article class="event-card" data-category="seni">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Pertunjukan musik tradisional">

                    <span class="event-card-category">
                        Seni & Pertunjukan
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Pentas Seni Tradisional</h3>

                    <p>
                        Menampilkan musik, tari, dan kesenian
                        tradisional dari berbagai daerah Minangkabau.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>


            <!-- EVENT 6 -->
            <article class="event-card" data-category="adat">

                <div class="event-card-image">

                    <img src="{{ asset('images/rumah-gadang.jpg') }}"
                         alt="Pameran warisan budaya Minangkabau">

                    <span class="event-card-category">
                        Tradisi Adat
                    </span>

                </div>

                <div class="event-card-content">

                    <span class="event-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Sumatera Barat
                    </span>

                    <h3>Pameran Warisan Budaya</h3>

                    <p>
                        Mengenal benda budaya, pakaian adat,
                        kerajinan, dan peninggalan leluhur.
                    </p>

                    <div class="event-card-footer">
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Jadwal menyusul
                        </span>
                    </div>

                </div>

            </article>

        </div>

        <p class="event-note">
            <i class="fa-solid fa-circle-info"></i>
            Daftar di atas merupakan contoh agenda untuk tampilan awal.
            Tanggal, lokasi, dan informasi penyelenggaraan perlu diperbarui
            berdasarkan pengumuman resmi.
        </p>

    </div>


    <!-- CTA -->
    <section class="event-cta">

        <span>LESTARIKAN BUDAYA KITA</span>

        <h2>
            Budaya Hidup Melalui Generasi
        </h2>

        <p>
            Mari ikut mengenal, menjaga, dan memperkenalkan
            kekayaan budaya Minangkabau kepada dunia.
        </p>

        <a href="{{ route('ensiklopedia.index') }}">
            Jelajahi Budaya
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

</section>


<!-- FILTER JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.event-filter');
    const eventCards = document.querySelectorAll('.event-card');

    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const filter = this.dataset.filter;

            filterButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            eventCards.forEach(function (card) {

                const category = card.dataset.category;

                if (filter === 'semua' || category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }

            });

        });

    });

});
</script>

@endsection
