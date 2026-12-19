@extends('layouts.main')

@section('title', 'Tentang RANCAK AI')

@section('content')
<section class="tentang-page">
    <header class="tentang-hero">
        <h1>Tentang RANCAK AI</h1>
        <p>RANCAK AI adalah ruang digital untuk mengenal dan mempelajari kekayaan budaya Minangkabau.</p>
    </header>

    <div class="tentang-content">
        <div class="tentang-image">
            <img src="{{ asset('images/rumah-gadang2.jpg') }}" alt="Rumah Gadang, salah satu warisan budaya Minangkabau">
        </div>
        <div class="tentang-description">
            <h2>Mengenal budaya, menjaga warisan</h2>
            <p>Platform ini menyajikan informasi tentang adat, bahasa, cerita, filosofi, dan berbagai unsur budaya Minangkabau dalam format yang mudah dijelajahi.</p>
            <p>Konten digital ini menjadi sarana belajar dan pengenalan. Untuk informasi adat yang berbeda menurut nagari atau komunitas, rujuk juga sumber dan pemangku adat setempat.</p>
        </div>
    </div>

    <div class="visi-misi">
        <article class="visi-card">
            <h2>Visi</h2>
            <p>Mendukung pelestarian budaya Minangkabau melalui akses pengetahuan digital yang mudah dijangkau.</p>
        </article>
        <article class="misi-card">
            <h2>Misi</h2>
            <p>Menyajikan materi budaya secara terstruktur, membantu pengunjung menjelajahi topik budaya, dan mendorong pembelajaran yang menghormati keragaman adat.</p>
        </article>
    </div>
</section>
@endsection