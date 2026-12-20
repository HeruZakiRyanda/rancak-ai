
@extends('layouts.main')

@section('title', 'Beranda | RANCAK AI')

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="mb-4 inline-block text-xs font-extrabold tracking-[0.2em] text-amber-900">
            WARISAN BUDAYA MINANGKABAU
        </span>

        <h1>
            Mengenal Budaya Minangkabau,
            <span>Melestarikan Warisan Leluhur.</span>
        </h1>

        <p>
            Jelajahi kekayaan budaya Minangkabau melalui
            teknologi digital dan kecerdasan buatan.
            Pelajari sejarah, filosofi, bahasa, serta
            tradisi yang diwariskan dari generasi ke generasi.
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('ensiklopedia.index') }}" class="btn-jelajah">
                Mulai Jelajahi
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>

            <a href="{{ route('ai.index') }}" class="inline-flex items-center rounded-full border border-stone-600 px-6 py-3 font-semibold text-stone-800 transition hover:bg-white/70">
                Tanya RANCAK AI
            </a>
        </div>
    </div>

    <p class="filosofi-script">Alam Takambang Jadi Guru</p>
</section>

<section class="fitur-section">
    <h2>Temukan Kekayaan Budaya Minangkabau</h2>
    <div class="fitur-container grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('ensiklopedia.index') }}" class="fitur-card">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            <h3>Ensiklopedia Minang</h3>
            <p class="text-sm text-stone-600">Pelajari sejarah, rumah adat, pakaian, makanan, dan tradisi Minangkabau.</p>
        </a>

        <a href="{{ route('filosofi.index') }}" class="fitur-card">
            <i class="fa-solid fa-scroll" aria-hidden="true"></i>
            <h3>Filosofi Adat</h3>
            <p class="text-sm text-stone-600">Kenali nilai dan pandangan hidup masyarakat Minangkabau.</p>
        </a>

        <a href="{{ route('ai.index') }}" class="fitur-card">
            <i class="fa-solid fa-robot" aria-hidden="true"></i>
            <h3>Tanya RANCAK AI</h3>
            <p class="text-sm text-stone-600">Temukan informasi budaya melalui layanan tanya jawab berbasis AI.</p>
        </a>

        <a href="{{ route('bahasa.index') }}" class="fitur-card">
            <i class="fa-solid fa-language" aria-hidden="true"></i>
            <h3>Bahasa Minang AI</h3>
            <p class="text-sm text-stone-600">Pelajari dan kenali kosakata Bahasa Minangkabau.</p>
        </a>

        <a href="{{ route('kuis.index') }}" class="fitur-card">
            <i class="fa-solid fa-gamepad" aria-hidden="true"></i>
            <h3>Kuis Budaya</h3>
            <p class="text-sm text-stone-600">Uji pengetahuanmu tentang budaya Minangkabau.</p>
        </a>

        <a href="{{ route('cerita.index') }}" class="fitur-card">
            <i class="fa-solid fa-book" aria-hidden="true"></i>
            <h3>Cerita Minangkabau</h3>
            <p class="text-sm text-stone-600">Temukan cerita rakyat dan kisah yang diwariskan turun-temurun.</p>
        </a>
    </div>
</section>

<section class="inovasi-section" data-reveal>
    <div class="stat-strip">
        @foreach ($statistik as $stat)
            <div class="stat-item">
                <i class="fa-solid {{ $stat['ikon'] }}" aria-hidden="true"></i>
                <strong class="stat-number" data-count="{{ $stat['nilai'] }}">0</strong>
                <span>{{ $stat['label'] }}</span>
            </div>
        @endforeach
    </div>
</section>

<section class="inovasi-section" data-reveal>
    <div class="section-heading">
        <div>
            <span>JELAJAHI KOLEKSI</span>
            <h2>Dari Ensiklopedia Budaya</h2>
        </div>
        <a href="{{ route('ensiklopedia.index') }}" class="section-link">
            Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <div class="inovasi-grid-3">
        @forelse ($ensiklopediaPilihan as $item)
            <a href="{{ route('ensiklopedia.show', \Illuminate\Support\Str::slug($item->nama)) }}" class="inovasi-card">
                <div class="inovasi-card-img">
                    <img src="{{ asset($item->gambar ?: 'images/rumah-gadang.jpg') }}" alt="{{ $item->nama }}" loading="lazy">
                    <span>{{ $item->kategori ?: 'Budaya' }}</span>
                </div>
                <div class="inovasi-card-body">
                    <h3>{{ $item->nama }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</p>
                </div>
            </a>
        @empty
            <p class="inovasi-empty">Belum ada koleksi budaya yang tersedia.</p>
        @endforelse
    </div>
</section>

<section class="inovasi-section kearifan-grid" data-reveal>
    @if ($pepatah->isNotEmpty())
        <div class="pepatah-card" id="pepatahCard">
            <span class="kearifan-label">
                <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                PEPATAH MINANG
            </span>

            @foreach ($pepatah as $index => $p)
                <div class="pepatah-slide {{ $index === 0 ? 'active' : '' }}">
                    <h2>{{ $p->judul }}</h2>
                    <p>{{ $p->makna }}</p>
                    <a href="{{ route('filosofi.show', $p->id) }}">
                        Makna lengkap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @endforeach

            @if ($pepatah->count() > 1)
                <div class="pepatah-nav">
                    @foreach ($pepatah as $index => $p)
                        <button type="button" class="pepatah-dot {{ $index === 0 ? 'active' : '' }}" data-goto="{{ $index }}" aria-label="Pepatah {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    @if ($kataHariIni)
        <div class="kata-card">
            <span class="kearifan-label">
                <i class="fa-solid fa-language" aria-hidden="true"></i>
                KATA MINANG HARI INI
            </span>
            <div class="kata-pair">
                <strong>{{ $kataHariIni->minang }}</strong>
                <span>artinya {{ $kataHariIni->indonesia }}</span>
            </div>
            <em>{{ $kataHariIni->kategori ?: 'umum' }}</em>
            @if ($kataHariIni->contoh)
                <p class="kata-contoh">"{{ $kataHariIni->contoh }}"</p>
            @endif
            <a href="{{ route('bahasa.index') }}">
                Buka kamus lengkap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    @endif
</section>

<section class="cta-banner" data-reveal>
    <div>
        <span>UJI WAWASANMU</span>
        <h2>Sudah seberapa kenal kamu dengan budaya Minangkabau?</h2>
        <p>Jawab kuis singkat dan lihat skor pengetahuan budayamu.</p>
    </div>
    <div class="cta-actions">
        <a href="{{ route('kuis.index') }}" class="btn-jelajah">
            Mulai Kuis Budaya
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="{{ route('ai.index') }}" class="cta-secondary">Tanya RANCAK AI</a>
    </div>
</section>

@include('layouts.music-beranda')

@endsection
