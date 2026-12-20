# RANCAK AI

Platform web berbasis AI untuk literasi budaya Minangkabau. Pengguna dapat bertanya lewat chatbot, membaca ensiklopedia adat, belajar bahasa Minang, memahami filosofi pepatah-petitih, bermain kuis, dan membaca cerita rakyat.

## Deskripsi Produk

RANCAK AI adalah aplikasi web Laravel yang menggabungkan konten budaya Minangkabau dengan bantuan AI. Konten utama disimpan di database (MySQL) dan dapat dijelajahi tanpa login, sedangkan fitur tanya jawab AI memerlukan akun yang sudah masuk.

### Fitur Utama

| Fitur | Halaman | Ringkasan |
| --- | --- | --- |
| Tanya RANCAK AI | `/ai-budaya`, `/chat` | Chatbot budaya Minangkabau berbasis LLM (Groq) dengan konteks data situs dan riwayat percakapan. |
| Ensiklopedia Adat | `/ensiklopedia` | Kumpulan artikel budaya, rumah adat, upacara, dan tradisi Minangkabau beserta halaman detail. |
| Bahasa Minang AI | `/bahasa-minang` | Kamus kosakata Indonesia–Minang dan penerjemah dua arah berbasis kamus. |
| Filosofi Pepatah-Petitih | `/filosofi` | Penjelasan falsafah hidup dan pepatah Minangkabau beserta maknanya. |
| Kuis Budaya | `/kuis` | Kuis pilihan ganda interaktif dengan skor dan pembahasan. |
| Cerita Rakyat | `/cerita` | Cerita rakyat Minangkabau seperti Malin Kundang, Cindua Mato, dan lainnya. |

### Fitur Pendukung

- **Peta Budaya** (`/peta-budaya`): data wilayah persebaran budaya Darek dan Rantau.
- **Event Budaya** (`/event`): daftar kegiatan budaya dengan filter kategori dan modal detail.
- **Alat Musik Minangkabau** (`/alat-musik`): katalog alat musik tradisional seperti Talempong dan Saluang.
- **Pencarian** (`/cari`): pencarian konten budaya di seluruh situs.
- **Autentikasi**: registrasi, login, logout, dashboard tamu untuk pengunjung, dan beranda khusus pengguna yang sudah masuk.
- **REST API**: endpoint JSON untuk ensiklopedia, bahasa, cerita, filosofi, kuis, autentikasi, dan chat AI.

## Teknologi dan Tools

| Kategori | Teknologi |
| --- | --- |
| Bahasa & Framework | PHP >= 8.3, Laravel 13, Blade |
| Database | MySQL / MariaDB (produksi & lokal), SQLite in-memory untuk pengujian |
| Frontend | Tailwind CSS 4, Vite 8, JavaScript vanilla, CSS lama (`public/css/rancak.css`) |
| Aset & Ikon | Font Awesome 6 (CDN), Google Fonts (Playfair Display, Plus Jakarta Sans, Dancing Script) |
| AI | Groq API (endpoint kompatibel OpenAI), model default `openai/gpt-oss-120b` |
| HTTP Client | Laravel HTTP Client (`Illuminate\Support\Facades\Http`) |
| Pengujian | Pest 5 (`pestphp/pest`, `pest-plugin-laravel`) |
| Tools Pengembangan | Composer, npm, Laravel Pint, Laravel Pail, Laravel Boost, Laragon (disarankan di Windows) |

## Petunjuk Instalasi

### Prasyarat

- PHP >= 8.3 dengan ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dll.)
- Composer
- Node.js dan npm
- MySQL atau MariaDB (misalnya melalui Laragon)
- API key Groq untuk fitur chatbot (dapat dibuat di [Groq Console](https://console.groq.com))

### Langkah Instalasi

1. Masuk ke direktori proyek, lalu instal dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Buat file `.env` di root proyek jika belum ada, lalu isi sesuai bagian [Konfigurasi](#konfigurasi-environment-variable).

3. Buat application key:

   ```bash
   php artisan key:generate
   ```

4. Buat database MySQL bernama `rancak_db` (misalnya lewat Laragon, HeidiSQL, atau phpMyAdmin):

   ```sql
   CREATE DATABASE rancak_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Jalankan migrasi dan isi data contoh (ensiklopedia, cerita, kosakata, filosofi, kuis, event, wilayah budaya, alat musik, dan akun demo):

   ```bash
   php artisan migrate --seed
   ```

6. Build aset frontend:

   ```bash
   npm run build
   ```

## Konfigurasi (Environment Variable)

Konfigurasi aplikasi berada di file `.env`. Jangan pernah mengunggah `.env` atau API key ke repositori.

### Variabel Utama

| Variabel | Wajib | Default / Contoh | Keterangan |
| --- | --- | --- | --- |
| `APP_NAME` | Ya | `RANCAK AI` | Nama aplikasi. |
| `APP_ENV` | Ya | `local` | Lingkungan aplikasi (`local`, `production`). |
| `APP_KEY` | Ya | (hasil `key:generate`) | Kunci enkripsi Laravel. |
| `APP_DEBUG` | Tidak | `true` | Tampilkan detail error saat pengembangan. |
| `APP_URL` | Ya | `http://localhost:8000` | Alamat dasar aplikasi. |
| `APP_LOCALE` | Tidak | `id` | Bahasa utama aplikasi. |
| `DB_CONNECTION` | Ya | `mysql` | Driver database. |
| `DB_HOST` | Tidak | `127.0.0.1` | Host MySQL. |
| `DB_PORT` | Tidak | `3306` | Port MySQL. |
| `DB_DATABASE` | Tidak | `rancak_db` | Nama database. |
| `DB_USERNAME` | Tidak | `root` | Username database. |
| `DB_PASSWORD` | Tidak | (kosong) | Password database. |
| `GROQ_API_KEY` | Ya (untuk AI) | — | API key Groq untuk chatbot web (`RancakAi`). Harus diisi agar fitur tanya jawab AI berfungsi. |
| `GROQ_MODEL` | Tidak | `openai/gpt-oss-120b` | Model LLM Groq yang digunakan. |
| `GROQ_URL` | Tidak | `https://api.groq.com/openai/v1/chat/completions` | Endpoint chat completions Groq. |
| `RANCAK_AI_API_KEY` | Tidak | fallback ke `GROQ_API_KEY` | API key untuk endpoint REST `/api/chat/*` (`ChatCompletionService`). |
| `RANCAK_AI_BASE_URL` | Tidak | `https://api.groq.com/openai/v1` | Base URL provider untuk endpoint REST `/api/chat/*`. |
| `RANCAK_AI_MODEL` | Tidak | fallback ke `GROQ_MODEL` | Model untuk endpoint REST `/api/chat/*`. |

Variabel standar Laravel lain (`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`, `LOG_*`, `MAIL_*`, `BROADCAST_CONNECTION`, `VITE_*`) dapat dibiarkan pada nilai bawaan. Pengaturan AI dibaca di `config/services.php` pada kunci `groq` dan `rancak_ai`.

### Contoh `.env`

```env
APP_NAME="RANCAK AI"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rancak_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local

# --- AI (Groq) ---
# Ganti dengan API key Groq milik Anda sendiri
GROQ_API_KEY=isi_api_key_groq_anda
# Opsional:
# GROQ_MODEL=openai/gpt-oss-120b
# GROQ_URL=https://api.groq.com/openai/v1/chat/completions
# RANCAK_AI_API_KEY=
# RANCAK_AI_BASE_URL=https://api.groq.com/openai/v1
# RANCAK_AI_MODEL=
```

Jika `GROQ_API_KEY` kosong, aplikasi tetap berjalan, tetapi chatbot akan membalas pesan bahwa layanan AI belum dikonfigurasi.

## Petunjuk Menjalankan Produk

### Mode Pengembangan

Cara cepat (menjalankan server Laravel, Vite, log, dan antrean sekaligus):

```bash
composer run dev
```

Atau jalankan terpisah di dua terminal:

```bash
# Terminal 1: server aplikasi
php artisan serve
# -> http://localhost:8000

# Terminal 2: Vite dengan hot reload
npm run dev
```

### Mode Produksi

```bash
npm run build
php artisan serve
```

### Akun Demo

Seeder membuat akun demo untuk mencoba fitur yang memerlukan login (chat AI, kuis, beranda pengguna):

- Email: `test@example.com`
- Password: `password`

### Halaman yang Bisa Diakses

- `/` — beranda (dashboard tamu sebelum login, beranda pengguna setelah login)
- `/ensiklopedia`, `/cerita`, `/filosofi`, `/bahasa-minang`, `/kuis`
- `/peta-budaya`, `/event`, `/alat-musik`
- `/ai-budaya` — halaman informasi Tanya RANCAK AI (mengarahkan ke login bila belum masuk)
- `/chat` — percakapan chatbot (memerlukan login)
- `/cari`, `/tentang`, `/bantuan`, `/login`, `/register`

### Pengujian

```bash
php artisan test
# atau
composer test
```

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`), sehingga tidak menyentuh database `rancak_db`.

## Penjelasan Singkat Implementasi AI

### Chatbot Web (`App\Services\RancakAi`)

Chatbot pada halaman `/chat` memakai pendekatan **RAG ringan** tanpa vector database:

1. **Pengambilan konteks** (`konteks()`): pertanyaan di-tokenisasi, kata umum (stopword) dibuang, ditambah sinonim sederhana (misalnya `kuliner` → `makanan`), lalu setiap kata kunci diberi skor kecocokan pada semua tabel konten (`ensiklopedias`, `ceritas`, `filosofis`, `bahasas`, `alat_musiks`, `events`, `wilayah_budayas`, dan `kuis`). Item paling relevan disusun menjadi blok teks berlabel, misalnya `[Ensiklopedia - Rumah Gadang] ...`, hingga batas ±16.000 karakter, lalu ditutup dengan `INDEKS KONTEN SITUS` yang memuat daftar judul seluruh konten. Jika tidak ada kata kunci yang cocok, AI tetap menerima indeks konten situs sebagai acuan.
2. **System prompt** (`promptSistem()`): menjelaskan fitur-fitur situs RANCAK AI, membatasi AI agar hanya membahas budaya Minangkabau dan isi situs, menjawab ringkas dalam bahasa Indonesia tanpa markdown, menjadikan `DATA SITUS` sebagai acuan utama, meminta AI menyebut semua pilihan relevan untuk pertanyaan umum, menyebutkan sumber, serta menolak pertanyaan di luar topik dengan sopan.
3. **Few-shot contoh** (`contohPercakapan()`): menambahkan contoh tanya jawab dengan sitasi sumber dan contoh penolakan pertanyaan di luar topik.
4. **Riwayat percakapan**: 10 pesan terakhir dalam sesi chat disertakan agar jawaban berkesinambungan. Setiap percakapan disimpan di tabel `chat_sessions` dan `chat_messages`, dengan judul otomatis dari 60 karakter pertama pertanyaan.
5. **Pemanggilan model**: request dikirim ke endpoint chat completions Groq dengan `temperature` 0,5, `max_tokens` 800, timeout 25 detik. Jika API key kosong, provider gagal, atau koneksi bermasalah, pengguna menerima pesan fallback berbahasa Indonesia yang ramah dan detail error dicatat ke log.

### REST API Chat (`App\Services\ChatCompletionService`)

Endpoint `/api/chat/*` (dilindungi middleware `auth` dan rate limiter `ai-chat` 20 request/menit) memakai `ChatCompletionService::reply()`:

- Menyusun system prompt dan konteks data situs yang sama melalui `RancakAi::pesanSistem()`, menambahkan 12 pesan terakhir sebagai riwayat, lalu memanggil `/chat/completions` pada provider yang dikonfigurasi lewat `services.rancak_ai`.
- Kegagalan dikonversi menjadi `App\Exceptions\AiProviderException` dengan kode status yang sesuai (503 bila belum dikonfigurasi, 502 bila provider gagal) dan dikembalikan sebagai respons JSON.

### Fitur Non-LLM

- **Bahasa Minang AI**: penerjemah dua arah berbasis kamus dari tabel `bahasas` dengan penggantian kata menggunakan regex (bukan model bahasa).
- **Kuis Budaya**: bank soal dari tabel `kuis`; sesi web menyimpan progres di session, sedangkan REST API mencatat percobaan di `quiz_attempts` dan `quiz_attempt_answers`.
- **Peta Budaya, Event, Alat Musik, dan pencarian**: seluruhnya membaca data dari database.

API key hanya dibaca di sisi server melalui `.env` dan tidak pernah dikirim ke browser; seluruh permintaan ke provider AI dilakukan oleh backend Laravel.
