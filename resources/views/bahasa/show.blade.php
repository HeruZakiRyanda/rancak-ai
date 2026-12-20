@extends('layouts.main')

@section('title', $item->indonesia.' | Kamus Bahasa Minang')

@section('content')
<div class="px-6 py-10">
<article class="mx-auto max-w-2xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
    <a href="{{ route('bahasa.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke kamus</a>
    <h1 class="mt-6 text-3xl font-bold">{{ $item->indonesia }}</h1>
    <p class="mt-2 text-xl text-emerald-800 dark:text-emerald-300">{{ $item->minang }}</p>
    @if ($item->kategori)
        <p class="mt-4 text-sm text-stone-600 dark:text-slate-400">Kategori: {{ $item->kategori }}</p>
    @endif
    @if ($item->contoh)
        <div class="mt-6 rounded-xl bg-stone-100 p-4 dark:bg-slate-800">
            <h2 class="font-semibold">Contoh penggunaan</h2>
            <p class="mt-2 text-stone-700 dark:text-slate-300">{{ $item->contoh }}</p>
        </div>
    @endif
</article>
</div>
@endsection
