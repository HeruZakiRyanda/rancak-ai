@extends('layouts.main')

@section('title', 'Chat RANCAK AI')

@section('content')
<section class="mx-auto max-w-4xl px-6 py-10">
    <h1 class="text-3xl font-bold">Tanya RANCAK AI</h1>
    <p class="mt-3 text-stone-600 dark:text-slate-400">Mulai percakapan tentang budaya dan tradisi Minangkabau.</p>

    <form action="{{ route('chat.store') }}" method="POST" class="mt-6 grid gap-3 rounded-2xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        <label for="pertanyaan" class="font-medium">Pertanyaan</label>
        <textarea id="pertanyaan" name="pertanyaan" rows="3" maxlength="500" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('pertanyaan', $q) }}</textarea>
        @error('pertanyaan')
            <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
        @enderror
        <button type="submit" class="justify-self-start rounded-lg bg-emerald-700 px-5 py-2 font-semibold text-white hover:bg-emerald-800">Mulai percakapan</button>
    </form>

    <div class="mt-8 grid gap-3">
        <h2 class="text-xl font-semibold">Percakapan sebelumnya</h2>
        @forelse ($percakapan as $item)
            <a href="{{ route('chat.show', $item->id) }}" class="rounded-xl border border-stone-200 bg-white p-4 hover:border-emerald-500 dark:border-slate-800 dark:bg-slate-900">
                <span class="font-medium">{{ $item->title }}</span>
                <span class="mt-1 block text-sm text-stone-500 dark:text-slate-400">{{ $item->updated_at?->diffForHumans() }}</span>
            </a>
        @empty
            <p class="rounded-xl border border-dashed border-stone-300 p-5 text-stone-600 dark:border-slate-700 dark:text-slate-400">Belum ada percakapan.</p>
        @endforelse
    </div>
</section>
@endsection
