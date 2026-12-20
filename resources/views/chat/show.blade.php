@extends('layouts.main')

@section('title', $percakapan->title.' | RANCAK AI')

@section('content')
<section class="mx-auto max-w-4xl px-6 py-10">
    <a href="{{ route('chat.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-300">Kembali ke percakapan</a>
    <h1 class="mt-4 text-2xl font-bold">{{ $percakapan->title }}</h1>

    <div id="chatMessages" class="mt-6 grid gap-4">
        @forelse ($percakapan->messages as $message)
            <article class="max-w-3xl rounded-2xl p-4 {{ $message->role === 'user' ? 'ml-auto bg-emerald-100 dark:bg-emerald-950' : 'bg-white shadow-sm dark:bg-slate-900' }}">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-slate-400">{{ $message->role === 'user' ? 'Anda' : 'RANCAK AI' }}</p>
                <p class="mt-2 whitespace-pre-line leading-7">{{ $message->content }}</p>
            </article>
        @empty
            <p id="chatEmpty" class="rounded-xl border border-dashed border-stone-300 p-5 text-stone-600 dark:border-slate-700 dark:text-slate-400">Belum ada pesan di percakapan ini.</p>
        @endforelse
    </div>

    <form id="chatReplyForm" action="{{ route('chat.kirim', $percakapan->id) }}" method="POST" class="mt-6 grid gap-3 rounded-2xl border border-stone-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        <label for="pertanyaan" class="font-medium">Kirim pesan</label>
        <textarea id="pertanyaan" name="pertanyaan" rows="3" maxlength="500" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 dark:border-slate-700 dark:bg-slate-950">{{ old('pertanyaan') }}</textarea>
        @error('pertanyaan')
            <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
        @enderror
        <button type="submit" class="justify-self-start rounded-lg bg-emerald-700 px-5 py-2 font-semibold text-white hover:bg-emerald-800">Kirim</button>
    </form>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('chatReplyForm');
    var list = document.getElementById('chatMessages');
    var textarea = document.getElementById('pertanyaan');
    if (!form || !list || !textarea) return;

    var button = form.querySelector('button[type="submit"]');

    function appendBubble(role, content) {
        var empty = document.getElementById('chatEmpty');
        if (empty) empty.remove();

        var article = document.createElement('article');
        article.className = 'max-w-3xl rounded-2xl p-4 ' + (role === 'user'
            ? 'ml-auto bg-emerald-100 dark:bg-emerald-950'
            : 'bg-white shadow-sm dark:bg-slate-900');

        var label = document.createElement('p');
        label.className = 'text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-slate-400';
        label.textContent = role === 'user' ? 'Anda' : 'RANCAK AI';

        var body = document.createElement('p');
        body.className = 'mt-2 whitespace-pre-line leading-7';
        body.textContent = content;

        article.append(label, body);
        list.appendChild(article);
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        var question = textarea.value.trim();
        if (!question || form.dataset.submitting) return;

        form.dataset.submitting = '1';
        if (button) button.disabled = true;

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form),
            credentials: 'same-origin'
        })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: response.ok, data: data };
                });
            })
            .then(function (result) {
                if (!result.ok) {
                    var errorMessage = (result.data.errors && result.data.errors.pertanyaan && result.data.errors.pertanyaan[0])
                        || result.data.message
                        || 'Maaf, terjadi kendala saat mengirim pesan. Silakan coba lagi.';
                    appendBubble('assistant', errorMessage);
                    return;
                }

                var messages = result.data.messages || [];
                messages.forEach(function (message) {
                    appendBubble(message.role, message.content);
                });
                textarea.value = '';
            })
            .catch(function () {
                appendBubble('assistant', 'Maaf, koneksi ke server terputus. Periksa jaringan lalu coba lagi.');
            })
            .then(function () {
                delete form.dataset.submitting;
                if (button) button.disabled = false;
                textarea.focus();
                var last = list.lastElementChild;
                if (last) last.scrollIntoView({ behavior: 'smooth', block: 'end' });
            });
    });
});
</script>
@endpush
