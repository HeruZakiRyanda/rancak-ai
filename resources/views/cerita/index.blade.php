@extends('layouts.main')

@section('title', 'Cerita Minangkabau | RANCAK AI')

@section('content')
<section class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="text-3xl font-bold sm:text-4xl">Cerita Minangkabau</h1>
    <p class="mt-3 max-w-2xl text-stone-600 dark:text-slate-400">Kisah dan kaba yang diwariskan dari generasi ke generasi.</p>

    <div class="mt-8 grid gap-5 md:grid-cols-2">
        @forelse ($cerita as $item)
            <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                @if ($item->gambar)
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="h-52 w-full object-cover" loading="lazy">
                @endif
                <div class="grid gap-3 p-5">
                    <h2 class="text-xl font-semibold">{{ $item->judul }}</h2>
                    <p class="line-clamp-3 text-sm leading-6 text-stone-600 dark:text-slate-400">{{ $item->isi }}</p>
                    <a href="{{ route('cerita.show', $item->id) }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Baca cerita</a>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-stone-300 p-6 text-stone-600 dark:border-slate-700 dark:text-slate-400">Belum ada cerita yang tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
