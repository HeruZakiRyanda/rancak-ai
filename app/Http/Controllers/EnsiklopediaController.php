<?php

namespace App\Http\Controllers;

use App\Models\Ensiklopedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnsiklopediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ensiklopedia = Ensiklopedia::latest()->get();

        return view('ensiklopedia.index', ['ensiklopedia' => $ensiklopedia]);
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
    public function show(string $slug): View
    {
        $item = ctype_digit($slug)
            ? Ensiklopedia::query()->find((int) $slug)
            : Ensiklopedia::query()->get()->first(
                fn (Ensiklopedia $entry): bool => Str::slug($entry->nama) === $slug
            );

        abort_if($item === null, 404);

        $terkait = Ensiklopedia::query()
            ->whereKeyNot($item->getKey())
            ->when($item->kategori, fn ($query) => $query->where('kategori', $item->kategori))
            ->take(3)
            ->get();

        if ($terkait->count() < 3) {
            $lainnya = Ensiklopedia::query()
                ->whereKeyNot($item->getKey())
                ->whereNotIn('id', $terkait->pluck('id'))
                ->latest()
                ->take(3 - $terkait->count())
                ->get();

            $terkait = $terkait->concat($lainnya)->values();
        }

        return view('ensiklopedia.detail', ['item' => $item, 'terkait' => $terkait]);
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
