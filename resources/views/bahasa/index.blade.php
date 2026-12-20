@extends('layouts.main')

@section('title', 'Kamus Bahasa Minang | RANCAK AI')

@section('content')
<section class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="text-3xl font-bold sm:text-4xl">Kamus Bahasa Minang</h1>
    <p class="mt-3 max-w-2xl text-stone-600 dark:text-slate-400">Cari arti kata dan terjemahkan frasa sederhana dari atau ke bahasa Minang.</p>

    <form action="{{ route('bahasa.terjemahkan') }}" method="POST" class="mt-6 grid gap-4 rounded-2xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 sm:grid-cols-[1fr_auto_auto]">
        @csrf
        <div class="grid gap-2">
            <label for="teks" class="text-sm font-medium">Teks yang ingin diterjemahkan</label>
            <input id="teks" name="teks" value="{{ old('teks') }}" maxlength="1000" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
            @error('teks')
                <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <div class="grid gap-2">
            <label for="arah" class="text-sm font-medium">Arah</label>
            <select id="arah" name="arah" class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950" @error('arah') aria-invalid="true" aria-describedby="arah-error" @enderror>
                <option value="id" @selected(old('arah', 'id') === 'id')>Indonesia ke Minang</option>
                <option value="minang" @selected(old('arah') === 'minang')>Minang ke Indonesia</option>
            </select>
            @error('arah')
                <p id="arah-error" class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="self-end rounded-lg bg-emerald-700 px-5 py-2 font-semibold text-white hover:bg-emerald-800">Terjemahkan</button>
    </form>

    <div class="mt-8 overflow-x-auto rounded-2xl border border-stone-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[32rem] text-left text-sm">
            <thead class="bg-stone-100 dark:bg-slate-800">
                <tr>
                    <th class="px-4 py-3 font-semibold">Indonesia</th>
                    <th class="px-4 py-3 font-semibold">Minang</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahasa as $item)
                    <tr class="border-t border-stone-200 dark:border-slate-800">
                        <td class="px-4 py-3"><a class="font-medium text-emerald-700 hover:underline dark:text-emerald-300" href="{{ route('bahasa.show', $item->id) }}">{{ $item->indonesia }}</a></td>
                        <td class="px-4 py-3">{{ $item->minang }}</td>
                        <td class="px-4 py-3">{{ $item->kategori ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-stone-600 dark:text-slate-400">Belum ada data kamus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
