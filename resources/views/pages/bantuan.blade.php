
@extends('layouts.main')

@section('title', 'Pusat Bantuan | RANCAK AI')

@section('content')

<section class="bantuan-page">

    <!-- HERO -->
    <div class="bantuan-hero">

        <div class="bantuan-hero-content">

            <span class="bantuan-label">
                <i class="fa-solid fa-circle-question"></i>
                PUSAT BANTUAN RANCAK AI
            </span>

            <h1>
                Ada yang Bisa
                <span>Kami Bantu?</span>
            </h1>

            <p>
                Temukan panduan dan jawaban atas pertanyaan
                seputar penggunaan RANCAK AI untuk mengenal
                lebih dekat budaya Minangkabau.
            </p>

            <a href="#faq" class="bantuan-hero-btn">
                Temukan Jawaban
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>

        <div class="bantuan-hero-image">

            <img src="{{ asset('images/rumah-gadang.jpg') }}"
                 alt="Rumah Gadang Minangkabau">

            <div class="bantuan-image-caption">
                <i class="fa-solid fa-book-open"></i>
                Jelajahi Pengetahuan Budaya Minangkabau
            </div>

        </div>

    </div>


    <!-- PENGANTAR -->
    <div class="bantuan-intro">

        <div class="bantuan-intro-icon">
            <i class="fa-solid fa-headset"></i>
        </div>

        <div>
            <h2>Selamat Datang di Pusat Bantuan</h2>

            <p>
                Kami menyediakan panduan untuk membantu kamu
                menggunakan setiap fitur RANCAK AI dengan mudah.
                Pilih informasi yang ingin kamu ketahui di bawah ini.
            </p>
        </div>

    </div>


    <!-- PANDUAN FITUR -->
    <div class="bantuan-section">

        <div class="bantuan-heading">
            <span>PANDUAN PENGGUNA</span>
            <h2>Bagaimana Menggunakan RANCAK AI?</h2>

            <p>
                Kenali berbagai fitur yang tersedia untuk
                menjelajahi kekayaan budaya Minangkabau.
            </p>
        </div>


        <div class="bantuan-feature-grid">

            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <h3>Ensiklopedia Budaya</h3>

                <p>
                    Pelajari berbagai informasi tentang rumah adat,
                    pakaian tradisional, kesenian, kuliner,
                    dan warisan budaya Minangkabau.
                </p>

                <a href="{{ route('ensiklopedia.index') }}">
                    Buka Ensiklopedia
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-robot"></i>
                </div>

                <h3>Tanya RANCAK AI</h3>

                <p>
                    Ajukan pertanyaan seputar adat, sejarah,
                    filosofi, dan kebudayaan Minangkabau
                    melalui fitur Tanya RANCAK AI.
                </p>

                <a href="{{ route('ai.index') }}">
                    Coba Tanya AI
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-language"></i>
                </div>

                <h3>Bahasa Minang</h3>

                <p>
                    Kenali kosakata Bahasa Minangkabau
                    dan pelajari arti serta penggunaannya
                    dalam percakapan sehari-hari.
                </p>

                <a href="{{ route('bahasa.index') }}">
                    Pelajari Bahasa
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <h3>Filosofi Minangkabau</h3>

                <p>
                    Pelajari nilai kehidupan, prinsip adat,
                    dan filosofi yang menjadi pedoman
                    masyarakat Minangkabau.
                </p>

                <a href="{{ route('filosofi.index') }}">
                    Pelajari Filosofi
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-puzzle-piece"></i>
                </div>

                <h3>Kuis Budaya</h3>

                <p>
                    Uji pengetahuanmu tentang kebudayaan
                    Minangkabau melalui permainan kuis
                    yang interaktif dan edukatif.
                </p>

                <a href="{{ route('kuis.index') }}">
                    Mulai Kuis
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <h3>Event Budaya</h3>

                <p>
                    Temukan informasi kegiatan, festival,
                    dan pertunjukan budaya Minangkabau
                    melalui halaman agenda budaya.
                </p>

                <a href="{{ route('event.index') }}">
                    Lihat Event
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="bantuan-feature-card">

                <div class="bantuan-feature-icon">
                    <i class="fa-solid fa-drum"></i>
                </div>

                <h3>Alat Musik Minangkabau</h3>

                <p>
                    Kenali berbagai alat musik tradisional
                    Minangkabau, mulai dari talempong, saluang,
                    hingga rabab beserta cara memainkannya.
                </p>

                <a href="{{ route('alat-musik.index') }}">
                    Jelajahi Alat Musik
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>


    <!-- FAQ -->
    <div class="bantuan-faq-section" id="faq">

        <div class="bantuan-heading">
            <span>FREQUENTLY ASKED QUESTIONS</span>
            <h2>Pertanyaan yang Sering Diajukan</h2>

            <p>
                Beberapa pertanyaan umum mengenai
                penggunaan platform RANCAK AI.
            </p>
        </div>


        <div class="bantuan-faq-list">

            <div class="faq-item">

                <button class="faq-question">
                    <span>Apa itu RANCAK AI?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        RANCAK AI merupakan platform digital
                        yang bertujuan memperkenalkan,
                        mendokumentasikan, dan membantu
                        masyarakat mempelajari kebudayaan
                        Minangkabau melalui teknologi.
                    </p>
                </div>

            </div>


            <div class="faq-item">

                <button class="faq-question">
                    <span>Apakah RANCAK AI bisa digunakan secara gratis?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        Informasi budaya dan halaman edukasi
                        dapat diakses melalui website.
                        Fitur tertentu mungkin memerlukan
                        akun pengguna sesuai pengaturan platform.
                    </p>
                </div>

            </div>


            <div class="faq-item">

                <button class="faq-question">
                    <span>Bagaimana cara menggunakan Tanya RANCAK AI?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        Buka menu Tanya RANCAK AI, kemudian
                        masukkan pertanyaan mengenai budaya
                        Minangkabau pada kolom percakapan.
                        Kirim pertanyaan untuk mendapatkan jawaban.
                    </p>
                </div>

            </div>


            <div class="faq-item">

                <button class="faq-question">
                    <span>Apakah saya perlu membuat akun?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        Beberapa fitur dapat diakses tanpa akun,
                        sedangkan fitur yang membutuhkan
                        penyimpanan aktivitas atau percakapan
                        dapat memerlukan login.
                    </p>
                </div>

            </div>


            <div class="faq-item">

                <button class="faq-question">
                    <span>Apakah informasi budaya selalu diperbarui?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        Informasi budaya dapat diperbarui
                        secara berkala. Untuk informasi kegiatan
                        dan event, pastikan memeriksa pengumuman
                        resmi penyelenggara.
                    </p>
                </div>

            </div>


            <div class="faq-item">

                <button class="faq-question">
                    <span>Bagaimana jika saya menemukan kesalahan informasi?</span>
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="faq-answer">
                    <p>
                        Kamu dapat menyampaikan informasi
                        tersebut kepada pengelola RANCAK AI
                        melalui saluran kontak resmi yang
                        disediakan oleh pengelola platform.
                    </p>
                </div>

            </div>

        </div>

    </div>


    <!-- CTA -->
    <section class="bantuan-cta">

        <div class="bantuan-cta-icon">
            <i class="fa-solid fa-comments"></i>
        </div>

        <span>MASIH MEMBUTUHKAN BANTUAN?</span>

        <h2>Jelajahi RANCAK AI Lebih Lanjut</h2>

        <p>
            Mulai perjalananmu mengenal budaya Minangkabau
            melalui berbagai fitur edukasi yang tersedia.
        </p>

        <a href="{{ route('home') }}">
            Kembali ke Beranda
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

</section>


<!-- JAVASCRIPT FAQ -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(function (item) {

        const question = item.querySelector('.faq-question');

        question.addEventListener('click', function () {

            const isActive = item.classList.contains('active');

            faqItems.forEach(function (faq) {
                faq.classList.remove('active');
            });

            if (!isActive) {
                item.classList.add('active');
            }

        });

    });

});
</script>

@endsection
