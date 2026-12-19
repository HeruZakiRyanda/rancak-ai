<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ensiklopedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnsiklopediaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $entries = Ensiklopedia::query()
            ->when($validated['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $validated['kategori'] ?? null,
                fn (Builder $query, string $category): Builder => $query->where('kategori', $category),
            )
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 9))
            ->withQueryString();

        return response()->json($entries);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => Ensiklopedia::query()
                ->whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),
        ]);
    }

    public function show(Ensiklopedia $ensiklopedia): JsonResponse
    {
        return response()->json([
            'data' => $ensiklopedia,
        ]);
    }
}
