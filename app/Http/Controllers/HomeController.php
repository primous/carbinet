<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Pilier;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $pillars = Cache::rememberForever('cabinet.piliers.with_services', function (): array {
            return Pilier::query()
                ->ordered()
                ->with(['services' => fn ($query) => $query->actif()->ordered()])
                ->get()
                ->map(fn (Pilier $pilier): array => [
                    'code' => $pilier->code,
                    'titre' => $pilier->titre,
                    'promesse' => $pilier->promesse,
                    'services' => $pilier->services->map(fn ($service): array => [
                        'slug' => $service->slug,
                        'titre' => $service->titre,
                        'resume' => $service->resume,
                        'description' => $service->description,
                    ])->all(),
                ])
                ->all();
        });

        $latestArticles = Article::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(fn (Article $article): array => [
                'slug' => $article->slug,
                'titre' => $article->titre,
                'categorie' => $article->categorie,
                'extrait' => $article->extrait,
                'published_at' => $article->published_at?->format('d/m/Y'),
                'image' => $article->coverUrl(),
            ])
            ->all();

        return view('pages.home', [
            'pillars' => $pillars !== [] ? $pillars : null,
            'latestArticles' => $latestArticles,
        ]);
    }
}
