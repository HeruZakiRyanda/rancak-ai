@extends('layouts.main')

@section('title', 'Hasil Terjemahan | RANCAK AI')

@section('content')

@php
    $kataCocok = $kataCocok ?? collect();
    $lainnya = $lainnya ?? collect();
    $keMinang = $arah === 'id';
    $asalLabel = $keMinang ? 'Indonesia' : 'Minang';
    $tujuanLabel = $keMinang ? 'Minang' : 'Indonesia';
@endphp

<div class="detail-budaya-page terjemah-page">

    <div class="detail-breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('bahasa.index') }}">Bahasa Minang AI</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span>Hasil Terjemahan</span>
    </div>

    <header class="terjemah-hero" data-reveal>
        <span class="detail-content-label">HASIL TERJEMAHAN</span>
        <h1>Hasil terjemahan</h1>
        <p>Terjemahan kata per kata dari kamus Bahasa Minang RANCAK AI.</p>
        <span class="terjemah-arah">
            <i class="fa-solid fa-arrow-right-arrow-left" aria-hidden="true"></i>
            {{ $asalLabel }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i> {{ $tujuanLabel }}
        </span>
    </header>

    <section class="terjemah-panel" data-reveal>
        <article class="terjemah-box">
            <span class="terjemah-box-label">
                <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                Teks asal &middot; {{ $asalLabel }}
            </span>
            <p class="terjemah-teks">{{ $teks }}</p>
        </article>

        <div class="terjemah-arrow" aria-hidden="true">
            <i class="fa-solid fa-arrow-right"></i>
        </div>

        <article class="terjemah-box terjemah-box-hasil">
            <span class="terjemah-box-label">
                <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>
                Hasil &middot; {{ $tujuanLabel }}
            </span>
            <p class="terjemah-teks" id="hasilTerjemahan">{{ $hasil }}</p>
            <button type="button" class="terjemah-copy" data-copy-target="hasilTerjemahan">
                <i class="fa-regular fa-copy" aria-hidden="true"></i>
                <span>Salin hasil</span>
            </button>
        </article>
    </section>

    <div class="terjemah-layout">
        <div class="terjemah-main">
            @if ($kataCocok->isNotEmpty())
                <section class="terjemah-block" data-reveal>
                    <div class="section-heading">
                        <div>
                            <span>KAMUS TERPAKAI</span>
                            <h2>Kata yang ditemukan</h2>
                        </div>
                    </div>

                    <div class="terjemah-kata-grid">
                        @foreach ($kataCocok as $kata)
                            <a href="{{ route('bahasa.show', $kata->id) }}" class="terjemah-kata">
                                <strong>{{ $kata->minang }}</strong>
                                <span>{{ $kata->indonesia }}</span>
                                @if ($kata->kategori)
                                    <em>{{ $kata->kategori }}</em>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </section>
            @else
                <section class="terjemah-block" data-reveal>
                    <div class="section-heading">
                        <div>
                            <span>KAMUS TERPAKAI</span>
                            <h2>Kata yang ditemukan</h2>
                        </div>
                    </div>

                    <p class="terjemah-kosong">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Tidak ada kata yang cocok dengan kamus, jadi teks ditampilkan apa adanya.
                        Coba gunakan kata yang lebih sederhana atau cek daftar kosakata di bawah.
                    </p>
                </section>
            @endif

            <section class="terjemah-form-card" data-reveal>
                <div class="section-heading">
                    <div>
                        <span>COBA LAGI</span>
                        <h2>Terjemahkan teks lain</h2>
                    </div>
                </div>

                <form action="{{ route('bahasa.terjemahkan') }}" method="POST" class="terjemah-form">
                    @csrf
                    <div class="terjemah-field terjemah-field-teks">
                        <label for="teks">Teks yang ingin diterjemahkan</label>
                        <textarea id="teks" name="teks" rows="2" maxlength="1000" required>{{ old('teks', $teks) }}</textarea>
                        @error('teks')
                            <p class="terjemah-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="terjemah-field">
                        <label for="arah">Arah</label>
                        <select id="arah" name="arah">
                            <option value="id" @selected($arah === 'id')>Indonesia ke Minang</option>
                            <option value="minang" @selected($arah === 'minang')>Minang ke Indonesia</option>
                        </select>
                        @error('arah')
                            <p class="terjemah-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-jelajah">
                        Terjemahkan
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            </section>
        </div>

        <aside class="terjemah-side">
            <div class="terjemah-tip">
                <span class="kearifan-label">
                    <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                    TIPS
                </span>
                <h3>Cara kerja terjemahan</h3>
                <ul>
                    <li>Kamus mencocokkan kata atau frasa yang ada di database.</li>
                    <li>Frasa panjang seperti "apa kabar" didahulukan sebelum kata tunggal.</li>
                    <li>Kata yang tidak ada di kamus dibiarkan seperti teks aslinya.</li>
                </ul>
                <a href="{{ route('ai.index') }}">
                    Tanya RANCAK AI untuk kalimat panjang
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </aside>
    </div>

    @if ($lainnya->isNotEmpty())
        <section class="detail-terkait terjemah-block" data-reveal>
            <div class="section-heading">
                <div>
                    <span>JELAJAHI KAMUS</span>
                    <h2>Kosakata Minang lainnya</h2>
                </div>
                <a href="{{ route('bahasa.index') }}" class="section-link">
                    Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="terjemah-kata-grid">
                @foreach ($lainnya as $kata)
                    <a href="{{ route('bahasa.show', $kata->id) }}" class="terjemah-kata">
                        <strong>{{ $kata->minang }}</strong>
                        <span>{{ $kata->indonesia }}</span>
                        @if ($kata->kategori)
                            <em>{{ $kata->kategori }}</em>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>

<section class="cta-banner" data-reveal>
    <div>
        <span>BUTUH KALIMAT LENGKAP?</span>
        <h2>Terjemahkan kalimat panjang dengan RANCAK AI</h2>
        <p>Tanyakan arti kata, kalimat, atau makna pepatah Minang langsung ke asisten budaya.</p>
    </div>
    <div class="cta-actions">
        <a href="{{ route('ai.index') }}" class="btn-jelajah">
            Tanya RANCAK AI
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="{{ route('bahasa.index') }}" class="cta-secondary">Kembali ke kamus</a>
    </div>
</section>

@endsection
