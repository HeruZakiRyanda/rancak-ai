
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

@endsection
