@extends('layouts.main')

@section('title', 'Dashboard Tamu | RANCAK AI')

@section('content')

<div class="tamu-hero-stage">
    <a href="{{ route('login') }}" class="tamu-mascot tamu-mascot--left" aria-label="Masuak lah sabanta">
        <span class="tamu-mascot-bubble">Masuak lah sabanta</span>
        <svg class="tamu-mascot-svg" viewBox="48 30 170 245" aria-hidden="true">
            <g class="ondeh-boy">
                <path d="M124 198 L172 198 L176 250 L152 250 L148 222 L144 250 L120 250 Z" fill="#7f6f65"/>
                <ellipse cx="133" cy="256" rx="15" ry="8" fill="#6d1a22"/>
                <ellipse cx="163" cy="256" rx="15" ry="8" fill="#6d1a22"/>

                <path d="M116 138 Q146 128 178 138 L184 206 Q148 216 110 206 Z" fill="#7a1f28"/>
                <path d="M136 136 L148 162 L160 136 Z" fill="#b9aaa0"/>
                <path d="M138 138 Q130 170 126 204" stroke="#d9b98c" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
                <path d="M158 138 Q166 170 170 204" stroke="#d9b98c" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
                <path d="M112 198 Q148 208 184 198" stroke="#d9b98c" stroke-width="5" fill="none" stroke-linecap="round"/>
                <circle cx="122" cy="184" r="2.2" fill="#e4c48f"/>
                <circle cx="174" cy="184" r="2.2" fill="#e4c48f"/>
                <circle cx="148" cy="188" r="2.2" fill="#e4c48f"/>

                <path d="M170 144 Q196 168 206 194 L196 204 Q180 176 162 158 Z" fill="#7a1f28"/>

                <g class="ondeh-arm ondeh-arm--boy">
                    <path d="M122 146 Q88 150 70 132 Q62 142 74 156 Q96 178 124 170 Z" fill="#7a1f28"/>
                    <path d="M80 140 Q74 148 78 156" stroke="#d9b98c" stroke-width="3" fill="none" stroke-linecap="round"/>
                    <circle cx="66" cy="130" r="9.5" fill="#f9d9bd"/>
                </g>

                <g class="ondeh-head ondeh-head--boy">
                    <rect x="138" y="122" width="20" height="16" rx="6" fill="#f1c6a4"/>
                    <circle cx="115" cy="102" r="6" fill="#f4c9a4"/>
                    <circle cx="181" cy="102" r="6" fill="#f4c9a4"/>
                    <circle cx="148" cy="100" r="32" fill="#f9d9bd"/>
                    <path d="M116 96 Q120 70 148 68 Q176 70 180 96 Q164 84 148 84 Q132 84 116 96 Z" fill="#2b1512"/>
                    <path d="M112 78 Q110 42 148 40 Q186 42 184 78 Q148 66 112 78 Z" fill="#b9b0a5"/>
                    <path d="M116 66 Q148 56 180 66 M114 54 Q148 45 182 54 M122 44 Q148 37 174 44" stroke="#8f877e" stroke-width="2" fill="none" stroke-linecap="round"/>
                    <path d="M134 102 Q138 97 142 102" stroke="#4a2a1e" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <path d="M154 102 Q158 97 162 102" stroke="#4a2a1e" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <path d="M141 114 Q148 122 155 114" stroke="#9c2f2f" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <circle cx="129" cy="111" r="5" fill="#f29a8f" opacity="0.65"/>
                    <circle cx="167" cy="111" r="5" fill="#f29a8f" opacity="0.65"/>
                </g>
            </g>
        </svg>
    </a>

    <a href="{{ route('login') }}" class="tamu-mascot tamu-mascot--right" aria-label="Ondeh mandeh singgah lah sabanta">
        <span class="tamu-mascot-bubble">Ondeh mandeh singgah lah sabanta</span>
        <svg class="tamu-mascot-svg" viewBox="218 14 172 256" aria-hidden="true">
            <g class="ondeh-girl">
                <path d="M252 196 Q286 186 320 196 L332 250 Q286 262 240 250 Z" fill="#7f6f65"/>
                <path d="M250 194 L286 206 L322 194 L332 224 L324 244 L286 230 L248 244 L240 224 Z" fill="#7a1f28"/>
                <path d="M244 242 L286 228 L328 242" stroke="#d9b98c" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <ellipse cx="272" cy="256" rx="13" ry="7" fill="#6d1a22"/>
                <ellipse cx="300" cy="256" rx="13" ry="7" fill="#6d1a22"/>

                <path d="M254 138 Q286 128 318 138 L326 200 Q286 210 246 200 Z" fill="#7a1f28"/>
                <path d="M274 136 L286 162 L298 136 Z" fill="#b9aaa0"/>
                <path d="M274 138 Q268 170 266 200" stroke="#d9b98c" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
                <path d="M298 138 Q304 170 306 200" stroke="#d9b98c" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
                <path d="M286 162 L286 204" stroke="#d9b98c" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
                <path d="M248 198 Q286 208 324 198" stroke="#d9b98c" stroke-width="5" fill="none" stroke-linecap="round"/>
                <circle cx="258" cy="184" r="2.2" fill="#e4c48f"/>
                <circle cx="314" cy="184" r="2.2" fill="#e4c48f"/>

                <path d="M262 144 Q236 168 226 194 L236 204 Q252 176 270 158 Z" fill="#7a1f28"/>

                <g class="ondeh-arm ondeh-arm--girl">
                    <path d="M312 146 Q346 150 364 132 Q372 142 360 156 Q338 178 310 170 Z" fill="#7a1f28"/>
                    <path d="M354 140 Q360 148 356 156" stroke="#d9b98c" stroke-width="3" fill="none" stroke-linecap="round"/>
                    <circle cx="368" cy="130" r="9.5" fill="#f9d9bd"/>
                </g>

                <g class="ondeh-head ondeh-head--girl">
                    <rect x="276" y="124" width="20" height="14" rx="6" fill="#f1c6a4"/>

                    <path d="M256 94 Q248 116 250 138 L264 134 Q260 112 266 94 Z" fill="#e8c37a"/>
                    <path d="M316 94 Q324 116 322 138 L308 134 Q312 112 306 94 Z" fill="#e8c37a"/>
                    <circle cx="253" cy="140" r="4" fill="#d9b98c"/>
                    <circle cx="319" cy="140" r="4" fill="#d9b98c"/>

                    <circle cx="286" cy="30" r="9" fill="#d9b98c" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="276" cy="46" r="8.5" fill="#e6c998" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="286" cy="44" r="9.5" fill="#d9b98c" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="296" cy="46" r="8.5" fill="#e6c998" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="265" cy="62" r="8" fill="#e6c998" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="278" cy="60" r="8.5" fill="#d9b98c" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="294" cy="60" r="8.5" fill="#d9b98c" stroke="#ad824b" stroke-width="1.5"/>
                    <circle cx="307" cy="62" r="8" fill="#e6c998" stroke="#ad824b" stroke-width="1.5"/>
                    <path d="M254 86 Q286 60 318 86 Q286 74 254 86 Z" fill="#c9a46b"/>

                    <circle cx="286" cy="104" r="30" fill="#f9d9bd"/>
                    <path d="M258 100 Q262 76 286 74 Q310 76 314 100 Q300 88 286 88 Q272 88 258 100 Z" fill="#2b1512"/>
                    <path d="M272 106 Q276 101 280 106" stroke="#4a2a1e" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <path d="M292 106 Q296 101 300 106" stroke="#4a2a1e" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <path d="M280 118 Q286 125 292 118" stroke="#9c2f2f" stroke-width="2.6" fill="none" stroke-linecap="round"/>
                    <circle cx="268" cy="114" r="5" fill="#f29a8f" opacity="0.65"/>
                    <circle cx="304" cy="114" r="5" fill="#f29a8f" opacity="0.65"/>
                </g>
            </g>
        </svg>
    </a>

<section class="tamu-hero" data-reveal>
    <div class="tamu-hero-content">
        <span class="tamu-badge">
            <i class="fa-solid fa-landmark" aria-hidden="true"></i>
            DASHBOARD TAMU
        </span>

        <h1>
            Kenali Budaya <span>Minangkabau</span> Lebih Dekat
        </h1>

        <p>
            Selamat datang di RANCAK AI. Jelajahi ensiklopedia, filosofi adat,
            cerita rakyat, dan kamus Bahasa Minang secara gratis. Masuk untuk
            membuka asisten AI dan menyimpan riwayat belajarmu.
        </p>

        <div class="tamu-hero-actions">
            <a href="{{ route('login') }}" class="btn-jelajah">
                Masuk
                <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
            </a>
            <a href="{{ route('register') }}" class="tamu-outline">Daftar Akun</a>
        </div>

        <div class="tamu-hero-note">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            Konten budaya terbuka untuk umum &middot; Tanya RANCAK AI khusus member
        </div>
    </div>

    <div class="tamu-preview">
        <div class="tamu-preview-head">
            <span class="tamu-preview-avatar">
                <i class="fa-solid fa-robot" aria-hidden="true"></i>
            </span>
            <div>
                <strong>Tanya RANCAK AI</strong>
                <span>Asisten Budaya Minangkabau</span>
            </div>
            <em><i class="fa-solid fa-lock" aria-hidden="true"></i> Perlu masuk</em>
        </div>

        <div class="tamu-preview-chat">
            <p class="tamu-bubble tamu-bubble-user">
                Kenapa dalam adat Minangkabau garis keturunan mengikuti ibu?
            </p>
            <div class="tamu-bubble tamu-bubble-bot">
                <span>RANCAK AI</span>
                <p>Masyarakat Minangkabau menganut sistem matrilineal. Garis keturunan...</p>
                <div class="tamu-bubble-lock">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    Masuk untuk melihat jawaban lengkap
                </div>
            </div>
        </div>

        <a href="{{ route('login') }}" class="tamu-preview-cta">
            Masuk untuk mencoba
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>
</div>

<section class="inovasi-section" data-reveal>
    <div class="stat-strip">
        @foreach ($statistik as $stat)
            <div class="stat-item">
                <i class="fa-solid {{ $stat['ikon'] }}" aria-hidden="true"></i>
                <strong class="stat-number" data-count="{{ $stat['nilai'] }}">0</strong>
                <span>{{ $stat['label'] }}</span>
            </div>
        @endforeach
    </div>
</section>

<section class="inovasi-section" data-reveal>
    <div class="section-heading">
        <div>
            <span>RINGKASAN FITUR</span>
            <h2>Semua yang bisa kamu jelajahi</h2>
        </div>
    </div>

    <div class="tamu-fitur-grid">
        <a href="{{ route('ensiklopedia.index') }}" class="fitur-card tamu-fitur-card">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            <h3>Ensiklopedia Minang</h3>
            <p>Rumah adat, pakaian, makanan, dan tradisi Minangkabau.</p>
        </a>

        <a href="{{ route('filosofi.index') }}" class="fitur-card tamu-fitur-card">
            <i class="fa-solid fa-scroll" aria-hidden="true"></i>
            <h3>Filosofi Adat</h3>
            <p>Pepatah dan pandangan hidup masyarakat Minangkabau.</p>
        </a>

        <a href="{{ route('cerita.index') }}" class="fitur-card tamu-fitur-card">
            <i class="fa-solid fa-book" aria-hidden="true"></i>
            <h3>Cerita Minangkabau</h3>
            <p>Cerita rakyat yang diwariskan turun-temurun.</p>
        </a>

        <a href="{{ route('bahasa.index') }}" class="fitur-card tamu-fitur-card">
            <i class="fa-solid fa-language" aria-hidden="true"></i>
            <h3>Bahasa Minang AI</h3>
            <p>Kamus dan penerjemah sederhana Indonesia &harr; Minang.</p>
        </a>

        <a href="{{ route('kuis.index') }}" class="fitur-card tamu-fitur-card">
            <i class="fa-solid fa-gamepad" aria-hidden="true"></i>
            <h3>Kuis Budaya</h3>
            <p>Uji pengetahuanmu tentang budaya Minangkabau.</p>
        </a>

        <a href="{{ route('login') }}" class="fitur-card tamu-fitur-card tamu-fitur-locked">
            <span class="fitur-tag">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                Perlu masuk
            </span>
            <i class="fa-solid fa-robot" aria-hidden="true"></i>
            <h3>Tanya RANCAK AI</h3>
            <p>Tanya jawab seputar budaya Minangkabau bersama asisten AI.</p>
        </a>
    </div>
</section>

<section class="inovasi-section" data-reveal>
    <div class="section-heading">
        <div>
            <span>JELAJAHI KOLEKSI</span>
            <h2>Dari Ensiklopedia Budaya</h2>
        </div>
        <a href="{{ route('ensiklopedia.index') }}" class="section-link">
            Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <div class="inovasi-grid-3">
        @forelse ($ensiklopediaPilihan as $item)
            <a href="{{ route('ensiklopedia.show', \Illuminate\Support\Str::slug($item->nama)) }}" class="inovasi-card">
                <div class="inovasi-card-img">
                    <img src="{{ asset($item->gambar ?: 'images/rumah-gadang.jpg') }}" alt="{{ $item->nama }}" loading="lazy">
                    <span>{{ $item->kategori ?: 'Budaya' }}</span>
                </div>
                <div class="inovasi-card-body">
                    <h3>{{ $item->nama }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</p>
                </div>
            </a>
        @empty
            <p class="inovasi-empty">Belum ada koleksi budaya yang tersedia.</p>
        @endforelse
    </div>
</section>

<section class="cta-banner" data-reveal>
    <div>
        <span>BUKA PENGALAMAN LENGKAP</span>
        <h2>Masuk untuk membuka Tanya RANCAK AI dan riwayat belajar</h2>
        <p>Simpan percakapan dengan asisten budaya dan lanjutkan menjelajah kapan saja.</p>
    </div>
    <div class="cta-actions">
        <a href="{{ route('login') }}" class="btn-jelajah">
            Masuk
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="{{ route('register') }}" class="cta-secondary">Daftar Akun</a>
    </div>
</section>

@include('layouts.music-beranda')

@endsection
