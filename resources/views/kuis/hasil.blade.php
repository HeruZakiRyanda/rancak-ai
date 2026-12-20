@extends('layouts.main')

@section('title', 'Hasil Kuis Budaya')

@section('content')
<section class="mx-auto max-w-3xl px-6 py-10">
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-center dark:border-emerald-900 dark:bg-emerald-950 sm:p-8">
        <p class="font-semibold text-emerald-800 dark:text-emerald-300">Kuis selesai</p>
        <h1 class="mt-2 text-3xl font-bold">Skor {{ $skor }}</h1>
        <p class="mt-2 text-stone-700 dark:text-slate-300">Jawaban benar: {{ $benar }} dari {{ $total }}</p>
        <form action="{{ route('kuis.ulang') }}" method="POST" class="mt-5">
            @csrf
            <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2 font-semibold text-white hover:bg-emerald-800">Ulangi kuis</button>
        </form>
    </div>

    <div class="mt-8 grid gap-4">
        <h2 class="text-xl font-semibold">Tinjau jawaban</h2>
        @forelse ($review as $index => $jawaban)
            <article class="rounded-xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-semibold {{ $jawaban['benar'] ? 'text-emerald-700 dark:text-emerald-300' : 'text-red-700 dark:text-red-300' }}">
                    Soal {{ $index + 1 }} - {{ $jawaban['benar'] ? 'Benar' : 'Belum tepat' }}
                </p>
                @if ($jawaban['soal'])
                    <h3 class="mt-2 font-semibold">{{ $jawaban['soal']->pertanyaan }}</h3>
                    <p class="mt-2 text-sm text-stone-600 dark:text-slate-400">Jawaban Anda: {{ strtoupper($jawaban['jawaban']) }}</p>
                    @if ($jawaban['soal']->pembahasan)
                        <p class="mt-2 text-sm leading-6">{{ $jawaban['soal']->pembahasan }}</p>
                    @endif
                @endif
            </article>
        @empty
            <p class="text-stone-600 dark:text-slate-400">Tidak ada jawaban untuk ditinjau.</p>
        @endforelse
    </div>
</section>
@endsection
