<?php

namespace App\Http\Controllers;

use App\Models\Filosofi;
use Illuminate\Http\Request;

class FilosofiController extends Controller
{
    //
    public function index(){
        $filosofi = Filosofi::latest()->get();
        return view("filosofi.index", ['filosofi' => $filosofi]);
    }

    public function show(Filosofi $filosofi)
    {
        //
        return view('filosofi.show', ['item' => $filosofi]);
    }
}
