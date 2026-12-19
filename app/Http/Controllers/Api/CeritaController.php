<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cerita;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CeritaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $stories = Cerita::query()
            ->when($validated['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('isi', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('judul')
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 9))
            ->withQueryString();

        return response()->json($stories);
    }

    public function show(Cerita $cerita): JsonResponse
    {
        return response()->json([
            'data' => $cerita,
        ]);
    }
}
