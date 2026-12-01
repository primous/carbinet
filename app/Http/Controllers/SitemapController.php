<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $staticUrls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/services'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/diagnostic'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/rendez-vous'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/a-propos'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/blog'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/mentions-legales'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => url('/confidentialite'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        $services = Service::query()
            ->actif()
            ->ordered()
            ->get(['slug', 'updated_at']);

        $articles = Article::query()
            ->published()
            ->latest('published_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $xml = view('pages.sitemap', [
            'staticUrls' => $staticUrls,
            'services' => $services,
            'articles' => $articles,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
