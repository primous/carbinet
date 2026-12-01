<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()
            ->published()
            ->with('auteur:id,name')
            ->latest('published_at')
            ->paginate(9)
            ->through(fn (Article $article): array => [
                'slug' => $article->slug,
                'titre' => $article->titre,
                'categorie' => $article->categorie,
                'extrait' => $article->extrait,
                'published_at' => $article->published_at?->format('d/m/Y'),
                'image' => $article->coverUrl(),
            ]);

        return view('pages.blog.index', [
            'articles' => $articles->items(),
            'paginator' => $articles,
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()
            ->published()
            ->with('auteur:id,name')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.blog.show', [
            'article' => [
                'titre' => $article->titre,
                'slug' => $article->slug,
                'categorie' => $article->categorie,
                'extrait' => $article->extrait,
                'contenu' => $article->contenu,
                'meta_title' => $article->meta_title,
                'meta_description' => $article->meta_description,
                'published_at' => $article->published_at?->format('d/m/Y'),
                'image' => $article->coverUrl(),
                'auteur' => $article->auteur?->name ?? 'Cabinet IFS SARL',
            ],
        ]);
    }
}
