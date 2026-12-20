<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function buatTabelBudaya(): void
{
    Schema::create('ensiklopedias', function (Blueprint $table): void {
        $table->id();
        $table->string('nama');
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable();
        $table->string('kategori')->nullable();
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

    Schema::create('ceritas', function (Blueprint $table): void {
        $table->id();
        $table->string('judul');
        $table->text('isi');
        $table->string('gambar')->nullable();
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

    Schema::create('kuis', function (Blueprint $table): void {
        $table->id();
        $table->string('pertanyaan');
        $table->string('pilihan_a');
        $table->string('pilihan_b');
        $table->string('pilihan_c');
        $table->string('pilihan_d');
        $table->string('jawaban_benar');
        $table->text('pembahasan')->nullable();
        $table->timestamps();
    });
}

function hapusTabelBudaya(): void
{
    Schema::dropIfExists('ensiklopedias');
    Schema::dropIfExists('filosofis');
    Schema::dropIfExists('ceritas');
    Schema::dropIfExists('bahasas');
    Schema::dropIfExists('alat_musiks');
    Schema::dropIfExists('events');
    Schema::dropIfExists('wilayah_budayas');
    Schema::dropIfExists('kuis');
}
