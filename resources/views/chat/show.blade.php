@extends('layouts.main')

@section('title', $percakapan->title.' | RANCAK AI')

@section('content')
<section class="mx-auto max-w-4xl">
    <a href="{{ route('chat.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke percakapan</a>
    <h1 class="mt-4 text-2xl font-bold">{{ $percakapan->title }}</h1>

    <div class="mt-6 grid gap-4">
        @forelse ($percakapan->messages as $message)
            <article class="max-w-3xl rounded-2xl p-4 {{ $message->role === 'user' ? 'ml-auto bg-emerald-100 dark:bg-emerald-950' : 'bg-white shadow-sm dark:bg-slate-900' }}">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-slate-400">{{ $message->role === 'user' ? 'Anda' : 'RANCAK AI' }}</p>
                <p class="mt-2 whitespace-pre-line leading-7">{{ $message->content }}</p>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-stone-300 p-5 text-stone-600 dark:border-slate-700 dark:text-slate-400">Belum ada pesan di percakapan ini.</p>
        @endforelse
    </div>

    <form action="{{ route('chat.kirim', $percakapan->id) }}" method="POST" class="mt-6 grid gap-3 rounded-2xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        <label for="pertanyaan" class="font-medium">Kirim pesan</label>
        <textarea id="pertanyaan" name="pertanyaan" rows="3" maxlength="500" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('pertanyaan') }}</textarea>
        @error('pertanyaan')
            <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
        @enderror
        <button type="submit" class="justify-self-start rounded-lg bg-emerald-700 px-5 py-2 font-semibold text-white hover:bg-emerald-800">Kirim</button>
    </form>
</section>
@endsection
