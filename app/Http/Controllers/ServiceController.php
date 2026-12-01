<?php

namespace App\Http\Controllers;

use App\Models\Pilier;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class ServiceController extends Controller
{
    public function index(): View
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

        return view('pages.services.index', [
            'pillars' => $pillars !== [] ? $pillars : null,
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::query()
            ->actif()
            ->with(['pilier.services' => fn ($query) => $query->actif()->ordered()])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = $service->pilier?->services
            ->filter(fn (Service $item): bool => $item->id !== $service->id)
            ->map(fn (Service $item): array => [
                'slug' => $item->slug,
                'titre' => $item->titre,
            ])
            ->values()
            ->all() ?? [];

        return view('pages.services.show', [
            'service' => [
                'slug' => $service->slug,
                'titre' => $service->titre,
                'resume' => $service->resume,
                'description' => $service->description,
            ],
            'pillar' => $service->pilier ? [
                'code' => $service->pilier->code,
                'titre' => $service->pilier->titre,
            ] : null,
            'relatedServices' => $related,
        ]);
    }
}
