
@extends('layouts.main')

@section('title', 'Tanya RANCAK AI | RANCAK AI')

@section('content')

<section class="ai-page">

    <!-- SIDEBAR -->
    <aside class="ai-sidebar">

        <!-- BRAND -->
        <div class="ai-sidebar-brand">

            <div class="ai-brand-icon">
                <i class="fa-solid fa-landmark"></i>
            </div>

            <div>
                <h2>RANCAK AI</h2>
                <span>MINANGKABAU CULTURE</span>
            </div>

        </div>


        <!-- GAMBAR -->
        <div class="ai-sidebar-image">

            <img src="{{ asset('images/rumah-gadang.jpg') }}"
                 alt="Rumah Gadang Minangkabau">

            <div class="ai-image-caption">
                <span>WARISAN LELUHUR</span>
                <h3>Ranah Minang</h3>
            </div>

        </div>


        <!-- MENU -->
        <div class="ai-sidebar-menu">

            <span class="sidebar-label">JELAJAHI FITUR</span>

            <a href="{{ route('ai.index') }}" class="active">
                <i class="fa-solid fa-robot"></i>
                <span>Tanya RANCAK AI</span>
            </a>

            <a href="{{ route('ensiklopedia.index') }}">
                <i class="fa-solid fa-book-open"></i>
                <span>Ensiklopedia Minang</span>
            </a>

            <a href="{{ route('bahasa.index') }}">
                <i class="fa-solid fa-language"></i>
                <span>Bahasa Minang AI</span>
            </a>

            <a href="{{ route('filosofi.index') }}">
                <i class="fa-solid fa-scroll"></i>
                <span>Filosofi Adat</span>
            </a>

            <a href="{{ route('kuis.index') }}">
                <i class="fa-solid fa-gamepad"></i>
                <span>Kuis Budaya</span>
            </a>

            <a href="{{ route('cerita.index') }}">
                <i class="fa-solid fa-book"></i>
                <span>Cerita Minangkabau</span>
            </a>

        </div>


        <!-- FOOTER SIDEBAR -->
        <div class="ai-sidebar-footer">

            <i class="fa-solid fa-mountain-sun"></i>

            <div>
                <strong>Adat Basandi Syarak</strong>
                <span>Syarak Basandi Kitabullah</span>
            </div>

        </div>

    </aside>


    <!-- MAIN CHAT -->
    <div class="ai-main">

        <!-- TOPBAR -->
        <div class="ai-topbar">

            <div>
                <span class="ai-breadcrumb">
                    RANCAK AI / TANYA BUDAYA
                </span>

                <h2>Tanya RANCAK AI</h2>
            </div>

            <div class="ai-status">
                <span class="status-dot"></span>
                Asisten Budaya
            </div>

        </div>


        <!-- CHAT SECTION -->
        <div class="ai-chat-section">

            <div class="chat-welcome">

                <div class="chat-welcome-icon">
                    <i class="fa-solid fa-robot"></i>
                </div>

                <span>ASISTEN DIGITAL BUDAYA MINANGKABAU</span>

                <h1>Apa yang ingin kamu ketahui tentang Minangkabau?</h1>

                <p>
                    Tanyakan sejarah, adat istiadat, filosofi,
                    kesenian, makanan tradisional, dan kekayaan
                    budaya Minangkabau lainnya.
                </p>

            </div>


            <!-- CHAT BODY -->
            <div class="chat-body" id="chatBody">

                <div class="chat-message bot-message">

                    <div class="message-avatar">
                        <i class="fa-solid fa-robot"></i>
                    </div>

                    <div class="message-content">

                        <span>RANCAK AI</span>

                        <p>
                            Halo! Selamat datang di RANCAK AI.

                            Saya siap membantu kamu mengenal
                            budaya Minangkabau. Silakan tanyakan
                            apa saja tentang Ranah Minang!
                        </p>

                    </div>

                </div>

            </div>


            <!-- SUGGESTIONS -->
            <div class="chat-suggestions">

                <span>Coba tanyakan:</span>

                <div class="suggestion-list">

                    <button type="button"
                            data-question="Apa makna Rumah Gadang?">
                        <i class="fa-solid fa-house"></i>
                        Makna Rumah Gadang
                    </button>

                    <button type="button"
                            data-question="Apa filosofi Alam Takambang Jadi Guru?">
                        <i class="fa-solid fa-leaf"></i>
                        Filosofi Adat
                    </button>

                    <button type="button"
                            data-question="Apa itu Tari Randai?">
                        <i class="fa-solid fa-masks-theater"></i>
                        Kesenian Minang
                    </button>

                    <button type="button"
                            data-question="Apa makanan khas Minangkabau?">
                        <i class="fa-solid fa-bowl-food"></i>
                        Makanan Tradisional
                    </button>

                </div>

            </div>


            <!-- INPUT CHAT -->
            <form class="chat-input" id="chatForm">

                <input
                    type="text"
                    id="chatInput"
                    placeholder="Tanyakan sesuatu tentang budaya Minangkabau..."
                    autocomplete="off"
                >

                <button type="submit" id="sendButton">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>

            </form>

            <p class="chat-disclaimer">
                <i class="fa-solid fa-circle-info"></i>
                Informasi yang diberikan perlu diverifikasi
                dengan sumber budaya yang terpercaya.
            </p>

        </div>

    </div>

</section>


<!-- JAVASCRIPT CHAT SEMENTARA -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatBody = document.getElementById('chatBody');
    const sendButton = document.getElementById('sendButton');

    // Menambahkan pesan ke percakapan
    function tambahPesan(pesan, tipe) {

        const message = document.createElement('div');

        message.className = `chat-message ${tipe}-message`;

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';

        avatar.innerHTML = tipe === 'bot'
            ? '<i class="fa-solid fa-robot"></i>'
            : '<i class="fa-solid fa-user"></i>';

        const content = document.createElement('div');
        content.className = 'message-content';

        const nama = document.createElement('span');
        nama.textContent = tipe === 'bot' ? 'RANCAK AI' : 'KAMU';

        const paragraf = document.createElement('p');
        paragraf.textContent = pesan;

        content.appendChild(nama);
        content.appendChild(paragraf);

        message.appendChild(avatar);
        message.appendChild(content);

        chatBody.appendChild(message);

        chatBody.scrollTop = chatBody.scrollHeight;
    }


    // Jawaban simulasi
    function cariJawaban(pertanyaan) {

        const teks = pertanyaan.toLowerCase();

        if (teks.includes('rumah gadang')) {
            return 'Rumah Gadang merupakan rumah adat Minangkabau. Bangunannya memiliki atap bergonjong yang menjadi ciri khas arsitektur Minangkabau. Rumah ini juga mencerminkan kehidupan keluarga dan identitas kaum.';
        }

        if (teks.includes('suntiang')) {
            return 'Suntiang adalah hiasan kepala pengantin perempuan Minangkabau. Suntiang menjadi salah satu bagian penting dari pakaian adat pengantin perempuan.';
        }

        if (teks.includes('filosofi') || teks.includes('alam takambang')) {
            return 'Alam Takambang Jadi Guru merupakan filosofi Minangkabau yang mengajarkan bahwa manusia dapat belajar dari alam dan kehidupan di sekitarnya.';
        }

        if (teks.includes('randai')) {
            return 'Randai merupakan seni pertunjukan tradisional Minangkabau yang memadukan cerita, gerakan tari, musik, dan unsur silek.';
        }

        if (teks.includes('makanan') || teks.includes('rendang')) {
            return 'Minangkabau memiliki berbagai makanan tradisional, seperti rendang, dendeng balado, sate Padang, dan gulai. Rendang dikenal dengan penggunaan rempah-rempah yang kaya.';
        }

        if (teks.includes('matrilineal') || teks.includes('keturunan')) {
            return 'Masyarakat Minangkabau mengenal sistem kekerabatan matrilineal, yaitu garis keturunan yang ditarik berdasarkan pihak ibu.';
        }

        return 'Terima kasih atas pertanyaanmu! Topik tersebut menarik untuk dipelajari. Saat ini saya masih menggunakan jawaban simulasi. Untuk mendapatkan jawaban yang lebih lengkap, fitur ini nantinya perlu dihubungkan dengan layanan AI.';
    }


    // Mengirim pesan
    function kirimPesan(pesan) {

        if (!pesan.trim()) return;

        tambahPesan(pesan, 'user');

        chatInput.value = '';
        chatInput.disabled = true;
        sendButton.disabled = true;

        setTimeout(function () {

            const jawaban = cariJawaban(pesan);

            tambahPesan(jawaban, 'bot');

            chatInput.disabled = false;
            sendButton.disabled = false;
            chatInput.focus();

        }, 700);

    }


    // Form submit
    chatForm.addEventListener('submit', function (event) {

        event.preventDefault();

        kirimPesan(chatInput.value);

    });


    // Tombol pertanyaan rekomendasi
    document.querySelectorAll('[data-question]').forEach(function (button) {

        button.addEventListener('click', function () {

            kirimPesan(this.dataset.question);

        });

    });

});
</script>

@endsection
