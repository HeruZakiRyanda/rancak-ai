
@extends('layouts.main')

@section('title', 'Beranda | RANCAK AI')

@section('content')

<section class="hero home-hero">
    <div class="hero-content">
        <h1>
            Rancak AI
        </h1>

        <h2>
            Asisten Cerdas untuk Mengenal, Memahami, dan
            <span>Melestarikan Budaya Minangkabau</span>
        </h2>

        <p>
            Jelajahi kekayaan budaya Minangkabau melalui teknologi AI
            yang interaktif, mudah, dan menyenangkan.
        </p>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('ensiklopedia.index') }}" class="btn-jelajah">
                Mulai Jelajah
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <p class="filosofi-script">Adat Basandi Syarak,<br>Syarak Basandi Kitabullah</p>
</section>

<section class="fitur-section home-features">
    <h2>Fitur Unggulan Kami</h2>
    <div class="fitur-container home-feature-grid">
        <a href="{{ route('ensiklopedia.index') }}" class="fitur-card">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            <h3>Ensiklopedia Minang</h3>
        </a>

        <a href="{{ route('peta.index') }}" class="fitur-card">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
            <h3>Peta Budaya</h3>
        </a>

        <a href="{{ route('kuis.index') }}" class="fitur-card">
            <i class="fa-solid fa-gamepad" aria-hidden="true"></i>
            <h3>Kuis Budaya</h3>
        </a>

        <a href="{{ route('event.index') }}" class="fitur-card">
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <h3>Event & Komunitas</h3>
        </a>

        <a href="{{ route('ai.index') }}" class="fitur-card">
            <i class="fa-solid fa-robot" aria-hidden="true"></i>
            <h3>AI Budaya Minang</h3>
        </a>
    </div>
</section>

@endsection
