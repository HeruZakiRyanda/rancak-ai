<?php

namespace App\Http\Controllers;

use App\Models\WilayahBudaya;

class WilayahBudayaController extends Controller
{
    public function index()
    {
        $wilayah = WilayahBudaya::query()->orderBy('id')->get();

        return view('pages.peta-budaya.index', [
            'wilayah' => $wilayah,
        ]);
    }
}
