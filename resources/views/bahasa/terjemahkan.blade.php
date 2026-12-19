@extends('layouts.main')

@section('title', 'Hasil Terjemahan | RANCAK AI')

@section('content')
<section class="mx-auto max-w-3xl">
    <a href="{{ route('bahasa.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke kamus</a>
    <h1 class="mt-5 text-3xl font-bold">Hasil terjemahan</h1>
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-semibold text-stone-500 dark:text-slate-400">Teks asal</h2>
            <p class="mt-2 whitespace-pre-line text-lg">{{ $teks }}</p>
        </article>
        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 dark:border-emerald-900 dark:bg-emerald-950">
            <h2 class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">Hasil</h2>
            <p class="mt-2 whitespace-pre-line text-lg">{{ $hasil }}</p>
        </article>
    </div>
</section>
@endsection
