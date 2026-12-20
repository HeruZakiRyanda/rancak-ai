<?php

use App\Models\AlatMusik;
use App\Models\Bahasa;
use App\Models\Ensiklopedia;
use App\Models\Filosofi;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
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
    $eventItem = (object) [
        'id' => 1,
        'judul' => 'Festival Budaya Minangkabau',
        'deskripsi' => 'Kegiatan budaya Minangkabau.',
        'kategori' => 'Festival',
        'kategori_slug' => 'festival',
        'lokasi' => 'Sumatera Barat',
        'jadwal' => 'Jadwal menyusul',
        'gambar' => '/images/rumah-gadang.jpg',
        'unggulan' => false,
    ];
    $wilayahItem = (object) [
        'nama' => 'Luhak Tanah Datar',
        'slug' => 'tanah-datar',
        'jenis' => 'darek',
        'label' => 'Luhak',
        'deskripsi' => 'Pusat Luhak Nan Tigo.',
        'daerah' => 'Batusangkar, Pagaruyung',
    ];
    $alatMusikItem = (object) [
        'id' => 1,
        'nama' => 'Talempong',
        'slug' => 'talempong',
        'kategori' => 'Alat Musik Pukul',
        'kategori_slug' => 'pukul',
        'asal' => 'Sumatera Barat',
        'deskripsi' => 'Alat musik pukul tradisional Minangkabau.',
        'cara_memainkan' => 'Dipukul dengan pemukul kayu.',
        'bahan' => 'Kuningan atau bambu',
        'gambar' => '/images/alat-musik/talempong.jpg',
    ];
    $errors = new ViewErrorBag;
    $views = [
        'auth.login' => ['errors' => $errors],
        'register' => ['errors' => $errors],
        'ensiklopedia.index' => ['ensiklopedia' => collect([$item]), 'errors' => $errors],
        'ensiklopedia.detail' => ['item' => $item, 'errors' => $errors],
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
        'pages.dashboard-tamu' => [
            'statistik' => [
                ['label' => 'Artikel Budaya', 'nilai' => 1, 'ikon' => 'fa-book-open'],
            ],
            'ensiklopediaPilihan' => collect([$item]),
            'errors' => $errors,
        ],
        'pages.event.index' => [
            'eventUnggulan' => $eventItem,
            'events' => collect([$eventItem]),
            'errors' => $errors,
        ],
        'pages.peta-budaya.index' => [
            'wilayah' => collect([$wilayahItem]),
            'errors' => $errors,
        ],
        'pages.alat-musik.index' => [
            'alatMusik' => collect([$alatMusikItem]),
            'errors' => $errors,
        ],
    ];

    foreach ($views as $name => $data) {
        expect(view($name, $data)->render())->not->toBeEmpty();
    }
});

it('renders the guest dashboard on the homepage before login', function (): void {
    buatTabelBudaya();

    try {
        Ensiklopedia::query()->create([
            'nama' => 'Rumah Gadang',
            'deskripsi' => 'Rumah adat Minangkabau.',
            'gambar' => '/images/rumah-gadang.jpg',
            'kategori' => 'Rumah Adat',
        ]);
        Filosofi::query()->create([
            'judul' => 'Alam Takambang Jadi Guru',
            'makna' => 'Alam adalah guru.',
        ]);
        Bahasa::query()->create([
            'indonesia' => 'rumah',
            'minang' => 'rumah',
            'kategori' => 'kata benda',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('DASHBOARD TAMU')
            ->assertSee('Semua yang bisa kamu jelajahi')
            ->assertSee('Dari Ensiklopedia Budaya')
            ->assertSee('Rumah Gadang')
            ->assertSee('Perlu masuk')
            ->assertSee('Musik Minang')
            ->assertSee('id="berandaMusicToggle"', false)
            ->assertSee('Masuak lah sabanta')
            ->assertSee('Ondeh mandeh singgah lah sabanta')
            ->assertSee('tamu-mascot--left', false)
            ->assertSee('tamu-mascot--right', false)
            ->assertSee('ondeh-boy', false)
            ->assertSee('ondeh-girl', false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee('PEPATAH MINANG');
    } finally {
        hapusTabelBudaya();
    }
});

it('renders the main dashboard after login with pepatah and word of the day', function (): void {
    buatTabelBudaya();
    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->string('remember_token', 100)->nullable();
        $table->timestamps();
    });

    try {
        Ensiklopedia::query()->create([
            'nama' => 'Rumah Gadang',
            'deskripsi' => 'Rumah adat Minangkabau.',
            'gambar' => '/images/rumah-gadang.jpg',
            'kategori' => 'Rumah Adat',
        ]);
        Filosofi::query()->create([
            'judul' => 'Alam Takambang Jadi Guru',
            'makna' => 'Alam adalah guru.',
        ]);
        Bahasa::query()->create([
            'indonesia' => 'rumah',
            'minang' => 'rumah',
            'kategori' => 'kata benda',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Mengenal Budaya Minangkabau')
            ->assertSee('Dari Ensiklopedia Budaya')
            ->assertSee('Rumah Gadang')
            ->assertSee('PEPATAH MINANG')
            ->assertSee('Alam Takambang Jadi Guru')
            ->assertSee('KATA MINANG HARI INI')
            ->assertDontSee('DASHBOARD TAMU');
    } finally {
        hapusTabelBudaya();
        Schema::dropIfExists('users');
    }
});

it('renders the cultural map page from the database', function (): void {
    Schema::create('wilayah_budayas', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->string('slug')->unique();
        $table->string('jenis', 20);
        $table->string('label');
        $table->text('deskripsi');
        $table->string('daerah')->nullable();
        $table->timestamps();
    });

    try {
        \App\Models\WilayahBudaya::query()->create([
            'nama' => 'Luhak Tanah Datar',
            'slug' => 'tanah-datar',
            'jenis' => 'darek',
            'label' => 'Luhak',
            'deskripsi' => 'Pusat Luhak Nan Tigo.',
            'daerah' => 'Batusangkar, Pagaruyung',
        ]);
        \App\Models\WilayahBudaya::query()->create([
            'nama' => 'Rantau Pasisia',
            'slug' => 'pasisia',
            'jenis' => 'rantau',
            'label' => 'Wilayah persebaran',
            'deskripsi' => 'Wilayah rantau pesisir barat.',
            'daerah' => 'Padang, Pariaman',
        ]);

        $this->get(route('peta.index'))
            ->assertOk()
            ->assertSee('Peta Budaya Minangkabau')
            ->assertSee('Luhak Tanah Datar')
            ->assertSee('Rantau Pasisia')
            ->assertSee('data-kode="tanah-datar"', false)
            ->assertSee('data-jenis="rantau"', false)
            ->assertSee('Batusangkar, Pagaruyung');
    } finally {
        Schema::dropIfExists('wilayah_budayas');
    }
});

it('renders the cultural map page with an empty state when there is no region data', function (): void {
    Schema::create('wilayah_budayas', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->string('slug')->unique();
        $table->string('jenis', 20);
        $table->string('label');
        $table->text('deskripsi');
        $table->string('daerah')->nullable();
        $table->timestamps();
    });

    try {
        $this->get(route('peta.index'))
            ->assertOk()
            ->assertSee('Peta Budaya Minangkabau')
            ->assertSee('Belum ada data wilayah budaya yang tersedia.');
    } finally {
        Schema::dropIfExists('wilayah_budayas');
    }
});

it('renders the event page from the database', function (): void {
    Schema::create('events', function (Blueprint $table): void {
        $table->id();
        $table->string('judul');
        $table->text('deskripsi');
        $table->string('kategori');
        $table->string('kategori_slug');
        $table->string('lokasi')->default('Sumatera Barat');
        $table->string('jadwal')->nullable();
        $table->string('gambar')->nullable();
        $table->boolean('unggulan')->default(false);
        $table->timestamps();
    });

    try {
        \App\Models\Event::query()->create([
            'judul' => 'Festival Budaya Minangkabau',
            'deskripsi' => 'Event utama budaya Minangkabau.',
            'kategori' => 'Festival Budaya',
            'kategori_slug' => 'festival',
            'lokasi' => 'Sumatera Barat',
            'jadwal' => 'Jadwal diumumkan penyelenggara',
            'gambar' => '/images/rumah-gadang.jpg',
            'unggulan' => true,
        ]);
        \App\Models\Event::query()->create([
            'judul' => 'Pertunjukan Randai',
            'deskripsi' => 'Seni pertunjukan tradisional Minangkabau.',
            'kategori' => 'Seni & Pertunjukan',
            'kategori_slug' => 'seni',
            'lokasi' => 'Padang',
            'jadwal' => 'Jadwal menyusul',
            'gambar' => '/images/rumah-gadang.jpg',
            'unggulan' => false,
        ]);

        $this->get(route('event.index'))
            ->assertOk()
            ->assertDontSee('EVENT UNGGULAN')
            ->assertSee('Jadwal diumumkan penyelenggara')
            ->assertSee('Festival Budaya Minangkabau')
            ->assertSee('Pertunjukan Randai')
            ->assertSee('Seni &amp; Pertunjukan', false)
            ->assertSee('data-filter="seni"', false)
            ->assertSee('Padang')
            ->assertSee('Lihat Event')
            ->assertSee('id="eventModal"', false)
            ->assertSee('data-event-id="', false);
    } finally {
        Schema::dropIfExists('events');
    }
});

it('renders the event page with an empty state when there are no events', function (): void {
    Schema::create('events', function (Blueprint $table): void {
        $table->id();
        $table->string('judul');
        $table->text('deskripsi');
        $table->string('kategori');
        $table->string('kategori_slug');
        $table->string('lokasi')->default('Sumatera Barat');
        $table->string('jadwal')->nullable();
        $table->string('gambar')->nullable();
        $table->boolean('unggulan')->default(false);
        $table->timestamps();
    });

    try {
        $this->get(route('event.index'))
            ->assertOk()
            ->assertSee('Jelajahi Berbagai Event')
            ->assertSee('Belum ada event budaya yang tersedia.');
    } finally {
        Schema::dropIfExists('events');
    }
});

it('renders the musical instruments page from the database', function (): void {
    Schema::create('alat_musiks', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->string('slug')->unique();
        $table->string('kategori');
        $table->string('kategori_slug');
        $table->string('asal')->nullable();
        $table->text('deskripsi');
        $table->text('cara_memainkan');
        $table->string('bahan')->nullable();
        $table->string('gambar')->nullable();
        $table->timestamps();
    });

    try {
        AlatMusik::query()->create([
            'nama' => 'Talempong',
            'slug' => 'talempong',
            'kategori' => 'Alat Musik Pukul',
            'kategori_slug' => 'pukul',
            'asal' => 'Sumatera Barat',
            'deskripsi' => 'Alat musik pukul bernada dari kuningan.',
            'cara_memainkan' => 'Dipukul dengan pemukul kayu berujung bundar.',
            'bahan' => 'Kuningan atau bambu',
            'gambar' => '/images/alat-musik/talempong.jpg',
        ]);
        AlatMusik::query()->create([
            'nama' => 'Saluang',
            'slug' => 'saluang',
            'kategori' => 'Alat Musik Tiup',
            'kategori_slug' => 'tiup',
            'asal' => 'Batusangkar, Tanah Datar',
            'deskripsi' => 'Suling bambu khas Minangkabau.',
            'cara_memainkan' => 'Ditiup dengan teknik pernapasan berkesinambungan.',
            'bahan' => 'Bambu talang',
            'gambar' => '/images/alat-musik/saluang.webp',
        ]);

        $this->get(route('alat-musik.index'))
            ->assertOk()
            ->assertSee('Alat Musik Minangkabau')
            ->assertSee('Talempong')
            ->assertSee('Saluang')
            ->assertSee('Alat Musik Tiup')
            ->assertSee('data-filter="tiup"', false)
            ->assertSee('Batusangkar, Tanah Datar')
            ->assertSee('Lihat Detail')
            ->assertSee('id="alatModal"', false)
            ->assertSee('data-alat-id="', false);
    } finally {
        Schema::dropIfExists('alat_musiks');
    }
});

it('renders the musical instruments page with an empty state when there is no data', function (): void {
    Schema::create('alat_musiks', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->string('slug')->unique();
        $table->string('kategori');
        $table->string('kategori_slug');
        $table->string('asal')->nullable();
        $table->text('deskripsi');
        $table->text('cara_memainkan');
        $table->string('bahan')->nullable();
        $table->string('gambar')->nullable();
        $table->timestamps();
    });

    try {
        $this->get(route('alat-musik.index'))
            ->assertOk()
            ->assertSee('Jelajahi Berbagai Alat Musik')
            ->assertSee('Belum ada data alat musik yang tersedia.');
    } finally {
        Schema::dropIfExists('alat_musiks');
    }
});

it('shows the traditional musical instruments link in the feature menu', function (): void {
    $this->get(route('tentang'))
        ->assertOk()
        ->assertSee('Alat Musik Minangkabau')
        ->assertSee(route('alat-musik.index'), false);
});

it('renders the about page with its purpose and mission', function (): void {
    $this->get(route('tentang'))
        ->assertOk()
        ->assertSee('Tentang RANCAK AI')
        ->assertSee('Misi');
});

it('renders an encyclopedia detail from its slug', function (): void {
    Schema::create('ensiklopedias', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable();
        $table->string('kategori')->nullable();
        $table->timestamps();
    });

    try {
        $entry = Ensiklopedia::query()->create([
            'nama' => 'Rumah Gadang',
            'deskripsi' => "Paragraf pertama.\n\nParagraf kedua.",
            'gambar' => '/images/rumah-gadang.jpg',
            'kategori' => 'Rumah Adat',
        ]);

        $this->get(route('ensiklopedia.show', Str::slug($entry->nama)))
            ->assertOk()
            ->assertSee('Rumah Gadang')
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.');
    } finally {
        Schema::dropIfExists('ensiklopedias');
    }
});

it('redirects guests to login when opening the chat page', function (): void {
    $this->get(route('chat.index'))->assertRedirect(route('login'));
});

it('shows a login prompt on the AI page for guests', function (): void {
    $this->get(route('ai.index'))
        ->assertOk()
        ->assertSee('Masuk terlebih dahulu')
        ->assertSee(route('login'));
});

it('shows the search form and Minangkabau slogans on every page', function (): void {
    $this->get(route('cari'))
        ->assertOk()
        ->assertSee('Cari Budaya Minangkabau')
        ->assertSee('Rancak Bana!')
        ->assertSee('Onde Mande!')
        ->assertSee('name="q"', false);
});

it('renders the ondeh mande welcome intro on every page', function (): void {
    $this->get(route('tentang'))
        ->assertOk()
        ->assertSee('id="welcomeIntro"', false)
        ->assertSee('Salamaik Datang!')
        ->assertSee('Salamaik datang di')
        ->assertSee('welcomeStart', false)
        ->assertSee('rancakWelcomeSeen', false);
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

it('renders the dara mascots on the philosophy detail page', function (): void {
    $item = (object) [
        'judul' => 'Adat Basandi Syarak, Syarak Basandi Kitabullah',
        'kategori' => 'Falsafah Hidup',
        'makna' => 'Adat bersendikan syariat.',
        'deskripsi' => 'Penjelasan falsafah hidup.',
        'gambar' => null,
    ];

    $html = view('filosofi.show', ['item' => $item])->render();

    expect($html)
        ->toContain('filosofi-detail-stage')
        ->toContain('filosofi-mascot--left')
        ->toContain('filosofi-mascot--right')
        ->toContain('class="dara"')
        ->toContain('class="dara-head"')
        ->toContain('class="dara-hands"');
});
