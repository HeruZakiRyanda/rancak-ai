<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bahasa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahasaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $entries = Bahasa::query()
            ->when($validated['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('indonesia', 'like', '%'.$search.'%')
                        ->orWhere('minang', 'like', '%'.$search.'%')
                        ->orWhere('contoh', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $validated['kategori'] ?? null,
                fn (Builder $query, string $category): Builder => $query->where('kategori', $category),
            )
            ->orderBy('indonesia')
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 20))
            ->withQueryString();

        return response()->json($entries);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => Bahasa::query()
                ->whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),
        ]);
    }

    public function show(Bahasa $bahasa): JsonResponse
    {
        return response()->json([
            'data' => $bahasa,
        ]);
    }

    public function translate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:255'],
            'direction' => [
                'required',
                Rule::in(['indonesia_to_minang', 'minang_to_indonesia']),
            ],
        ]);
        [$source, $target] = $validated['direction'] === 'indonesia_to_minang'
            ? ['indonesia', 'minang']
            : ['minang', 'indonesia'];

        $entry = Bahasa::query()
            ->where($source, trim($validated['text']))
            ->first();

        if ($entry === null) {
            return response()->json([
                'message' => 'Terjemahan tidak ditemukan di kamus.',
            ], 404);
        }

        return response()->json([
            'data' => [
                'source_text' => $entry->{$source},
                'translated_text' => $entry->{$target},
                'direction' => $validated['direction'],
                'category' => $entry->kategori,
                'example' => $entry->contoh,
            ],
        ]);
    }
}
