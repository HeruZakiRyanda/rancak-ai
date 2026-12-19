@extends('layouts.main')

@section('title', 'Kuis Budaya Minangkabau')

@section('content')
@php
    $progressPercent = $total > 0 ? (int) round(($posisi / $total) * 100) : 0;
@endphp

<section class="kuis-page quiz-page">
    <header class="quiz-page-heading">
        <span class="quiz-heading-icon" aria-hidden="true"><i class="fa-solid fa-gamepad"></i></span>
        <div>
            <p class="catalog-eyebrow">UJI PENGETAHUANMU</p>
            <h1>Kuis Budaya</h1>
            <p>Uji pengetahuanmu tentang budaya Minangkabau!</p>
        </div>
    </header>

    <div class="quiz-card">
        <div class="quiz-progress-meta">
            <span>Soal {{ $posisi }} dari {{ $total }}</span>
            <span>{{ $progressPercent }}%</span>
        </div>
        <div class="quiz-progress" role="progressbar" aria-label="Progres kuis" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
            <span style="width: {{ $progressPercent }}%"></span>
        </div>

        <h2>{{ $soal->pertanyaan }}</h2>

    @if ($errors->any())
        <p class="kuis-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('kuis.cek') }}" method="POST" class="quiz-form">
        @csrf
        @foreach (['a' => $soal->pilihan_a, 'b' => $soal->pilihan_b, 'c' => $soal->pilihan_c, 'd' => $soal->pilihan_d] as $huruf => $pilihan)
            <label class="answer-option">
                <input type="radio" name="jawaban" value="{{ $huruf }}" @checked(old('jawaban') === $huruf) required>
                <span class="answer-option-copy"><span class="answer-option-letter">{{ strtoupper($huruf) }}</span>{{ $pilihan }}</span>
            </label>
        @endforeach
        <div class="quiz-navigation">
            <a href="{{ route('home') }}" class="quiz-back-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Beranda</a>
            <button type="submit" class="quiz-submit-button">Kirim jawaban <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </div>
    </form>
    </div>
</section>
@endsection
