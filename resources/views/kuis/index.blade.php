@extends('layouts.main')

@section('title', 'Kuis Budaya Minangkabau')

@section('content')
<div class="px-6 py-10">
<section class="mx-auto max-w-2xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
    <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-300">Soal {{ $posisi }} dari {{ $total }}</p>
    <h1 class="mt-3 text-2xl font-bold">{{ $soal->pertanyaan }}</h1>

    @if ($errors->any())
        <p class="mt-4 text-sm text-red-700 dark:text-red-300" role="alert">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('kuis.cek') }}" method="POST" class="mt-6 grid gap-3">
        @csrf
        @foreach (['a' => $soal->pilihan_a, 'b' => $soal->pilihan_b, 'c' => $soal->pilihan_c, 'd' => $soal->pilihan_d] as $huruf => $pilihan)
            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-stone-200 p-4 hover:border-emerald-500 dark:border-slate-700">
                <input type="radio" name="jawaban" value="{{ $huruf }}" @checked(old('jawaban') === $huruf) required class="mt-1 accent-emerald-700">
                <span><span class="font-semibold uppercase">{{ $huruf }}.</span> {{ $pilihan }}</span>
            </label>
        @endforeach
        <button type="submit" class="mt-2 rounded-lg bg-emerald-700 px-5 py-3 font-semibold text-white hover:bg-emerald-800">Kirim jawaban</button>
    </form>
</section>
</div>
@endsection
