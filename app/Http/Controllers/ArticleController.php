<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    /** GET /api/articles?category=rumah-adat&q=gadang&per_page=9 */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $articles = Article::published()
            ->with('category')
            ->when($request->category, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->search($request->q)
            ->latest()
            ->paginate($request->integer('per_page', 9))
            ->withQueryString();

        return ArticleResource::collection($articles);
    }

    /** GET /api/articles/{slug} — halaman detail (mis. Rumah Gadang). */
    public function show(Article $article): ArticleResource
    {
        abort_unless($article->is_published, 404);

        $article->increment('views');
        $article->load(['category', 'features', 'places']);

        return new ArticleResource($article);
    }
}
