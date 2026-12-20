<?php

namespace App\Http\Controllers;

use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Filosofi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencarianController extends Controller
{
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $hasil = null;

        if ($q !== '') {
            $pola = '%'.$q.'%';

            $hasil = [
                'ensiklopedia' => Ensiklopedia::query()
                    ->where(function ($query) use ($pola) {
                        $query->where('nama', 'like', $pola)
                            ->orWhere('deskripsi', 'like', $pola)
                            ->orWhere('kategori', 'like', $pola);
                    })
                    ->get(),
                'cerita' => Cerita::query()
                    ->where(function ($query) use ($pola) {
                        $query->where('judul', 'like', $pola)
                            ->orWhere('isi', 'like', $pola);
                    })
                    ->get(),
                'filosofi' => Filosofi::query()
                    ->where(function ($query) use ($pola) {
                        $query->where('judul', 'like', $pola)
                            ->orWhere('makna', 'like', $pola)
                            ->orWhere('deskripsi', 'like', $pola)
                            ->orWhere('kategori', 'like', $pola);
                    })
                    ->get(),
                'bahasa' => Bahasa::query()
                    ->where(function ($query) use ($pola) {
                        $query->where('indonesia', 'like', $pola)
                            ->orWhere('minang', 'like', $pola)
                            ->orWhere('kategori', 'like', $pola);
                    })
                    ->get(),
            ];
        }

        return view('pencarian.index', [
            'q' => $q,
            'hasil' => $hasil,
        ]);
    }
}
