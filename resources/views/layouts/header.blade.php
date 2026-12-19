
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
            <a href="{{ route('ai.index') }}" class="dropdown-toggle">
                Fitur
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </a>
            <div class="dropdown-menu">
                <a href="{{ route('ai.index') }}"><i class="fa-solid fa-robot" aria-hidden="true"></i>Tanya RANCAK AI</a>
                <a href="{{ route('bahasa.index') }}"><i class="fa-solid fa-language" aria-hidden="true"></i>Bahasa Minang AI</a>
                <a href="{{ route('kuis.index') }}"><i class="fa-solid fa-gamepad" aria-hidden="true"></i>Kuis Budaya</a>
                <a href="{{ route('peta.index') }}"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>Peta Budaya</a>
                <a href="{{ route('event.index') }}"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Event Budaya</a>
            </div>
        </div>
    </nav>

    <div class="header-action">
        <a href="{{ route('login') }}" class="btn-masuk">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            Masuk
        </a>
    </div>
</header>
