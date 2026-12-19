<?php

namespace App\Http\Controllers;

use App\Models\Bahasa;
use Illuminate\Http\Request;

class BahasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $bahasa = Bahasa::latest()->get();

        return view('bahasa.index', ['bahasa' => $bahasa]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Bahasa $bahasa)
    {
        //
        return view('bahasa.show', ['item' => $bahasa]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function terjemahkan(Request $request)
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:1000'],
            'arah' => ['required', 'in:id,minang'],
        ]);

        $dari = $data['arah'] === 'id' ? 'indonesia' : 'minang';
        $ke = $data['arah'] === 'id' ? 'minang' : 'indonesia';

        $kamus = Bahasa::pluck($ke, $dari)->all();

        if (empty($kamus)) {
            return back()->withErrors(['teks' => 'Kamus bahasa belum tersedia.']);
        }

        // frasa terpanjang dulu: "apa kabar" sebelum "apa"
        uksort($kamus, fn ($a, $b) => strlen($b) <=> strlen($a));

        $pola = '/\b('.implode('|', array_map(fn ($k) => preg_quote($k, '/'), array_keys($kamus))).')\b/iu';

        $hasil = preg_replace_callback(
            $pola,
            fn ($m) => $kamus[strtolower($m[0])] ?? $m[0],
            $data['teks']
        );

        return view('bahasa.terjemahkan', [
            'teks' => $data['teks'],
            'hasil' => $hasil,
            'arah' => $data['arah'],
        ]);
    }
}
