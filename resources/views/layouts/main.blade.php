
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'RANCAK AI | Budaya Minangkabau')
    </title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        @layer theme, base, legacy, components, utilities;
        @import url("{{ asset('css/rancak.css') }}") layer(legacy);
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body>

    <div id="scrollProgress" aria-hidden="true"></div>

    <!-- HEADER -->
    @include('layouts.header')

    <!-- SLOGAN -->
    @include('layouts.slogan')


    <!-- MAIN CONTENT -->
    <main class="min-h-[60vh]">

        @yield('content')

    </main>


    <!-- FOOTER -->
    <footer class="bg-stone-950 text-stone-100">
        <div class="batik-strip" aria-hidden="true"></div>

        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-12 md:grid-cols-3">
            <div class="grid content-start gap-3">
                <h2 class="flex items-center gap-3 text-xl font-bold">
                    <i class="fa-solid fa-landmark"></i>
                    RANCAK AI
                </h2>

                <p class="max-w-sm text-sm leading-7 text-stone-300">
                    Platform digital untuk mengenal, mempelajari,
                    dan melestarikan budaya Minangkabau.
                </p>
            </div>

            <div class="grid content-start gap-3">
                <h3 class="font-semibold text-amber-300">Jelajahi</h3>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('ensiklopedia.index') }}">Ensiklopedia</a>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('filosofi.index') }}">Filosofi Adat</a>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('cerita.index') }}">Cerita Minangkabau</a>
            </div>

            <div class="grid content-start gap-3">
                <h3 class="font-semibold text-amber-300">Fitur</h3>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('ai.index') }}">Tanya RANCAK AI</a>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('kuis.index') }}">Kuis Budaya</a>
                <a class="text-sm text-stone-300 hover:text-white" href="{{ route('bahasa.index') }}">Bahasa Minang AI</a>
            </div>
        </div>

        <div class="border-t border-stone-800 px-6 py-5 text-center text-xs text-stone-400">
            <p>
                © {{ date('Y') }} RANCAK AI.
                Melestarikan Warisan Budaya Minangkabau.
            </p>
        </div>
    </footer>

    <button type="button" id="backToTop" aria-label="Kembali ke atas">
        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
    </button>

    @include('layouts.welcome')

    <script src="{{ asset('js/rancak-inovasi.js') }}" defer></script>

    @stack('scripts')

</body>
</html>
