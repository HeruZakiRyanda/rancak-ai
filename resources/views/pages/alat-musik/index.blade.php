@extends('layouts.main')

@section('title', 'Alat Musik Minangkabau | RANCAK AI')

@section('content')
<section class="alat-page">

    <div class="alat-hero">

        <div class="alat-hero-content">

            <span class="alat-label">
                <i class="fa-solid fa-drum"></i>
                WARISAN MUSIK MINANGKABAU
            </span>

            <h1>
                Kenali Ragam
                <span>Alat Musik Minangkabau</span>
            </h1>

            <p>
                Dari denting talempong hingga lembutnya saluang, setiap alat musik
                tradisional Minangkabau menyimpan cerita, keterampilan, dan nilai
                kebersamaan yang diwariskan dari generasi ke generasi.
            </p>

            <div class="alat-hero-stats">
                <div>
                    <strong>{{ $alatMusik->count() }}</strong>
                    <span>Jenis alat musik</span>
                </div>
                <div>
                    <strong>{{ $alatMusik->unique('kategori_slug')->count() }}</strong>
                    <span>Kategori bunyi</span>
                </div>
            </div>

        </div>

        <div class="alat-hero-art" aria-hidden="true">
            <img class="alat-hero-art-main" src="{{ asset('images/alat-musik/talempong.jpg') }}" alt="Talempong, alat musik pukul tradisional Minangkabau">
            <img class="alat-hero-art-float alat-hero-art-float--top" src="{{ asset('images/alat-musik/saluang.webp') }}" alt="Saluang, suling bambu khas Minangkabau">
            <img class="alat-hero-art-float alat-hero-art-float--bottom" src="{{ asset('images/alat-musik/rabab.jpg') }}" alt="Rabab, alat musik gesek Minangkabau">
        </div>

    </div>


    <div class="alat-filter-section">

        <div>
            <span>JELAJAHI INSTRUMEN</span>
            <h2>Alat Musik Tradisional</h2>
        </div>

        <div class="alat-filters" role="group" aria-label="Filter kategori alat musik">
            <button type="button" class="alat-filter active" data-filter="semua" aria-pressed="true">
                Semua
            </button>

            @foreach ($alatMusik->unique('kategori_slug') as $kategori)
                <button type="button" class="alat-filter" data-filter="{{ $kategori->kategori_slug }}" aria-pressed="false">
                    {{ $kategori->kategori }}
                </button>
            @endforeach
        </div>

    </div>


    <div class="alat-list-section" id="daftar-alat-musik">

        <div class="alat-section-heading">
            <div>
                <span>INSTRUMEN MINANGKABAU</span>
                <h2>Jelajahi Berbagai Alat Musik</h2>
            </div>

            <p>
                Pilih kategori bunyi atau klik kartu untuk melihat bahan,
                asal daerah, dan cara memainkan setiap alat musik.
            </p>
        </div>


        <div class="alat-grid">

            @forelse ($alatMusik as $alat)
                <article class="alat-card" data-category="{{ $alat->kategori_slug }}">

                    <div class="alat-card-image">
                        <img src="{{ asset($alat->gambar ?: 'images/alat-musik/talempong.jpg') }}"
                             alt="{{ $alat->nama }}">

                        <span class="alat-card-category">
                            {{ $alat->kategori }}
                        </span>
                    </div>

                    <div class="alat-card-content">

                        <span class="alat-origin">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $alat->asal }}
                        </span>

                        <h3>{{ $alat->nama }}</h3>

                        <p>{{ $alat->deskripsi }}</p>

                        <div class="alat-card-footer">
                            <span class="alat-bahan">
                                <i class="fa-solid fa-leaf"></i>
                                {{ $alat->bahan }}
                            </span>

                            <button type="button" class="alat-detail-btn" data-alat-id="{{ $alat->id }}">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </article>
            @empty
                <p class="alat-empty">
                    <i class="fa-solid fa-circle-info"></i>
                    Belum ada data alat musik yang tersedia.
                </p>
            @endforelse

        </div>

        @if ($alatMusik->isNotEmpty())
            <p class="alat-note">
                <i class="fa-solid fa-circle-info"></i>
                Setiap daerah di Minangkabau dapat memiliki sebutan, bentuk, dan
                tradisi bermain alat musik yang sedikit berbeda. Daftar ini memuat
                sebagian alat musik tradisional yang dikenal luas.
            </p>
        @endif

    </div>


    <section class="alat-cta">
        <span>LESTARIKAN WARISAN MUSIK</span>

        <h2>Bunyi yang Menjaga Budaya</h2>

        <p>
            Mengenal alat musik tradisional berarti ikut merawat ingatan
            kolektif dan keterampilan yang diwariskan oleh leluhur Minangkabau.
        </p>

        <a href="{{ route('ensiklopedia.index') }}">
            Jelajahi Budaya
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </section>


    <div class="alat-modal" id="alatModal" hidden>
        <div class="alat-modal-overlay" data-close-modal></div>

        <div class="alat-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="alatModalJudul">
            <button type="button" class="alat-modal-close" data-close-modal aria-label="Tutup detail alat musik">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="alat-modal-image">
                <img id="alatModalGambar" src="" alt="">
                <span class="alat-card-category" id="alatModalKategori"></span>
            </div>

            <div class="alat-modal-content">
                <span class="alat-origin">
                    <i class="fa-solid fa-location-dot"></i>
                    <span id="alatModalAsal"></span>
                </span>

                <h2 id="alatModalJudul"></h2>

                <p id="alatModalDeskripsi"></p>

                <div class="alat-modal-section">
                    <span class="alat-modal-section-label">
                        <i class="fa-solid fa-hand-pointer"></i>
                        Cara Memainkan
                    </span>
                    <p id="alatModalCara"></p>
                </div>

                <div class="alat-modal-meta">
                    <div>
                        <i class="fa-solid fa-leaf"></i>
                        <div>
                            <span>Bahan</span>
                            <strong id="alatModalBahan"></strong>
                        </div>
                    </div>

                    <div>
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <span>Asal Daerah</span>
                            <strong id="alatModalAsalDetail"></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.alat-filter');
    const alatCards = document.querySelectorAll('.alat-card');

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const filter = this.dataset.filter;

            filterButtons.forEach(function (item) {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');

            alatCards.forEach(function (card) {
                const category = card.dataset.category;
                card.style.display = (filter === 'semua' || category === filter) ? 'block' : 'none';
            });
        });
    });

    const alatData = @json($alatMusik->keyBy('id'));
    const defaultAlatImage = @json(asset('images/alat-musik/talempong.jpg'));
    const modal = document.getElementById('alatModal');
    const modalGambar = document.getElementById('alatModalGambar');
    const modalKategori = document.getElementById('alatModalKategori');
    const modalJudul = document.getElementById('alatModalJudul');
    const modalAsal = document.getElementById('alatModalAsal');
    const modalAsalDetail = document.getElementById('alatModalAsalDetail');
    const modalDeskripsi = document.getElementById('alatModalDeskripsi');
    const modalCara = document.getElementById('alatModalCara');
    const modalBahan = document.getElementById('alatModalBahan');

    if (!modal) return;

    function gambarAlat(path) {
        if (!path) return defaultAlatImage;
        if (path.startsWith('http') || path.startsWith('/')) return path;
        return '/' + path;
    }

    function bukaModal(id) {
        const data = alatData[id];
        if (!data) return;

        modalGambar.src = gambarAlat(data.gambar);
        modalGambar.alt = data.nama || '';
        modalKategori.textContent = data.kategori || '';
        modalJudul.textContent = data.nama || '';
        modalAsal.textContent = data.asal || '';
        modalAsalDetail.textContent = data.asal || '';
        modalDeskripsi.textContent = data.deskripsi || '';
        modalCara.textContent = data.cara_memainkan || '';
        modalBahan.textContent = data.bahan || '';

        modal.hidden = false;
        document.body.classList.add('alat-modal-open');
        modal.querySelector('.alat-modal-close').focus();
    }

    function tutupModal() {
        modal.hidden = true;
        document.body.classList.remove('alat-modal-open');
    }

    document.querySelectorAll('[data-alat-id]').forEach(function (button) {
        button.addEventListener('click', function () {
            bukaModal(this.dataset.alatId);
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
