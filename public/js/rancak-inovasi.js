document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('reveal-init');

    var progress = document.getElementById('scrollProgress');
    var backToTop = document.getElementById('backToTop');

    function onScroll() {
        var scrollTop = window.scrollY || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - window.innerHeight;

        if (progress) {
            progress.style.width = (height > 0 ? Math.min(100, (scrollTop / height) * 100) : 0) + '%';
        }

        if (backToTop) {
            backToTop.classList.toggle('show', scrollTop > 420);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    document.querySelectorAll('.dropdown').forEach(function (dropdown) {
        var toggle = dropdown.querySelector('.dropdown-toggle');
        var menu = dropdown.querySelector('.dropdown-menu');
        if (!toggle || !menu) return;

        var setOpen = function (open) {
            dropdown.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(!dropdown.classList.contains('open'));
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target)) setOpen(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') setOpen(false);
        });
    });

    var revealItems = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && revealItems.length) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    var counters = document.querySelectorAll('.stat-number[data-count]');

    function animateCounter(el) {
        var target = parseInt(el.dataset.count, 10) || 0;

        if (target <= 0) {
            el.textContent = '0';
            return;
        }

        var start = null;
        var duration = 1100;

        function step(timestamp) {
            if (!start) start = timestamp;
            var ratio = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - ratio, 3);

            el.textContent = Math.round(target * eased).toLocaleString('id-ID');

            if (ratio < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window && counters.length) {
        var counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        counters.forEach(function (counter) {
            counterObserver.observe(counter);
        });
    } else {
        counters.forEach(animateCounter);
    }

    var pepatahCard = document.getElementById('pepatahCard');

    if (pepatahCard) {
        var slides = pepatahCard.querySelectorAll('.pepatah-slide');
        var dots = pepatahCard.querySelectorAll('.pepatah-dot');
        var current = 0;
        var timer = null;

        function showSlide(index) {
            if (!slides.length) return;
            current = (index + slides.length) % slides.length;

            slides.forEach(function (slide, i) {
                slide.classList.toggle('active', i === current);
            });

            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === current);
            });
        }

        function startTimer() {
            if (slides.length < 2) return;
            clearInterval(timer);
            timer = setInterval(function () {
                showSlide(current + 1);
            }, 6000);
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                showSlide(parseInt(this.dataset.goto, 10) || 0);
                startTimer();
            });
        });

        startTimer();
    }

    var chatForm = document.getElementById('chatForm');
    var chatInput = document.getElementById('chatInput');
    var chatBody = document.getElementById('chatBody');

    if (chatForm && chatInput && chatBody) {
        var chatSessionId = chatForm.dataset.sessionId || null;
        var csrfToken = (chatForm.querySelector('input[name="_token"]') || {}).value || '';

        var scrollChat = function () {
            chatBody.scrollTop = chatBody.scrollHeight;
        };

        var appendChatMessage = function (role, text) {
            var message = document.createElement('div');
            message.className = 'chat-message ' + (role === 'user' ? 'user-message' : 'bot-message');
            if (role === 'user') {
                message.innerHTML = '<div class="message-content"><span>ANDA</span><p></p></div>';
            } else {
                message.innerHTML = '<div class="message-avatar"><i class="fa-solid fa-robot"></i></div>'
                    + '<div class="message-content"><span>RANCAK AI</span><p></p></div>';
            }
            message.querySelector('p').textContent = text;
            chatBody.appendChild(message);
            return message;
        };

        var setChatBusy = function (busy) {
            chatInput.disabled = busy;
            var sendButton = document.getElementById('sendButton');
            if (sendButton) sendButton.disabled = busy;
            if (busy) {
                chatForm.dataset.submitting = '1';
            } else {
                delete chatForm.dataset.submitting;
            }
        };

        chatForm.addEventListener('submit', function (event) {
            if (event.defaultPrevented || chatForm.dataset.submitting) return;

            var question = chatInput.value.trim();
            if (!question) return;

            event.preventDefault();
            setChatBusy(true);
            appendChatMessage('user', question);

            var thinking = document.createElement('div');
            thinking.className = 'chat-message bot-message';
            thinking.innerHTML = '<div class="message-avatar"><i class="fa-solid fa-robot"></i></div>'
                + '<div class="message-content"><span>RANCAK AI</span>'
                + '<div class="typing-dots" aria-label="RANCAK AI sedang berpikir"><span></span><span></span><span></span></div></div>';
            chatBody.appendChild(thinking);
            scrollChat();

            var baseUrl = chatForm.action.replace(/\/$/, '');
            var url = chatSessionId ? baseUrl + '/' + chatSessionId + '/pesan' : chatForm.action;
            var body = new FormData();
            body.append('_token', csrfToken);
            body.append('pertanyaan', question);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body,
                credentials: 'same-origin'
            })
                .then(function (response) {
                    return response.json().catch(function () { return {}; }).then(function (data) {
                        return { ok: response.ok, data: data };
                    });
                })
                .then(function (result) {
                    thinking.remove();
                    if (!result.ok) {
                        var errorMessage = (result.data.errors && result.data.errors.pertanyaan && result.data.errors.pertanyaan[0])
                            || result.data.message
                            || 'Maaf, terjadi kendala saat menghubungi RANCAK AI. Silakan coba lagi.';
                        appendChatMessage('assistant', errorMessage);
                        return;
                    }

                    chatSessionId = result.data.session_id || chatSessionId;
                    var reply = result.data.messages && result.data.messages[1]
                        ? result.data.messages[1].content
                        : 'Maaf, RANCAK AI belum memberikan jawaban.';
                    appendChatMessage('assistant', reply);
                    chatInput.value = '';
                })
                .catch(function () {
                    thinking.remove();
                    appendChatMessage('assistant', 'Maaf, koneksi ke server terputus. Periksa jaringan lalu coba lagi.');
                })
                .then(function () {
                    setChatBusy(false);
                    chatInput.focus();
                    scrollChat();
                });
        });
    }

    document.querySelectorAll('[data-copy-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var target = document.getElementById(button.dataset.copyTarget);
            if (!target) return;

            var text = target.textContent.trim();
            var label = button.querySelector('span');
            var selesai = function () {
                button.classList.add('copied');
                if (label) label.textContent = 'Tersalin!';
                setTimeout(function () {
                    button.classList.remove('copied');
                    if (label) label.textContent = 'Salin hasil';
                }, 2000);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(selesai).catch(function () {});
            } else {
                var area = document.createElement('textarea');
                area.value = text;
                document.body.appendChild(area);
                area.select();
                try { document.execCommand('copy'); selesai(); } catch (e) {}
                document.body.removeChild(area);
            }
        });
    });
});
