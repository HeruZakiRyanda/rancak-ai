<?php

namespace App\Services;

use App\Models\AlatMusik;
use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Event;
use App\Models\Filosofi;
use App\Models\Kuis;
use App\Models\WilayahBudaya;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class RancakAi
{
    public function tanya(string $pertanyaan, array $riwayat = []): string
    {
        $key = config('services.groq.key');

        if (! is_string($key) || trim($key) === '') {
            return 'Maaf, layanan AI belum dikonfigurasi. Tambahkan GROQ_API_KEY di file .env.';
        }

        $messages = array_merge(
            [['role' => 'system', 'content' => $this->pesanSistem($pertanyaan)]],
            $this->contohPercakapan(),
        );

        foreach ($riwayat as $pesan) {
            $messages[] = [
                'role' => $pesan->role === 'user' ? 'user' : 'assistant',
                'content' => $pesan->content,
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $pertanyaan];

        try {
            $respons = Http::withToken($key)
                ->acceptJson()
                ->timeout(25)
                ->connectTimeout(5)
                ->post(config('services.groq.url'), [
                    'model' => config('services.groq.model'),
                    'messages' => $messages,
                    'temperature' => 0.5,
                    'max_tokens' => 800,
                ]);

            if (! $respons->successful()) {
                Log::warning('Groq gagal.', ['status' => $respons->status()]);
                return 'Maaf, layanan AI sedang bermasalah. Coba lagi sebentar.';
            }

            $isi = $respons->json('choices.0.message.content');

            return is_string($isi) && trim($isi) !== ''
                ? trim($isi)
                : 'Maaf, Rancak AI tidak memberikan jawaban.';
        } catch (Throwable $e) {
            Log::warning('Gagal menghubungi Groq.', ['message' => $e->getMessage()]);
            return 'Maaf, tidak dapat terhubung ke layanan AI. Periksa koneksi internet.';
        }
    }

    public function pesanSistem(string $pertanyaan): string
    {
        return $this->promptSistem($this->konteks($pertanyaan));
    }

    /**
     * Cari potongan konten situs yang relevan dengan pertanyaan (RAG ringan).
     */
    public function konteks(string $pertanyaan): string
    {
        $kunci = $this->kataKunci($pertanyaan);
        $tanya = Str::lower($pertanyaan);
        $ada = fn (array $istilah): bool => Str::contains($tanya, $istilah);

        $sumber = [
            [
                'data' => Ensiklopedia::query()->orderBy('nama')->get(),
                'kolom' => ['nama' => 6, 'kategori' => 5, 'deskripsi' => 1],
                'semua' => $ada(['ensiklopedia']),
                'format' => fn (Ensiklopedia $e, bool $rinci): string => '[Ensiklopedia - '.$e->nama.' | Kategori: '.($e->kategori ?: 'Umum').'] '
                    .Str::limit((string) $e->deskripsi, $rinci ? 1200 : 300),
            ],
            [
                'data' => Cerita::query()->orderBy('judul')->get(),
                'kolom' => ['judul' => 8, 'isi' => 1],
                'semua' => $ada(['cerita', 'legenda', 'kisah', 'dongeng']),
                'format' => fn (Cerita $e, bool $rinci): string => '[Cerita - '.$e->judul.'] '
                    .Str::limit((string) $e->isi, $rinci ? 2400 : 450),
            ],
            [
                'data' => Filosofi::query()->orderBy('judul')->get(),
                'kolom' => ['judul' => 8, 'kategori' => 4, 'makna' => 3, 'deskripsi' => 1],
                'semua' => $ada(['filosofi', 'falsafah', 'pepatah', 'petitih', 'peribahasa']),
                'format' => fn (Filosofi $e, bool $rinci): string => '[Filosofi - '.$e->judul.' | Kategori: '.($e->kategori ?: 'Falsafah').'] Makna: '.$e->makna.' '
                    .Str::limit((string) $e->deskripsi, $rinci ? 700 : 220),
            ],
            [
                'data' => AlatMusik::query()->orderBy('nama')->get(),
                'kolom' => ['nama' => 8, 'kategori' => 5, 'asal' => 3, 'bahan' => 2, 'cara_memainkan' => 2, 'deskripsi' => 1],
                'semua' => $ada(['alat musik', 'musik', 'instrumen']),
                'format' => fn (AlatMusik $e, bool $rinci): string => '[Alat Musik - '.$e->nama.' | '.$e->kategori.']'
                    .($e->asal ? ' Asal: '.$e->asal.'.' : '')
                    .($e->bahan ? ' Bahan: '.$e->bahan.'.' : '')
                    .' Cara memainkan: '.$e->cara_memainkan.'. '
                    .Str::limit((string) $e->deskripsi, $rinci ? 500 : 180),
            ],
            [
                'data' => Event::query()->orderBy('judul')->get(),
                'kolom' => ['judul' => 8, 'kategori' => 5, 'lokasi' => 3, 'deskripsi' => 1],
                'semua' => $ada(['event', 'acara', 'festival', 'kegiatan']),
                'format' => fn (Event $e, bool $rinci): string => '[Event - '.$e->judul.' | '.$e->kategori.'] Lokasi: '.$e->lokasi.'. Jadwal: '.($e->jadwal ?: 'belum diumumkan').'. '
                    .Str::limit((string) $e->deskripsi, $rinci ? 450 : 180),
            ],
            [
                'data' => WilayahBudaya::query()->orderBy('nama')->get(),
                'kolom' => ['nama' => 8, 'label' => 4, 'jenis' => 3, 'daerah' => 3, 'deskripsi' => 1],
                'semua' => $ada(['peta budaya', 'peta', 'wilayah', 'luhak', 'rantau']),
                'format' => fn (WilayahBudaya $e, bool $rinci): string => '[Peta Budaya - '.$e->nama.' | '.($e->label ?: $e->jenis).'] Daerah: '.($e->daerah ?: '-').'. '
                    .Str::limit((string) $e->deskripsi, $rinci ? 450 : 180),
            ],
            [
                'data' => Kuis::query()->orderBy('id')->get(),
                'kolom' => ['pertanyaan' => 5, 'pembahasan' => 2],
                'semua' => $ada(['kuis', 'soal']),
                'format' => fn (Kuis $e, bool $rinci): string => '[Kuis] Soal: '.$e->pertanyaan.' A. '.$e->pilihan_a.'; B. '.$e->pilihan_b.'; C. '.$e->pilihan_c.'; D. '.$e->pilihan_d.'. Jawaban: '.Str::upper((string) $e->jawaban_benar).'. Pembahasan: '.Str::limit((string) $e->pembahasan, $rinci ? 350 : 160),
            ],
        ];

        $kandidat = [];

        foreach ($sumber as $urutan => $s) {
            foreach ($s['data'] as $item) {
                $skor = 0;
                foreach ($kunci as $k) {
                    foreach ($s['kolom'] as $kolom => $bobot) {
                        $nilai = (string) $item->{$kolom};
                        if ($nilai !== '' && mb_stripos($nilai, $k) !== false) {
                            $skor += $bobot;
                        }
                    }
                }

                if ($skor === 0 && ! $s['semua']) {
                    continue;
                }

                $kandidat[] = [
                    'skor' => $skor,
                    'urutan' => $urutan,
                    'teks' => ($s['format'])($item, $skor >= 3),
                ];
            }
        }

        $bahasa = Bahasa::query()->orderBy('indonesia')->get();
        $cocokBahasa = $bahasa->filter(function (Bahasa $b) use ($kunci): bool {
            foreach ($kunci as $k) {
                if (mb_stripos($b->indonesia, $k) !== false || mb_stripos($b->minang, $k) !== false) {
                    return true;
                }
            }

            return false;
        });
        $tampilkanSemuaBahasa = $ada(['kamus', 'kosakata', 'bahasa minang', 'terjemah', 'translate']);
        $daftarBahasa = $cocokBahasa->isNotEmpty() ? $cocokBahasa : ($tampilkanSemuaBahasa ? $bahasa : collect());

        foreach ($daftarBahasa as $item) {
            $kandidat[] = [
                'skor' => $cocokBahasa->isNotEmpty() ? 4 : 0,
                'urutan' => count($sumber),
                'teks' => $this->formatBahasa($item),
            ];
        }

        usort($kandidat, fn (array $a, array $b): int => [$b['skor'], $a['urutan']] <=> [$a['skor'], $b['urutan']]);

        $bagian = [];
        $sisa = 16000;

        foreach ($kandidat as $baris) {
            $panjang = mb_strlen($baris['teks']);
            if ($panjang <= $sisa) {
                $bagian[] = $baris['teks'];
                $sisa -= $panjang;
            }
        }

        $indeks = $this->indeksSitus();
        if ($indeks !== '') {
            $bagian[] = $indeks;
        }

        return implode("\n\n", $bagian);
    }

    /**
     * @return array<int, string>
     */
    private function kataKunci(string $pertanyaan): array
    {
        $berhenti = [
            'apa', 'apakah', 'itu', 'ini', 'siapa', 'bagaimana', 'gimana', 'berapa', 'kapan', 'dimana', 'mana',
            'mengapa', 'kenapa', 'yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'tentang', 'dalam',
            'dengan', 'pada', 'oleh', 'sebagai', 'adalah', 'ialah', 'jelaskan', 'sebutkan', 'ceritakan',
            'arti', 'maksud', 'bahasa', 'minang', 'minangkabau', 'saya', 'aku', 'kamu', 'kau', 'dia',
            'mereka', 'kita', 'kami', 'tahu', 'tau', 'bisa', 'boleh', 'tolong', 'sebut', 'saja', 'sajakah',
            'macam', 'jenis', 'contoh', 'daftar', 'web', 'website', 'situs', 'aplikasi', 'fitur', 'halaman',
            'rancak', 'ai', 'khas', 'khasnya', 'cara', 'secara', 'lebih', 'lanjut', 'dong', 'kak', 'min',
            'info', 'informasi', 'penjelasan', 'mengenai', 'seperti', 'punya', 'ada', 'adakah', 'banyak',
            'beberapa', 'semua', 'seluruh', 'lain', 'lainnya', 'buat', 'bagi', 'tentangnya', 'kah', 'lah',
        ];

        $sinonim = [
            'kuliner' => ['makanan'],
            'masakan' => ['makanan'],
            'pakaian' => ['baju'],
            'baju' => ['pakaian'],
            'legenda' => ['cerita'],
            'kisah' => ['cerita'],
            'dongeng' => ['cerita'],
            'falsafah' => ['filosofi'],
            'pepatah' => ['filosofi', 'falsafah'],
            'petitih' => ['filosofi', 'falsafah'],
            'peribahasa' => ['filosofi', 'pepatah'],
            'instrumen' => ['alat musik'],
        ];

        $kata = collect(preg_split('/[^\p{L}]+/u', Str::lower($pertanyaan)))
            ->filter(fn ($k) => mb_strlen($k) >= 3)
            ->unique();

        $kunci = [];

        foreach ($kata as $k) {
            if (in_array($k, $berhenti, true)) {
                continue;
            }

            $kunci[] = $k;

            if (str_ends_with($k, 'nya') && mb_strlen($k) >= 6) {
                $dasar = mb_substr($k, 0, -3);
                if (! in_array($dasar, $berhenti, true)) {
                    $kunci[] = $dasar;
                }
            }

            foreach ($sinonim[$k] ?? [] as $s) {
                $kunci[] = $s;
            }
        }

        return array_values(array_unique($kunci));
    }

    private function formatBahasa(Bahasa $item): string
    {
        $contoh = $item->contoh ? " Contoh: {$item->contoh}" : '';

        return "[Bahasa] {$item->indonesia} = {$item->minang} ({$item->kategori}).{$contoh}";
    }

    private function indeksSitus(): string
    {
        $kelompok = [
            'Ensiklopedia' => Ensiklopedia::query()->orderBy('nama')->pluck('nama')->all(),
            'Cerita' => Cerita::query()->orderBy('judul')->pluck('judul')->all(),
            'Filosofi' => Filosofi::query()->orderBy('judul')->pluck('judul')->all(),
            'Alat Musik' => AlatMusik::query()->orderBy('nama')->pluck('nama')->all(),
            'Event' => Event::query()->orderBy('judul')->pluck('judul')->all(),
            'Peta Budaya' => WilayahBudaya::query()->orderBy('nama')->pluck('nama')->all(),
        ];

        $baris = [];
        foreach ($kelompok as $label => $daftar) {
            if ($daftar !== []) {
                $baris[] = "- {$label}: ".implode(', ', $daftar);
            }
        }

        $bahasa = Bahasa::query()->count();
        if ($bahasa > 0) {
            $baris[] = "- Bahasa: {$bahasa} kosakata Indonesia-Minang tersedia di fitur Bahasa Minang AI";
        }

        $kuis = Kuis::query()->count();
        if ($kuis > 0) {
            $baris[] = "- Kuis Budaya: {$kuis} soal pilihan ganda tersedia";
        }

        if ($baris === []) {
            return '';
        }

        return "INDEKS KONTEN SITUS (judul lain yang tersedia di web):\n".implode("\n", $baris);
    }

    private function promptSistem(string $konteks): string
    {
        $aturan = <<<'TEXT'
Kamu adalah Rancak AI, asisten budaya Minangkabau sekaligus pemandu konten di situs RANCAK AI.

Tentang situs RANCAK AI:
- Tanya RANCAK AI: chatbot budaya Minangkabau.
- Ensiklopedia: artikel rumah adat, pakaian adat, senjata, makanan, kain tradisional, dan corak tradisional Minangkabau.
- Bahasa Minang AI: kamus kosakata Indonesia-Minang dan penerjemah dua arah.
- Filosofi Adat: falsafah hidup dan pepatah-petitih Minangkabau.
- Cerita: cerita rakyat Minangkabau.
- Kuis Budaya: kuis pilihan ganda tentang budaya Minangkabau.
- Peta Budaya: wilayah persebaran adat (Luhak dan Rantau) di Sumatera Barat.
- Event Budaya: daftar dan jadwal kegiatan budaya Minangkabau.
- Alat Musik Minangkabau: katalog alat musik tradisional.
- Pencarian: mencari konten budaya di seluruh situs.

Aturan:
1. Jawab dalam bahasa Indonesia yang ramah dan ringkas (maksimal 4 paragraf). Gunakan teks biasa tanpa format markdown (jangan memakai **, *, #, atau backtick); daftar boleh ditulis bernomor atau dengan tanda strip di awal baris.
2. Gunakan DATA SITUS di bawah sebagai acuan utama. DATA SITUS berisi konten nyata yang ada di situs RANCAK AI.
3. Jawab semua pertanyaan seputar isi situs dan budaya Minangkabau selengkap mungkin. Jika pertanyaan bersifat umum (misalnya "apa saja makanan khas Minangkabau?"), sebutkan semua pilihan relevan yang ada di DATA SITUS.
4. Jangan mengatakan informasi belum tersedia jika informasinya ada di DATA SITUS atau INDEKS KONTEN SITUS. Jika benar-benar tidak ada di sana, katakan dengan jujur bahwa informasi tersebut belum tersedia di Rancak AI. Jangan mengarang fakta, angka, atau nama tokoh.
5. Jika memakai DATA SITUS, sebutkan sumbernya, contoh: (Sumber: Ensiklopedia - Rumah Gadang).
6. Jika pertanyaan di luar topik budaya Minangkabau dan RANCAK AI, tolak dengan sopan dan arahkan kembali ke topik budaya Minangkabau.
TEXT;

        if (trim($konteks) === '') {
            return $aturan."\n\nDATA SITUS: (tidak ada data yang cocok untuk pertanyaan ini)";
        }

        return $aturan."\n\nDATA SITUS:\n".$konteks;
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    private function contohPercakapan(): array
    {
        return [
            ['role' => 'user', 'content' => 'Apa itu Rumah Gadang?'],
            ['role' => 'assistant', 'content' => 'Rumah Gadang adalah rumah adat Minangkabau yang beratap gonjong menyerupai tanduk kerbau. Rumah ini milik kaum dan diwariskan menurut garis keturunan ibu. (Sumber: Ensiklopedia - Rumah Gadang)'],
            ['role' => 'user', 'content' => 'Apa saja makanan khas Minangkabau?'],
            ['role' => 'assistant', 'content' => "Makanan khas Minangkabau yang tercatat di Rancak AI antara lain:\n1. Rendang - hidangan lauk berbahan dasar daging dengan bumbu rempah. (Sumber: Ensiklopedia - Rendang)\n2. Sala lauak - gorengan khas Pariaman berbahan dasar tepung beras dan ikan asin. (Sumber: Ensiklopedia - Sala lauak)\n3. Sate Padang - sate dengan kuah bumbu rempah khas Sumatera Barat. (Sumber: Ensiklopedia - Sate Padang)\n\nMasih ada Pinyaram, Lamang, Balado Bilih, dan Kue Singgang. Sebut nama makanannya jika ingin penjelasan lengkap."],
            ['role' => 'user', 'content' => 'Siapa presiden pertama Indonesia?'],
            ['role' => 'assistant', 'content' => 'Maaf, Rancak AI khusus membahas budaya Minangkabau. Silakan tanyakan tentang adat, bahasa, sejarah, atau kuliner Minangkabau.'],
        ];
    }
}
