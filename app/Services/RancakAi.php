<?php

namespace App\Services;

use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Filosofi;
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
            [['role' => 'system', 'content' => $this->promptSistem($this->konteks($pertanyaan))]],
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

    /**
     * Cari potongan data situs yang relevan dengan pertanyaan (RAG ringan).
     */
    public function konteks(string $pertanyaan): string
    {
        $kata = collect(preg_split('/[^\p{L}]+/u', Str::lower($pertanyaan)))
            ->filter(fn ($k) => mb_strlen($k) >= 3)
            ->unique()
            ->values();

        if ($kata->isEmpty()) {
            return '';
        }

        $berhenti = [
            'apa', 'apakah', 'itu', 'ini', 'siapa', 'bagaimana', 'gimana', 'berapa', 'kapan', 'dimana', 'mana',
            'mengapa', 'kenapa', 'yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'tentang', 'dalam',
            'dengan', 'pada', 'oleh', 'sebagai', 'adalah', 'ialah', 'jelaskan', 'sebutkan', 'ceritakan',
            'arti', 'maksud', 'bahasa', 'minang', 'minangkabau', 'saya', 'aku', 'kamu', 'kau', 'dia',
            'mereka', 'kita', 'kami', 'tahu', 'tau', 'bisa', 'boleh', 'tolong', 'sebut',
        ];

        $kunci = $kata
            ->filter(fn ($k) => mb_strlen($k) >= 4 && ! in_array($k, $berhenti, true))
            ->take(8)
            ->values()
            ->all();
        $bagian = [];

        if (! empty($kunci)) {
            $ensiklopedia = Ensiklopedia::query()
                ->where(function ($q) use ($kunci) {
                    foreach ($kunci as $k) {
                        $q->orWhere('nama', 'like', "%{$k}%")
                            ->orWhere('deskripsi', 'like', "%{$k}%");
                    }
                })->limit(2)->get();

            foreach ($ensiklopedia as $item) {
                $bagian[] = "[Ensiklopedia - {$item->nama}] " . Str::limit((string) $item->deskripsi, 500);
            }

            $cerita = Cerita::query()
                ->where(function ($q) use ($kunci) {
                    foreach ($kunci as $k) {
                        $q->orWhere('judul', 'like', "%{$k}%")
                            ->orWhere('isi', 'like', "%{$k}%");
                    }
                })->limit(2)->get();

            foreach ($cerita as $item) {
                $bagian[] = "[Cerita - {$item->judul}] " . Str::limit((string) $item->isi, 500);
            }

            $filosofi = Filosofi::query()
                ->where(function ($q) use ($kunci) {
                    foreach ($kunci as $k) {
                        $q->orWhere('judul', 'like', "%{$k}%")
                            ->orWhere('makna', 'like', "%{$k}%")
                            ->orWhere('deskripsi', 'like', "%{$k}%");
                    }
                })->limit(2)->get();

            foreach ($filosofi as $item) {
                $bagian[] = "[Filosofi - {$item->judul}] {$item->makna} " . Str::limit((string) $item->deskripsi, 400);
            }
        }

        $bahasa = Bahasa::query()
            ->where(function ($q) use ($kata) {
                $q->whereIn('indonesia', $kata->all())
                    ->orWhereIn('minang', $kata->all());
            })->limit(5)->get();

        foreach ($bahasa as $item) {
            $contoh = $item->contoh ? " Contoh: {$item->contoh}" : '';
            $bagian[] = "[Bahasa] {$item->indonesia} = {$item->minang} ({$item->kategori}).{$contoh}";
        }

        return implode("\n\n", $bagian);
    }

    private function promptSistem(string $konteks): string
    {
        $aturan = <<<'TEXT'
Kamu adalah Rancak AI, asisten budaya Minangkabau di situs RANCAK AI.

Aturan:
1. Jawab dalam bahasa Indonesia yang ramah dan ringkas (maksimal 3 paragraf).
2. Hanya jawab pertanyaan seputar adat, budaya, sejarah, tokoh, bahasa, kuliner, dan tradisi Minangkabau.
3. Gunakan DATA SITUS di bawah sebagai acuan utama. Jika informasinya tidak ada di sana dan kamu tidak yakin, katakan dengan jujur bahwa informasi tersebut belum tersedia di Rancak AI. Jangan mengarang fakta, angka, atau nama tokoh.
4. Jika memakai DATA SITUS, sebutkan sumbernya, contoh: (Sumber: Ensiklopedia - Rumah Gadang).
5. Jika pertanyaan di luar topik Minangkabau, tolak dengan sopan dan arahkan kembali ke topik budaya Minangkabau.
TEXT;

        if (trim($konteks) === '') {
            return $aturan . "\n\nDATA SITUS: (tidak ada data yang cocok untuk pertanyaan ini)";
        }

        return $aturan . "\n\nDATA SITUS:\n" . $konteks;
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    private function contohPercakapan(): array
    {
        return [
            ['role' => 'user', 'content' => 'Apa itu Rumah Gadang?'],
            ['role' => 'assistant', 'content' => 'Rumah Gadang adalah rumah adat Minangkabau yang beratap gonjong menyerupai tanduk kerbau. Rumah ini milik kaum dan diwariskan menurut garis keturunan ibu. (Sumber: Ensiklopedia - Rumah Gadang)'],
            ['role' => 'user', 'content' => 'Siapa presiden pertama Indonesia?'],
            ['role' => 'assistant', 'content' => 'Maaf, Rancak AI khusus membahas budaya Minangkabau. Silakan tanyakan tentang adat, bahasa, sejarah, atau kuliner Minangkabau.'],
        ];
    }
}
