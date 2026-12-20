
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

            @foreach ($events->unique('kategori_slug') as $kategori)
                <button class="event-filter" data-filter="{{ $kategori->kategori_slug }}">
                    {{ $kategori->kategori }}
                </button>
            @endforeach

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

            @forelse ($events as $event)
                <article class="event-card" data-category="{{ $event->kategori_slug }}">

                    <div class="event-card-image">

                        <img src="{{ asset($event->gambar ?: 'images/rumah-gadang.jpg') }}"
                             alt="{{ $event->judul }}">

                        <span class="event-card-category">
                            {{ $event->kategori }}
                        </span>

                    </div>

                    <div class="event-card-content">

                        <span class="event-location">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $event->lokasi }}
                        </span>

                        <h3>{{ $event->judul }}</h3>

                        <p>
                            {{ $event->deskripsi }}
                        </p>

                        <div class="event-card-footer">
                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                {{ $event->jadwal ?: 'Jadwal menyusul' }}
                            </span>

                            <button type="button" class="event-lihat-btn" data-event-id="{{ $event->id }}">
                                Lihat Event
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </article>
            @empty
                <p class="event-note">
                    <i class="fa-solid fa-circle-info"></i>
                    Belum ada event budaya yang tersedia.
                </p>
            @endforelse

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


    <!-- MODAL DETAIL EVENT -->
    @php
        $modalEvents = $events->keyBy('id');
    @endphp

    <div class="event-modal" id="eventModal" hidden>
        <div class="event-modal-overlay" data-close-modal></div>

        <div class="event-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="eventModalJudul">
            <button type="button" class="event-modal-close" data-close-modal aria-label="Tutup detail event">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="event-modal-image">
                <img id="eventModalGambar" src="" alt="">
                <span class="event-card-category" id="eventModalKategori"></span>
            </div>

            <div class="event-modal-content">
                <span class="event-location">
                    <i class="fa-solid fa-location-dot"></i>
                    <span id="eventModalLokasi"></span>
                </span>

                <h2 id="eventModalJudul"></h2>

                <p id="eventModalDeskripsi"></p>

                <div class="event-modal-meta">
                    <div>
                        <i class="fa-regular fa-calendar"></i>
                        <div>
                            <span>Jadwal</span>
                            <strong id="eventModalJadwal"></strong>
                        </div>
                    </div>

                    <div>
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <span>Lokasi</span>
                            <strong id="eventModalLokasiDetail"></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>


<!-- FILTER & MODAL JAVASCRIPT -->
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

    const eventData = @json($modalEvents);
    const defaultEventImage = @json(asset('images/rumah-gadang.jpg'));
    const modal = document.getElementById('eventModal');
    const modalGambar = document.getElementById('eventModalGambar');
    const modalKategori = document.getElementById('eventModalKategori');
    const modalJudul = document.getElementById('eventModalJudul');
    const modalLokasi = document.getElementById('eventModalLokasi');
    const modalLokasiDetail = document.getElementById('eventModalLokasiDetail');
    const modalDeskripsi = document.getElementById('eventModalDeskripsi');
    const modalJadwal = document.getElementById('eventModalJadwal');

    if (!modal) return;

    function gambarEvent(path) {
        if (!path) return defaultEventImage;
        if (path.startsWith('http') || path.startsWith('/')) return path;
        return '/' + path;
    }

    function bukaModal(id) {
        const data = eventData[id];
        if (!data) return;

        modalGambar.src = gambarEvent(data.gambar);
        modalGambar.alt = data.judul || '';
        modalKategori.textContent = data.kategori || '';
        modalJudul.textContent = data.judul || '';
        modalLokasi.textContent = data.lokasi || '';
        modalLokasiDetail.textContent = data.lokasi || '';
        modalDeskripsi.textContent = data.deskripsi || '';
        modalJadwal.textContent = data.jadwal || 'Jadwal menyusul';

        modal.hidden = false;
        document.body.classList.add('event-modal-open');
        modal.querySelector('.event-modal-close').focus();
    }

    function tutupModal() {
        modal.hidden = true;
        document.body.classList.remove('event-modal-open');
    }

    document.querySelectorAll('[data-event-id]').forEach(function (button) {
        button.addEventListener('click', function () {
            bukaModal(this.dataset.eventId);
        });
    });

    modal.querySelectorAll('[data-close-modal]').forEach(function (element) {
        element.addEventListener('click', tutupModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.hidden) {
            tutupModal();
        }
    });

});
</script>

@endsection
