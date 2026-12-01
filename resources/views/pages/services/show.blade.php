@props([
    'service',
    'pillar' => null,
    'relatedServices' => [],
])

@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service['titre'],
        'description' => $service['resume'],
        'provider' => [
            '@type' => 'AccountingService',
            'name' => 'International Fisc Solving · Cabinet IFS SARL',
            'areaServed' => 'BJ',
        ],
    ];
@endphp

<x-layout.app
    title="{{ $service['titre'] }} — IFS Cabinet Conseil"
    description="{{ $service['resume'] }}"
    :jsonLd="$jsonLd"
    :overlayNav="true"
>
    <x-layout.page-hero
        :eyebrow="$pillar ? 'PILIER ' . $pillar['code'] . ' · ' . $pillar['titre'] : null"
        :title="$service['titre']"
        :subtitle="$service['resume']"
        :breadcrumbs="[['label' => 'Services', 'href' => url('/services')], ['label' => $service['titre']]]"
    />

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-primary-hover">
                        <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                        {{ $service['titre'] }}
                    </p>
                    <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.15] tracking-[-0.025em] text-ink">Périmètre d'intervention</h2>

                    <div class="mt-6 max-w-[38rem] space-y-5 text-[15px] leading-[1.75] text-ink-soft">
                        @if (! empty($service['description']))
                            @foreach (preg_split('/\R{2,}/', trim($service['description'])) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        @else
                            <p>
                                Le Cabinet IFS SARL intervient avec méthode pour sécuriser vos obligations réglementaires au Bénin : collecte documentaire structurée, contrôle de cohérence comptable et fiscale, et restitution écrite claire pour le dirigeant.
                            </p>
                            <p>
                                Chaque recommandation est fondée sur le Code Général des Impôts et les actes uniformes OHADA en vigueur, dans le respect strict de notre engagement « 100 % légal, zéro fraude ».
                            </p>
                        @endif
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="space-y-5 lg:sticky lg:top-28">
                        <div class="relative isolate overflow-hidden rounded-[var(--radius-card)] bg-secondary p-6 text-white sm:p-8">
                            <svg class="pointer-events-none absolute -right-20 -top-24 -z-10 h-64 w-64 text-white/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                                <circle cx="200" cy="200" r="198" stroke="currentColor" />
                                <circle cx="200" cy="200" r="130" stroke="currentColor" />
                            </svg>
                            <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-line">
                                <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                                PASSAGE À L'ACTION
                            </p>
                            <h2 class="mt-4 text-xl font-semibold leading-snug text-white">Évaluez votre situation avant d'engager une mission</h2>
                            <p class="mt-3 text-sm leading-relaxed text-line">
                                Obtenez votre score /100 ou réservez directement une consultation confidentielle dédiée à « {{ $service['titre'] }} ».
                            </p>
                            <div class="mt-6 flex flex-col gap-3">
                                <a href="{{ url('/diagnostic') }}" class="group/cta inline-flex min-h-12 items-center justify-between gap-4 rounded-[var(--radius-pill)] bg-accent py-1.5 pl-6 pr-1.5 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover">
                                    <span>Lancer le Diagnostic (2 min)</span>
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-white transition-transform duration-200 group-hover/cta:rotate-45">
                                        <x-ui.icon name="arrow-up-right" class="w-4 h-4" />
                                    </span>
                                </a>
                                <a href="{{ url('/rendez-vous?service=' . urlencode($service['slug'])) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[var(--radius-pill)] border border-white/25 px-6 text-sm font-medium text-white transition-colors duration-200 hover:bg-white/10">
                                    <x-ui.icon name="calendar" class="w-4 h-4" />
                                    Prendre rendez-vous
                                </a>
                            </div>
                        </div>

                        @if (! empty($relatedServices))
                            <div class="rounded-[var(--radius-card)] border border-line bg-bg p-6 shadow-[var(--shadow-card)]">
                                <h3 class="text-xs font-semibold uppercase tracking-[0.08em] text-muted">Autres expertises du pilier</h3>
                                <ul class="mt-4 divide-y divide-line">
                                    @foreach ($relatedServices as $rel)
                                        <li>
                                            <a href="{{ url('/services/' . $rel['slug']) }}" class="group flex min-h-12 items-center justify-between gap-3 py-3 text-sm font-medium text-ink transition-colors hover:text-primary-hover">
                                                <span>{{ $rel['titre'] }}</span>
                                                <x-ui.icon name="arrow-right" class="w-4 h-4 shrink-0 text-muted transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-primary-hover" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layout.app>
