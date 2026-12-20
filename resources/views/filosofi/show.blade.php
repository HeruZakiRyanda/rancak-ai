@extends('layouts.main')

@section('title', $item->judul.' | Filosofi Adat')

@section('content')
<div class="filosofi-detail-stage">
    <div class="filosofi-mascot filosofi-mascot--left" aria-hidden="true">
        @include('filosofi.mascot')
    </div>

    <div class="filosofi-mascot filosofi-mascot--right" aria-hidden="true">
        @include('filosofi.mascot')
    </div>

    <div class="px-6 py-10">
<article class="mx-auto max-w-4xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
    <a href="{{ route('filosofi.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke filosofi adat</a>
    @if ($item->gambar)
        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="mt-6 max-h-96 w-full rounded-xl object-cover">
    @endif
    <h1 class="mt-6 text-3xl font-bold">{{ $item->judul }}</h1>
    @if ($item->kategori)
        <p class="mt-2 text-sm font-medium text-emerald-700 dark:text-emerald-300">{{ $item->kategori }}</p>
    @endif
    <p class="mt-6 text-lg font-medium leading-8">{{ $item->makna }}</p>
    @if ($item->deskripsi)
        <div class="mt-4 whitespace-pre-line leading-8 text-stone-600 dark:text-slate-400">{{ $item->deskripsi }}</div>
    @endif
</article>
    </div>
</div>
@endsection
