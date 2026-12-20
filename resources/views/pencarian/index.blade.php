@extends('layouts.main')

@section('title', $q !== '' ? 'Hasil Pencarian "'.$q.'" | RANCAK AI' : 'Cari Budaya | RANCAK AI')

@section('content')
<section class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="text-3xl font-bold sm:text-4xl">Cari Budaya Minangkabau</h1>
    <p class="mt-3 max-w-2xl text-stone-600 dark:text-slate-400">Telusuri ensiklopedia, cerita, filosofi adat, dan kamus bahasa Minang dalam satu pencarian.</p>

    <form action="{{ route('cari') }}" method="GET" class="mt-6 flex max-w-2xl gap-2" role="search">
        <input type="search" name="q" value="{{ $q }}" placeholder="Contoh: rumah gadang, randai, onde mande..." maxlength="100" aria-label="Kata kunci pencarian" class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 dark:border-slate-700 dark:bg-slate-950">
        <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-3 font-semibold text-white hover:bg-emerald-800">Cari</button>
    </form>

    @if ($q === '')
        <p class="mt-8 rounded-xl border border-dashed border-stone-300 p-6 text-stone-600 dark:border-slate-700 dark:text-slate-400">Masukkan kata kunci untuk mulai mencari.</p>
    @else
        @php
            $total = collect($hasil)->sum(fn ($items) => $items->count());
        @endphp

        <p class="mt-8 text-sm text-stone-600 dark:text-slate-400">
            Ditemukan <span class="font-semibold text-stone-900 dark:text-stone-100">{{ $total }}</span> hasil untuk <span class="font-semibold text-stone-900 dark:text-stone-100">"{{ $q }}"</span>.
        </p>

        @if ($total === 0)
            <p class="mt-4 rounded-xl border border-dashed border-stone-300 p-6 text-stone-600 dark:border-slate-700 dark:text-slate-400">Tidak ada hasil yang cocok. Coba gunakan kata kunci lain.</p>
        @endif

        <div class="mt-8 grid gap-10">
            @if ($hasil['ensiklopedia']->isNotEmpty())
                <div>
                    <h2 class="text-xl font-semibold">Ensiklopedia <span class="text-sm font-normal text-stone-500">({{ $hasil['ensiklopedia']->count() }})</span></h2>
                    <div class="mt-4 grid gap-3">
                        @foreach ($hasil['ensiklopedia'] as $item)
                            <a href="{{ route('ensiklopedia.show', \Illuminate\Support\Str::slug($item->nama)) }}" class="rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-slate-800 dark:bg-slate-900">
                                <span class="font-semibold">{{ $item->nama }}</span>
                                <span class="mt-1 block text-sm text-stone-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($item->deskripsi, 160) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasil['cerita']->isNotEmpty())
                <div>
                    <h2 class="text-xl font-semibold">Cerita <span class="text-sm font-normal text-stone-500">({{ $hasil['cerita']->count() }})</span></h2>
                    <div class="mt-4 grid gap-3">
                        @foreach ($hasil['cerita'] as $item)
                            <a href="{{ route('cerita.show', $item->id) }}" class="rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-slate-800 dark:bg-slate-900">
                                <span class="font-semibold">{{ $item->judul }}</span>
                                <span class="mt-1 block text-sm text-stone-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($item->isi, 160) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasil['filosofi']->isNotEmpty())
                <div>
                    <h2 class="text-xl font-semibold">Filosofi Adat <span class="text-sm font-normal text-stone-500">({{ $hasil['filosofi']->count() }})</span></h2>
                    <div class="mt-4 grid gap-3">
                        @foreach ($hasil['filosofi'] as $item)
                            <a href="{{ route('filosofi.show', $item->id) }}" class="rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-slate-800 dark:bg-slate-900">
                                <span class="font-semibold">{{ $item->judul }}</span>
                                <span class="mt-1 block text-sm text-stone-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($item->makna, 160) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasil['bahasa']->isNotEmpty())
                <div>
                    <h2 class="text-xl font-semibold">Bahasa Minang <span class="text-sm font-normal text-stone-500">({{ $hasil['bahasa']->count() }})</span></h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($hasil['bahasa'] as $item)
                            <a href="{{ route('bahasa.show', $item->id) }}" class="rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-slate-800 dark:bg-slate-900">
                                <span class="font-semibold">{{ $item->indonesia }} &harr; {{ $item->minang }}</span>
                                <span class="mt-1 block text-sm text-stone-600 dark:text-slate-400">Kategori: {{ $item->kategori ?: 'umum' }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</section>
@endsection
