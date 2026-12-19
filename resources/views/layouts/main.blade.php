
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

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

    <!-- HEADER -->
    @include('layouts.header')


    <!-- MAIN CONTENT -->
    <main class="site-main min-h-[60vh]">

        @yield('content')

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="site-footer-grid">
            <div class="grid content-start gap-3">
                <h2 class="flex items-center gap-3 text-xl font-bold">
                    <i class="fa-solid fa-landmark"></i>
                    RANCAK AI
                </h2>

                <p class="max-w-sm text-sm leading-7">
                    Platform digital untuk mengenal, mempelajari,
                    dan melestarikan budaya Minangkabau.
                </p>
            </div>

            <div class="grid content-start gap-3">
                <h3 class="font-semibold">Jelajahi</h3>
                <a class="text-sm" href="{{ route('ensiklopedia.index') }}">Ensiklopedia</a>
                <a class="text-sm" href="{{ route('filosofi.index') }}">Filosofi Adat</a>
                <a class="text-sm" href="{{ route('cerita.index') }}">Cerita Minangkabau</a>
            </div>

            <div class="grid content-start gap-3">
                <h3 class="font-semibold">Fitur</h3>
                <a class="text-sm" href="{{ route('ai.index') }}">Tanya RANCAK AI</a>
                <a class="text-sm" href="{{ route('kuis.index') }}">Kuis Budaya</a>
                <a class="text-sm" href="{{ route('bahasa.index') }}">Bahasa Minang AI</a>
            </div>
        </div>

        <div class="site-footer-bottom">
            <p>
                © {{ date('Y') }} RANCAK AI.
                Melestarikan Warisan Budaya Minangkabau.
            </p>
        </div>
    </footer>

    @stack('scripts')

</body>
</html>
