
<header class="header reference-header">
    <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('images/rumah-gadang.svg') }}" alt="RANCAK AI">
        <div class="logo-text">
            <h2>RANCAK AI</h2>
            <p>Budaya Minangkabau, Lebih Dekat</p>
        </div>
    </a>

    <nav class="navbar" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <div class="dropdown">
            <a href="{{ route('ensiklopedia.index') }}"
               class="dropdown-toggle {{ request()->routeIs('ensiklopedia.*', 'filosofi.*', 'cerita.*', 'kuis.*', 'bahasa.*', 'ai.index', 'peta.index', 'event.index') ? 'active' : '' }}">
                Fitur
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </a>
            <div class="dropdown-menu">
                <a href="{{ route('ensiklopedia.index') }}"><i class="fa-solid fa-book-open" aria-hidden="true"></i>Ensiklopedia Minang</a>
                <a href="{{ route('peta.index') }}"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>Peta Budaya</a>
                <a href="{{ route('kuis.index') }}"><i class="fa-solid fa-gamepad" aria-hidden="true"></i>Kuis Budaya</a>
                <a href="{{ route('event.index') }}"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Event & Komunitas</a>
                <a href="{{ route('ai.index') }}"><i class="fa-solid fa-robot" aria-hidden="true"></i>Tanya RANCAK AI</a>
                <a href="{{ route('bahasa.index') }}"><i class="fa-solid fa-language" aria-hidden="true"></i>Bahasa Minang AI</a>
                <a href="{{ route('filosofi.index') }}"><i class="fa-solid fa-scroll" aria-hidden="true"></i>Filosofi Adat</a>
                <a href="{{ route('cerita.index') }}"><i class="fa-solid fa-book" aria-hidden="true"></i>Cerita Minangkabau</a>
            </div>
        </div>

        <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
        <a href="{{ route('bantuan') }}" class="{{ request()->routeIs('bantuan') ? 'active' : '' }}">Bantuan</a>
    </nav>

    <div class="header-action">
        <a href="{{ route('ensiklopedia.index') }}" class="header-search" aria-label="Cari budaya" title="Cari budaya">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        </a>
        <a href="{{ route('login') }}" class="header-profile" aria-label="Masuk ke akun" title="Masuk">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
        </a>
    </div>
</header>
