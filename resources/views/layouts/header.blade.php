
<header class="header">
    <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('images/rumah-gadang.svg') }}" alt="RANCAK AI">
        <div class="logo-text">
            <h2>RANCAK AI</h2>
            <p>MINANGKABAU CULTURAL PLATFORM</p>
        </div>
    </a>

    <nav class="navbar" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('ensiklopedia.index') }}" class="{{ request()->routeIs('ensiklopedia.*') ? 'active' : '' }}">Ensiklopedia</a>
        <a href="{{ route('filosofi.index') }}" class="{{ request()->routeIs('filosofi.*') ? 'active' : '' }}">Filosofi Adat</a>
        <a href="{{ route('cerita.index') }}" class="{{ request()->routeIs('cerita.*') ? 'active' : '' }}">Cerita</a>

        <div class="dropdown">
            <button type="button" class="dropdown-toggle" aria-expanded="false" aria-haspopup="true" aria-controls="fiturMenu">
                Fitur
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="dropdown-menu" id="fiturMenu">
                <a href="{{ route('ai.index') }}"><i class="fa-solid fa-robot" aria-hidden="true"></i>Tanya RANCAK AI</a>
                <a href="{{ route('bahasa.index') }}"><i class="fa-solid fa-language" aria-hidden="true"></i>Bahasa Minang AI</a>
                <a href="{{ route('kuis.index') }}"><i class="fa-solid fa-gamepad" aria-hidden="true"></i>Kuis Budaya</a>
                <a href="{{ route('peta.index') }}"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>Peta Budaya</a>
                <a href="{{ route('event.index') }}"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Event Budaya</a>
                <a href="{{ route('alat-musik.index') }}" class="{{ request()->routeIs('alat-musik.*') ? 'active' : '' }}"><i class="fa-solid fa-drum" aria-hidden="true"></i>Alat Musik Minangkabau</a>
            </div>
        </div>
    </nav>

    <form action="{{ route('cari') }}" method="GET" class="nav-search" role="search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" name="q" value="{{ request()->routeIs('cari') ? request('q') : '' }}" placeholder="Cari budaya..." aria-label="Cari budaya di RANCAK AI" maxlength="100">
        <button type="submit" aria-label="Cari">
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <div class="header-action">
        @auth
            <a href="{{ route('ai.index') }}" class="btn-masuk">
                <i class="fa-solid fa-robot" aria-hidden="true"></i>
                Tanya AI
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-masuk">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    Keluar
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-masuk">
                <i class="fa-regular fa-user" aria-hidden="true"></i>
                Masuk
            </a>
        @endauth
    </div>
</header>
