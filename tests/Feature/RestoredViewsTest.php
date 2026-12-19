<?php

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

it('renders every view used by the web controllers', function (): void {
    $item = (object) [
        'id' => 1,
        'nama' => 'Rumah Gadang',
        'judul' => 'Cerita Minangkabau',
        'indonesia' => 'rumah',
        'minang' => 'rumah',
        'deskripsi' => 'Deskripsi budaya.',
        'isi' => 'Isi cerita.',
        'makna' => 'Makna filosofi.',
        'kategori' => 'Budaya',
        'gambar' => null,
        'contoh' => 'Contoh penggunaan.',
    ];
    $chat = (object) [
        'id' => 1,
        'title' => 'Percakapan baru',
        'updated_at' => null,
        'messages' => collect([
            (object) ['role' => 'assistant', 'content' => 'Jawaban RANCAK AI.'],
        ]),
    ];
    $question = (object) [
        'pertanyaan' => 'Apa nama rumah adat Minangkabau?',
        'pilihan_a' => 'Rumah Gadang',
        'pilihan_b' => 'Rumah Joglo',
        'pilihan_c' => 'Rumah Honai',
        'pilihan_d' => 'Rumah Limas',
        'pembahasan' => 'Rumah Gadang adalah rumah adat Minangkabau.',
    ];
    $errors = new ViewErrorBag;
    $views = [
        'auth.login' => ['errors' => $errors],
        'register' => ['errors' => $errors],
        'ensiklopedia.index' => ['ensiklopedia' => collect([$item]), 'errors' => $errors],
        'ensiklopedia.detail' => ['slug' => 'rumah-gadang', 'errors' => $errors],
        'cerita.index' => ['cerita' => collect([$item]), 'errors' => $errors],
        'cerita.show' => ['item' => $item, 'errors' => $errors],
        'filosofi.index' => ['filosofi' => collect([$item]), 'errors' => $errors],
        'filosofi.show' => ['item' => $item, 'errors' => $errors],
        'bahasa.index' => ['bahasa' => collect([$item]), 'errors' => $errors],
        'bahasa.show' => ['item' => $item, 'errors' => $errors],
        'bahasa.terjemahkan' => [
            'teks' => 'rumah',
            'hasil' => 'rumah',
            'arah' => 'id',
            'errors' => $errors,
        ],
        'chat.index' => [
            'percakapan' => collect([$chat]),
            'q' => null,
            'errors' => $errors,
        ],
        'chat.show' => ['percakapan' => $chat, 'errors' => $errors],
        'kuis.index' => [
            'soal' => $question,
            'posisi' => 1,
            'total' => 1,
            'errors' => $errors,
        ],
        'kuis.hasil' => [
            'benar' => 1,
            'total' => 1,
            'skor' => 100,
            'review' => [],
            'errors' => $errors,
        ],
    ];

    foreach ($views as $name => $data) {
        expect(view($name, $data)->render())->not->toBeEmpty();
    }
});

it('renders the application homepage instead of the Laravel starter page', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Rancak AI')
        ->assertSee('Melestarikan Budaya Minangkabau');
});

it('renders the cultural map page with its regional overview', function (): void {
    $this->get(route('peta.index'))
        ->assertOk()
        ->assertSee('Peta Budaya Minangkabau')
        ->assertSee('Darek')
        ->assertSee('Rantau');
});

it('renders the about page with its purpose and mission', function (): void {
    $this->get(route('tentang'))
        ->assertOk()
        ->assertSee('Tentang RANCAK AI')
        ->assertSee('Misi');
});

it('renders an encyclopedia detail from its slug', function (): void {
    $this->get(route('ensiklopedia.show', 'rumah-gadang'))
        ->assertOk()
        ->assertSee('Rumah Gadang');
});

it('renders encyclopedia details that use an illustrated image placeholder', function (): void {
    $this->get(route('ensiklopedia.show', 'randai'))
        ->assertOk()
        ->assertSee('Randai')
        ->assertSee('Kesenian Tradisional');
});

it('shows direction validation errors on the translation form', function (): void {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag([
        'arah' => 'Pilih arah terjemahan yang valid.',
    ]));

    $html = view('bahasa.index', [
        'bahasa' => collect(),
        'errors' => $errors,
    ])->render();

    expect($html)
        ->toContain('Pilih arah terjemahan yang valid.')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="arah-error"');
});
