<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Filosofi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilosofiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $sayings = Filosofi::query()
            ->when($validated['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('makna', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $validated['kategori'] ?? null,
                fn (Builder $query, string $category): Builder => $query->where('kategori', $category),
            )
            ->orderBy('judul')
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 9))
            ->withQueryString();

        return response()->json($sayings);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => Filosofi::query()
                ->whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),
        ]);
    }

    public function show(Filosofi $filosofi): JsonResponse
    {
        return response()->json([
            'data' => $filosofi,
        ]);
    }
}
