<?php

use App\Models\AlatMusik;
use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Event;
use App\Models\Filosofi;
use App\Models\Kuis;
use App\Models\WilayahBudaya;
use App\Services\RancakAi;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    buatTabelBudaya();

    foreach ([
        ['nama' => 'Rendang', 'kategori' => 'Makanan', 'deskripsi' => 'Rendang adalah hidangan lauk berbahan dasar daging dengan bumbu rempah.'],
        ['nama' => 'Sate Padang', 'kategori' => 'Makanan', 'deskripsi' => 'Sate Padang adalah sate dengan kuah bumbu rempah khas Sumatera Barat.'],
        ['nama' => 'Rumah Gadang', 'kategori' => 'Rumah Adat', 'deskripsi' => 'Rumah Gadang adalah rumah adat Minangkabau beratap gonjong.'],
    ] as $data) {
        Ensiklopedia::query()->create($data);
    }
    foreach ([
        ['judul' => 'Malin Kundang', 'isi' => 'Malin Kundang adalah cerita rakyat tentang anak yang durhaka kepada ibunya.'],
        ['judul' => 'Cindua Mato', 'isi' => 'Cindua Mato adalah kisah hulubalang kerajaan Pagaruyung.'],
    ] as $data) {
        Cerita::query()->create($data);
    }
    Filosofi::query()->create([
        'judul' => 'Alam Takambang Jadi Guru',
        'kategori' => 'Falsafah Hidup',
        'makna' => 'Alam adalah guru bagi manusia.',
        'deskripsi' => 'Falsafah Minangkabau tentang belajar dari alam.',
    ]);
    foreach ([
        ['indonesia' => 'rumah', 'minang' => 'rumah', 'kategori' => 'kata benda', 'contoh' => 'Rumah gadang.'],
        ['indonesia' => 'terima kasih', 'minang' => 'tarimo kasih', 'kategori' => 'frasa', 'contoh' => null],
    ] as $data) {
        Bahasa::query()->create($data);
    }
    AlatMusik::query()->create([
        'nama' => 'Talempong',
        'slug' => 'talempong',
        'kategori' => 'Alat Musik Pukul',
        'kategori_slug' => 'pukul',
        'asal' => 'Sumatera Barat',
        'deskripsi' => 'Talempong adalah alat musik pukul tradisional Minangkabau.',
        'cara_memainkan' => 'Dipukul dengan pemukul kayu.',
        'bahan' => 'Kuningan atau bambu',
        'gambar' => null,
    ]);
    Event::query()->create([
        'judul' => 'Festival Kuliner Minang',
        'deskripsi' => 'Kegiatan budaya Minangkabau yang menampilkan aneka kuliner.',
        'kategori' => 'Festival Budaya',
        'kategori_slug' => 'festival',
        'lokasi' => 'Padang',
        'jadwal' => 'Jadwal menyusul',
        'gambar' => null,
        'unggulan' => false,
    ]);
    WilayahBudaya::query()->create([
        'nama' => 'Luhak Tanah Datar',
        'slug' => 'tanah-datar',
        'jenis' => 'darek',
        'label' => 'Luhak',
        'deskripsi' => 'Pusat Luhak Nan Tigo di sekitar Gunung Marapi.',
        'daerah' => 'Batusangkar, Pagaruyung',
    ]);
    Kuis::query()->create([
        'pertanyaan' => 'Rumah adat suku Minangkabau disebut...',
        'pilihan_a' => 'Rumah Gadang',
        'pilihan_b' => 'Rumah Joglo',
        'pilihan_c' => 'Rumah Honai',
        'pilihan_d' => 'Rumah Limas',
        'jawaban_benar' => 'a',
        'pembahasan' => 'Rumah Gadang adalah rumah adat khas Minangkabau.',
    ]);
});

afterEach(function (): void {
    hapusTabelBudaya();
});

it('menyusun konteks dari semua jenis konten situs sesuai pertanyaan', function (): void {
    $ai = app(RancakAi::class);

    expect($ai->konteks('Apa makanan khas Minangkabau?'))
        ->toContain('[Ensiklopedia - Rendang')
        ->toContain('[Ensiklopedia - Sate Padang');

    expect($ai->konteks('Apa saja kuliner khas Minang?'))
        ->toContain('[Ensiklopedia - Rendang');

    expect($ai->konteks('Ceritakan Malin Kundang'))
        ->toContain('[Cerita - Malin Kundang]');

    expect($ai->konteks('Apa makna falsafah Alam Takambang Jadi Guru?'))
        ->toContain('[Filosofi - Alam Takambang Jadi Guru');

    expect($ai->konteks('Apa itu Talempong?'))
        ->toContain('[Alat Musik - Talempong');

    expect($ai->konteks('Event budaya apa saja?'))
        ->toContain('[Event - Festival Kuliner Minang');

    expect($ai->konteks('Apa itu Luhak Tanah Datar?'))
        ->toContain('[Peta Budaya - Luhak Tanah Datar');

    expect($ai->konteks('Apa arti kata rumah dalam bahasa Minang?'))
        ->toContain('[Bahasa] rumah = rumah');

    expect($ai->konteks('Apa saja soal kuis?'))
        ->toContain('[Kuis] Soal:');

    expect($ai->konteks('Jelaskan budaya Minangkabau'))
        ->toContain('INDEKS KONTEN SITUS')
        ->toContain('Rendang, Rumah Gadang, Sate Padang');
});

it('mengirim data situs yang relevan ke model saat menjawab pertanyaan', function (): void {
    Http::preventStrayRequests();
    Http::fake([
        'api.groq.test/*' => Http::response([
            'choices' => [
                ['message' => ['content' => 'Makanan khas Minangkabau antara lain Rendang dan Sate Padang.']],
            ],
        ]),
    ]);
    config([
        'services.groq.key' => 'test-key',
        'services.groq.url' => 'https://api.groq.test/chat/completions',
        'services.groq.model' => 'test-model',
    ]);

    $jawaban = app(RancakAi::class)->tanya('Apa makanan khas Minangkabau?');

    expect($jawaban)->toContain('Rendang');

    Http::assertSent(function (Request $request): bool {
        $sistem = collect($request->data()['messages'])->firstWhere('role', 'system')['content'] ?? '';

        return str_contains($sistem, 'DATA SITUS')
            && str_contains($sistem, '[Ensiklopedia - Rendang')
            && str_contains($sistem, '[Ensiklopedia - Sate Padang');
    });
});
