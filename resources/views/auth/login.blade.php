@extends('layouts.main')

@section('title', 'Masuk | RANCAK AI')

@section('content')
<div class="px-6 py-10">
<section class="mx-auto max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
    <h1 class="text-2xl font-bold">Masuk ke RANCAK AI</h1>
    <p class="mt-2 text-sm text-stone-600 dark:text-slate-400">Masuk untuk melanjutkan percakapan dan menjelajahi budaya Minangkabau.</p>

    @if ($errors->any())
        <div class="mt-5 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950 dark:text-red-200" role="alert">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="mt-6 grid gap-5">
        @csrf
        <div class="grid gap-2">
            <label for="email" class="text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <div class="grid gap-2">
            <label for="password" class="text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">
        </div>
        <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-3 font-semibold text-white hover:bg-emerald-800">Masuk</button>
    </form>

    <p class="mt-6 text-sm text-stone-600 dark:text-slate-400">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 underline dark:text-emerald-300">Daftar di sini</a>.
    </p>
</section>
</div>
@endsection
