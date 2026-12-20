<?php

namespace App\Http\Controllers;

use App\Models\Bahasa;
use App\Models\Cerita;
use App\Models\Ensiklopedia;
use App\Models\Filosofi;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $kataList = Bahasa::query()->orderBy('id')->get();

        $data = [
            'statistik' => [
                ['label' => 'Artikel Budaya', 'nilai' => Ensiklopedia::query()->count(), 'ikon' => 'fa-book-open'],
                ['label' => 'Filosofi Adat', 'nilai' => Filosofi::query()->count(), 'ikon' => 'fa-scroll'],
                ['label' => 'Cerita Rakyat', 'nilai' => Cerita::query()->count(), 'ikon' => 'fa-book'],
                ['label' => 'Kosakata Minang', 'nilai' => $kataList->count(), 'ikon' => 'fa-language'],
            ],
            'ensiklopediaPilihan' => Ensiklopedia::query()->latest()->take(3)->get(),
        ];

        if (auth()->guest()) {
            return view('pages.dashboard-tamu', $data);
        }

        $kataHariIni = $kataList->isNotEmpty()
            ? $kataList[now()->dayOfYear % $kataList->count()]
            : null;

        return view('pages.beranda', [
            ...$data,
            'pepatah' => Filosofi::query()->orderBy('id')->take(4)->get(['id', 'judul', 'makna']),
            'kataHariIni' => $kataHariIni,
        ]);
    }
}
