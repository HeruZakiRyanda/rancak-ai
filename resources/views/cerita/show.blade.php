@extends('layouts.main')

@section('title', $item->judul.' | Cerita Minangkabau')

@section('content')
<article class="mx-auto max-w-4xl px-6 py-10">
    <a href="{{ route('cerita.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke daftar cerita</a>
    @if ($item->gambar)
        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="mt-6 max-h-[28rem] w-full rounded-2xl object-cover">
    @endif
    <h1 class="mt-6 text-3xl font-bold sm:text-4xl">{{ $item->judul }}</h1>
    <div class="mt-6 whitespace-pre-line leading-8 text-stone-700 dark:text-slate-300">{{ $item->isi }}</div>
</article>
@endsection
