@extends('layouts.main')

@section('title', $item->nama.' | Ensiklopedia Budaya | RANCAK AI')

@section('content')

@php
    $gambar = $item->gambar ?: 'images/rumah-gadang.jpg';
    $paragrafList = collect(preg_split('/\R{2,}/', trim((string) ($item->deskripsi ?? ''))))
        ->map(fn (string $paragraf): string => trim($paragraf))
        ->filter();
@endphp

<section class="detail-budaya-page">

    <div class="detail-breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="{{ route('ensiklopedia.index') }}">Ensiklopedia</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>{{ $item->nama }}</span>
    </div>

    <div class="detail-budaya-hero">

        <div class="detail-budaya-image">
            <img src="{{ asset($gambar) }}"
                 alt="{{ $item->nama }}">
        </div>

        <div class="detail-budaya-heading">
            <span class="detail-budaya-category">
                {{ $item->kategori ?: 'Budaya Minangkabau' }}
            </span>

            <h1>{{ $item->nama }}</h1>

            <p>
                Warisan budaya Minangkabau yang perlu dikenal
                dan dilestarikan oleh generasi penerus.
            </p>

            <div class="detail-budaya-location">
                <i class="fa-solid fa-location-dot"></i>
                Sumatera Barat
            </div>
        </div>

    </div>


    <div class="detail-budaya-layout">

        <article class="detail-budaya-content">

            <span class="detail-content-label">
                MENGENAL LEBIH DEKAT
            </span>

            <h2>Tentang {{ $item->nama }}</h2>

            @forelse ($paragrafList as $paragraf)
                <section class="detail-content-section">
                    <p>{{ $paragraf }}</p>
                </section>
            @empty
                <section class="detail-content-section">
                    <p>Belum ada deskripsi untuk budaya ini.</p>
                </section>
            @endforelse

            <a href="{{ route('ensiklopedia.index') }}"
               class="detail-back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Ensiklopedia
            </a>

        </article>


        <aside class="detail-budaya-sidebar">

            <div class="detail-sidebar-card">
                <i class="fa-solid fa-landmark"></i>
                <h3>Warisan Minangkabau</h3>
                <p>
                    Setiap warisan budaya memiliki cerita dan
                    nilai yang perlu dikenal serta dilestarikan.
                </p>
            </div>

            <div class="detail-sidebar-quote">
                <span>FILOSOFI MINANGKABAU</span>
                <p>Alam Takambang Jadi Guru</p>
                <small>Alam terkembang menjadi guru.</small>
            </div>

        </aside>

    </div>

    @if (($terkait ?? collect())->isNotEmpty())
        <section class="detail-terkait">
            <div class="section-heading">
                <div>
                    <span>BACA JUGA</span>
                    <h2>Budaya Terkait</h2>
                </div>
                <a href="{{ route('ensiklopedia.index') }}" class="section-link">
                    Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="inovasi-grid-3">
                @foreach ($terkait as $itemTerkait)
                    <a href="{{ route('ensiklopedia.show', \Illuminate\Support\Str::slug($itemTerkait->nama)) }}" class="inovasi-card">
                        <div class="inovasi-card-img">
                            <img src="{{ asset($itemTerkait->gambar ?: 'images/rumah-gadang.jpg') }}" alt="{{ $itemTerkait->nama }}" loading="lazy">
                            <span>{{ $itemTerkait->kategori ?: 'Budaya' }}</span>
                        </div>
                        <div class="inovasi-card-body">
                            <h3>{{ $itemTerkait->nama }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($itemTerkait->deskripsi, 110) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</section>

@endsection
