<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    //

    public function index()
    {
        if (! session()->has('kuis')) {
            $urutan = Kuis::inRandomOrder()->pluck('id')->all();

            if (count($urutan) === 0) {
                return 'Soal kuis belum tersedia.';
            }

            session(['kuis' => [
                'urutan' => $urutan,
                'posisi' => 0,
                'benar' => 0,
                'riwayat' => [],
            ]]);
        }

        $state = session('kuis');

        if ($state['posisi'] >= count($state['urutan'])) {
            return redirect()->route('kuis.hasil');
        }

        $soal = Kuis::findOrFail($state['urutan'][$state['posisi']]);

        return view('kuis.index', [
            'soal' => $soal,
            'posisi' => $state['posisi'] + 1,
            'total' => count($state['urutan']),
        ]);
    }

    public function cek(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|in:a,b,c,d',
        ]);

        $state = session('kuis');

        if (! $state || $state['posisi'] >= count($state['urutan'])) {
            return redirect()->route('kuis.index');
        }

        $soal = Kuis::findOrFail($state['urutan'][$state['posisi']]);
        $benar = $request->jawaban === $soal->jawaban_benar;

        $state['riwayat'][] = [
            'soal_id' => $soal->id,
            'jawaban' => $request->jawaban,
            'benar' => $benar,
        ];

        if ($benar) {
            $state['benar']++;
        }

        $state['posisi']++;

        session(['kuis' => $state]);

        if ($state['posisi'] < count($state['urutan'])) {
            return redirect()->route('kuis.index');
        }

        return redirect()->route('kuis.hasil');
    }

    public function hasil()
    {
        $state = session('kuis');

        if (! $state) {
            return redirect()->route('kuis.index');
        }

        $total = count($state['urutan']);
        $skor = $total > 0 ? round($state['benar'] / $total * 100) : 0;

        $review = [];
        foreach ($state['riwayat'] as $r) {
            $review[] = [
                'soal' => Kuis::find($r['soal_id']),
                'jawaban' => $r['jawaban'],
                'benar' => $r['benar'],
            ];
        }

        return view('kuis.hasil', [
            'benar' => $state['benar'],
            'total' => $total,
            'skor' => $skor,
            'review' => $review,
        ]);
    }

    public function ulang()
    {
        session()->forget('kuis');

        return redirect()->route('kuis.index');
    }
}
