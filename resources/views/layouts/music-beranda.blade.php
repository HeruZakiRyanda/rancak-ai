{{-- PEMUTAR MUSIK MINANG BERANDA (YouTube) --}}
<div class="beranda-music" id="berandaMusic">
    <button type="button"
            class="beranda-music-btn"
            id="berandaMusicToggle"
            aria-pressed="false"
            aria-label="Putar atau jeda musik Minang">
        <span class="beranda-music-icon">
            <i class="fa-solid fa-music" aria-hidden="true"></i>
        </span>

        <span class="beranda-music-label">
            <strong>Musik Minang</strong>
            <small id="berandaMusicStatus">Putar musik Minang</small>
        </span>

        <span class="beranda-music-bars" aria-hidden="true">
            <i></i><i></i><i></i><i></i>
        </span>
    </button>

    <div class="beranda-music-frame" id="berandaMusicPlayer" aria-hidden="true"></div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('berandaMusic');
    const tombol = document.getElementById('berandaMusicToggle');
    const status = document.getElementById('berandaMusicStatus');
    if (!wrapper || !tombol) return;

    const videoId = 'b4xQLeV_Jhw';
    let player = null;
    let playerSiap = false;
    let playing = false;
    let userPaused = false;
    let timerOtomatis = null;

    function perbaruiUI() {
        wrapper.classList.toggle('is-playing', playing);
        tombol.setAttribute('aria-pressed', playing ? 'true' : 'false');
        if (status && !wrapper.classList.contains('is-error')) {
            status.textContent = playing ? 'Sedang diputar' : 'Putar musik Minang';
        }
    }

    function buatPemutar() {
        if (player || !window.YT || !window.YT.Player) return;

        player = new window.YT.Player('berandaMusicPlayer', {
            videoId: videoId,
            playerVars: {
                autoplay: 0,
                controls: 0,
                disablekb: 1,
                fs: 0,
                loop: 1,
                playlist: videoId,
                modestbranding: 1,
                playsinline: 1,
                rel: 0,
                iv_load_policy: 3
            },
            events: {
                onReady: function (event) {
                    playerSiap = true;
                    event.target.setVolume(65);
                    event.target.playVideo();
                },
                onStateChange: function (event) {
                    if (event.data === window.YT.PlayerState.PLAYING) {
                        playing = true;
                        perbaruiUI();
                    } else if (event.data === window.YT.PlayerState.PAUSED) {
                        playing = false;
                        perbaruiUI();
                    } else if (event.data === window.YT.PlayerState.ENDED) {
                        if (!userPaused) {
                            event.target.seekTo(0);
                            event.target.playVideo();
                        } else {
                            playing = false;
                            perbaruiUI();
                        }
                    }
                },
                onError: function () {
                    playing = false;
                    wrapper.classList.add('is-error');
                    if (status) status.textContent = 'Musik tidak tersedia';
                    perbaruiUI();
                }
            }
        });
    }

    function muatPemutarYT() {
        if (window.YT && window.YT.Player) {
            buatPemutar();
            return;
        }

        if (!document.getElementById('youtubeIframeApi')) {
            const script = document.createElement('script');
            script.id = 'youtubeIframeApi';
            script.src = 'https://www.youtube.com/iframe_api';
            script.onerror = function () {
                wrapper.classList.add('is-error');
                if (status) status.textContent = 'Musik tidak tersedia';
            };
            document.head.appendChild(script);
        }

        const sebelumnya = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = function () {
            if (typeof sebelumnya === 'function') sebelumnya();
            buatPemutar();
        };
    }

    function mulaiMusik() {
        if (playing) return;

        if (playerSiap && player && typeof player.playVideo === 'function') {
            player.playVideo();
        } else {
            if (status) status.textContent = 'Memuat musik...';
            muatPemutarYT();
        }
    }

    tombol.addEventListener('click', function () {
        if (playing) {
            userPaused = true;
            if (playerSiap && player && typeof player.pauseVideo === 'function') {
                player.pauseVideo();
            } else {
                playing = false;
                perbaruiUI();
            }
        } else {
            userPaused = false;
            mulaiMusik();
        }
    });

    document.addEventListener('rancak:welcome-closed', function () {
        if (userPaused) return;
        clearTimeout(timerOtomatis);
        timerOtomatis = setTimeout(function () {
            if (!playing) mulaiMusik();
        }, 500);
    });

    function mulaiSaatInteraksi() {
        if (!playing && !userPaused) {
            mulaiMusik();
        }
    }

    ['pointerdown', 'keydown', 'touchstart'].forEach(function (type) {
        document.addEventListener(type, function () {
            document.removeEventListener(type, mulaiSaatInteraksi);
            mulaiSaatInteraksi();
        }, { once: true, passive: true });
    });

    muatPemutarYT();
});
</script>
@endpush
