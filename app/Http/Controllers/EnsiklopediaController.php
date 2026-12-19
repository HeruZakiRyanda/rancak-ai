<?php

namespace App\Http\Controllers;

use App\Models\Ensiklopedia;
use Illuminate\Http\Request;

class EnsiklopediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ensiklopedia = Ensiklopedia::latest()->get();
        return view("ensiklopedia.index", ['ensiklopedia' => $ensiklopedia]);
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
    public function show(Ensiklopedia $ensiklopedia)
    {
        //
        return view('ensiklopedia.show', ['item' => $ensiklopedia]);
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
}
