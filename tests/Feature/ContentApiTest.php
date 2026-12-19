<?php

use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Filosofi;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

beforeEach(function (): void {
    Schema::create('ensiklopedias', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable();
        $table->string('kategori')->nullable();
        $table->timestamps();
    });

    Schema::create('bahasas', function (Blueprint $table): void {
        $table->id();
        $table->string('indonesia');
        $table->string('minang');
        $table->string('kategori')->nullable();
        $table->text('contoh')->nullable();
        $table->timestamps();
    });

    Schema::create('ceritas', function (Blueprint $table): void {
        $table->id();
        $table->string('judul');
        $table->text('isi');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });

    Schema::create('filosofis', function (Blueprint $table): void {
        $table->id();
        $table->string('judul');
        $table->text('makna');
        $table->text('deskripsi')->nullable();
        $table->string('kategori')->nullable();
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
});

afterEach(function (): void {
    Schema::dropIfExists('filosofis');
    Schema::dropIfExists('ceritas');
    Schema::dropIfExists('bahasas');
    Schema::dropIfExists('ensiklopedias');
});

it('filters and paginates encyclopedia entries', function (): void {
    Ensiklopedia::factory()->create([
        'nama' => 'Rumah Gadang',
        'kategori' => 'Rumah Adat',
    ]);
    Ensiklopedia::factory()->create([
        'nama' => 'Rangkiang',
        'kategori' => 'Rumah Adat',
    ]);
    Ensiklopedia::factory()->create([
        'nama' => 'Baju Kurung',
        'kategori' => 'Pakaian Adat',
    ]);

    $response = $this->getJson('/api/ensiklopedia?q=Rumah&kategori=Rumah%20Adat&per_page=1');

    $response->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.nama', 'Rumah Gadang');
});

it('returns encyclopedia categories and a single entry', function (): void {
    $entry = Ensiklopedia::factory()->create([
        'nama' => 'Rumah Gadang',
        'kategori' => 'Rumah Adat',
    ]);
    Ensiklopedia::factory()->create([
        'nama' => 'Baju Kurung',
        'kategori' => 'Pakaian Adat',
    ]);

    $this->getJson('/api/ensiklopedia/categories')
        ->assertOk()
        ->assertJsonPath('data.0', 'Pakaian Adat')
        ->assertJsonPath('data.1', 'Rumah Adat');

    $this->getJson("/api/ensiklopedia/{$entry->id}")
        ->assertOk()
        ->assertJsonPath('data.nama', 'Rumah Gadang');
});

it('searches and translates dictionary entries in both directions', function (): void {
    $entry = Bahasa::factory()->create([
        'indonesia' => 'apa kabar',
        'minang' => 'apo kaba',
        'kategori' => 'frasa',
    ]);

    $this->getJson('/api/bahasa?q=apo%20kaba&kategori=frasa')
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.id', $entry->id);

    $this->getJson('/api/bahasa/translate?text=apa%20kabar&direction=indonesia_to_minang')
        ->assertOk()
        ->assertJsonPath('data.translated_text', 'apo kaba');

    $this->getJson('/api/bahasa/translate?text=apo%20kaba&direction=minang_to_indonesia')
        ->assertOk()
        ->assertJsonPath('data.translated_text', 'apa kabar');
});

it('returns 404 when a phrase is not in the dictionary', function (): void {
    $response = $this->getJson('/api/bahasa/translate?text=unknown&direction=indonesia_to_minang');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Terjemahan tidak ditemukan di kamus.');
});

it('searches stories and returns their full details', function (): void {
    $story = Cerita::factory()->create([
        'judul' => 'Malin Kundang',
        'isi' => 'Legenda dari Pantai Air Manis.',
    ]);
    Cerita::factory()->create([
        'judul' => 'Cindua Mato',
        'isi' => 'Hikayat dari Pagaruyuang.',
    ]);

    $this->getJson('/api/cerita?q=Malin')
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.judul', 'Malin Kundang');

    $this->getJson("/api/cerita/{$story->id}")
        ->assertOk()
        ->assertJsonPath('data.isi', 'Legenda dari Pantai Air Manis.');
});

it('filters philosophical sayings by category and search term', function (): void {
    Filosofi::factory()->create([
        'judul' => 'Alam Takambang Jadi Guru',
        'makna' => 'Belajar dari alam dan pengalaman.',
        'kategori' => 'Pepatah Adat',
    ]);
    Filosofi::factory()->create([
        'judul' => 'Adat Basandi Syarak',
        'makna' => 'Falsafah masyarakat Minangkabau.',
        'kategori' => 'Falsafah',
    ]);

    $this->getJson('/api/filosofi?q=Alam&kategori=Pepatah%20Adat')
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.judul', 'Alam Takambang Jadi Guru');

    $this->getJson('/api/filosofi/categories')
        ->assertOk()
        ->assertJsonPath('data.0', 'Falsafah')
        ->assertJsonPath('data.1', 'Pepatah Adat');
});

it('returns 422 when the page size exceeds the allowed limit', function (): void {
    $response = $this->getJson('/api/cerita?per_page=100');

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['per_page']);
});
