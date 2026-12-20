<?php

namespace App\Http\Controllers;

use App\Models\AlatMusik;

class AlatMusikController extends Controller
{
    public function index()
    {
        $alatMusik = AlatMusik::query()
            ->orderBy('id')
            ->get();

        return view('pages.alat-musik.index', [
            'alatMusik' => $alatMusik,
        ]);
    }
}
