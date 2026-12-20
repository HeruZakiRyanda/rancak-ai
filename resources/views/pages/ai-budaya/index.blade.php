@extends('layouts.main')

@section('title', 'Tanya RANCAK AI | RANCAK AI')

@section('content')
<section class="ai-page">

    <aside class="ai-sidebar">

        <div class="ai-sidebar-brand">
            <div class="ai-brand-icon">
                <i class="fa-solid fa-landmark"></i>
            </div>
            <div>
                <h2>RANCAK AI</h2>
                <p>MINANGKABAU CULTURE</p>
            </div>
        </div>

        <div class="ai-sidebar-image">
            <img src="{{ asset('images/rumah-gadang.jpg') }}" alt="Rumah Gadang Minangkabau">
            <div class="ai-sidebar-image-overlay">
                <span>WARISAN LELUHUR</span>
                <h3>Ranah Minang</h3>
            </div>
        </div>

        <p class="ai-sidebar-label">JELAJAHI FITUR</p>

        <nav class="ai-sidebar-menu">
            <a href="{{ route('ai.index') }}" class="active">
                <i class="fa-solid fa-robot"></i>
                <span>Tanya RANCAK AI</span>
            </a>

            @auth
                <a href="{{ route('chat.index') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Riwayat Percakapan</span>
                </a>
            @endauth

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
        </nav>

        <div class="ai-sidebar-footer">
            <span>ADAT BASANDI SYARAK</span>
            <p>Syarak Basandi Kitabullah</p>
            <small>Menjaga budaya, merawat identitas.</small>
        </div>

    </aside>

    <div class="ai-main">

        <div class="ai-topbar">
            <div>
                <span class="ai-breadcrumb">
                    RANCAK AI <i class="fa-solid fa-chevron-right"></i> <strong>TANYA BUDAYA</strong>
                </span>
                <h2>Tanya RANCAK AI</h2>
            </div>

            <div class="ai-status">
                <span class="status-dot"></span>
                Asisten Budaya
            </div>
        </div>

        <div class="ai-intro">
            <span class="ai-hero-label">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                ASISTEN DIGITAL BUDAYA MINANGKABAU
            </span>

            <h1>Apa yang ingin kamu ketahui tentang <span>Minangkabau?</span></h1>

            <p>
                Tanyakan sejarah, adat istiadat, filosofi, kesenian, makanan tradisional,
                dan kekayaan budaya Minangkabau lainnya.
            </p>
        </div>

        <div class="ai-chat-section">

            <div class="ai-chat-header">
                <div class="chat-avatar">
                    <i class="fa-solid fa-robot"></i>
                </div>

                <div class="chat-header-text">
                    <h3>RANCAK AI</h3>
                    <p>Asisten budaya Minangkabau</p>
                </div>

                <div class="chat-header-badge">
                    <span class="status-dot"></span>
                    Online
                </div>
            </div>

            <div class="chat-body" id="chatBody">

                <div class="chat-message bot-message">
                    <div class="message-avatar">
                        <i class="fa-solid fa-robot"></i>
                    </div>

                    <div class="message-content">
                        <span>RANCAK AI</span>
                        <p>Halo! Selamat datang di RANCAK AI.

Saya siap membantu kamu mengenal budaya Minangkabau. Silakan tanyakan apa saja tentang Ranah Minang!</p>
                    </div>
                </div>

            </div>

            @auth
                <div class="ai-suggestions">
                    <p class="suggestion-title">
                        <i class="fa-solid fa-lightbulb"></i>
                        Coba tanyakan:
                    </p>

                    <div class="suggestion-list">
                        <button type="button" data-question="Apa makna Rumah Gadang?">
                            <i class="fa-solid fa-house"></i>
                            Makna Rumah Gadang
                        </button>

                        <button type="button" data-question="Apa filosofi Alam Takambang Jadi Guru?">
                            <i class="fa-solid fa-leaf"></i>
                            Filosofi Adat
                        </button>

                        <button type="button" data-question="Apa itu Tari Randai?">
                            <i class="fa-solid fa-masks-theater"></i>
                            Kesenian Minang
                        </button>

                        <button type="button" data-question="Apa makanan khas Minangkabau?">
                            <i class="fa-solid fa-bowl-food"></i>
                            Makanan Tradisional
                        </button>
                    </div>
                </div>

                <form class="chat-input" id="chatForm" action="{{ route('chat.store') }}" method="POST">
                    @csrf

                    <input
                        type="text"
                        id="chatInput"
                        name="pertanyaan"
                        value="{{ old('pertanyaan') }}"
                        maxlength="500"
                        required
                        placeholder="Tanyakan sesuatu tentang budaya Minangkabau..."
                        autocomplete="off"
                    >

                    <button type="submit" id="sendButton" aria-label="Kirim pertanyaan">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>

                @error('pertanyaan')
                    <p class="ai-disclaimer" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $message }}
                    </p>
                @enderror
            @else
                <div class="chat-input" style="align-items: center; justify-content: space-between; flex-wrap: wrap;">
                    <p style="margin: 0; color: #7a6558; font-size: 13px; padding: 0 6px;">
                        Masuk terlebih dahulu untuk mulai bertanya kepada RANCAK AI.
                    </p>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('login') }}" class="btn-masuk">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-masuk">Daftar</a>
                    </div>
                </div>
            @endauth

            <p class="ai-disclaimer">
                <i class="fa-solid fa-circle-info"></i>
                Informasi yang diberikan perlu diverifikasi dengan sumber budaya yang terpercaya.
            </p>

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');

    if (!chatForm || !chatInput) return;

    document.querySelectorAll('[data-question]').forEach(function (button) {
        button.addEventListener('click', function () {
            chatInput.value = this.dataset.question;
            chatInput.focus();
        });
    });

    chatForm.addEventListener('submit', function (event) {
        if (!chatInput.value.trim()) {
            event.preventDefault();
            chatInput.focus();
        }
    });

});
</script>
@endsection
