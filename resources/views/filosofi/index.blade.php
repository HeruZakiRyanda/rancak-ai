@extends('layouts.main')

@section('title', 'Filosofi Adat | RANCAK AI')

@section('content')
<section class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="text-3xl font-bold sm:text-4xl">Filosofi Adat Minangkabau</h1>
    <p class="mt-3 max-w-2xl text-stone-600 dark:text-slate-400">Mengenal nilai, pandangan hidup, dan kearifan lokal masyarakat Minangkabau.</p>

    <div class="mt-8 grid gap-5 md:grid-cols-2">
        @forelse ($filosofi as $item)
            <article class="flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                @if ($item->gambar)
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="h-48 w-full object-cover" loading="lazy">
                @endif
                <div class="flex flex-1 flex-col gap-3 p-5">
                    @if ($item->kategori)
                        <span class="w-fit rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">{{ $item->kategori }}</span>
                    @endif
                    <h2 class="text-xl font-semibold">{{ $item->judul }}</h2>
                    <p class="text-sm leading-6 text-stone-600 dark:text-slate-400">{{ $item->makna }}</p>
                    <a href="{{ route('filosofi.show', $item->id) }}" class="mt-auto font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Baca filosofi</a>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-stone-300 p-6 text-stone-600 dark:border-slate-700 dark:text-slate-400">Belum ada filosofi yang tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
