@props([
    'pillars' => null,
])

@php
    $resolvedPillars = $pillars ?? [];
    $serviceIcons = [
        'tenue-de-livres' => 'file-text',
        'declarations-de-revenus' => 'calendar',
        'comptabilite' => 'calculator',
        'imposition-des-petites-entreprises' => 'briefcase',
        'conseil-en-affaires' => 'briefcase',
        'conseil-fiscal' => 'shield-check',
        'conseil-financier' => 'calculator',
        'consultation-juridique' => 'message-square',
        'droit-des-affaires' => 'building',
        'droit-fiscal' => 'scale',
    ];
@endphp

<x-layout.app
    title="Nos Services · 3 Piliers & 10 Expertises — IFS Cabinet Conseil"
    description="Découvrez les 3 piliers et 10 expertises d'International Fisc Solving au Bénin : tenue de livres, déclarations, comptabilité, conseil fiscal, droit des affaires et droit fiscal."
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="NOS 3 PILIERS · 10 EXPERTISES"
        title="Un accompagnement comptable, fiscal et juridique structuré."
        subtitle="Chaque intervention du Cabinet IFS SARL suit une méthodologie vérifiable : conformité SYSCOHADA, application rigoureuse du Code Général des Impôts du Bénin et sécurisation juridique."
    >
        @if (count($resolvedPillars) > 0)
            <ul class="flex flex-wrap gap-2">
                @foreach ($resolvedPillars as $pillar)
                    <li>
                        <a href="#pilier-{{ $pillar['code'] }}" class="inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-4 text-[13px] font-medium text-white backdrop-blur-md transition-colors duration-200 hover:bg-secondary/40">
                            <span class="text-xs font-semibold">{{ $pillar['code'] }}</span>
                            {{ $pillar['titre'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-layout.page-hero>

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="divide-y divide-line">
                @foreach ($resolvedPillars as $pillar)
                    <article id="pilier-{{ $pillar['code'] }}" class="scroll-mt-24 grid grid-cols-1 gap-8 py-14 first:pt-0 last:pb-0 lg:grid-cols-12 lg:gap-12 lg:py-16">
                        <header class="lg:col-span-4">
                            <div class="lg:sticky lg:top-28">
                                <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-primary-hover">
                                    <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                                    Pilier {{ $pillar['code'] }}
                                </p>
                                <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.15] tracking-[-0.025em] text-ink">{{ $pillar['titre'] }}</h2>
                                @if (! empty($pillar['promesse']))
                                    <p class="mt-4 text-[15px] leading-relaxed text-ink-soft">{{ $pillar['promesse'] }}</p>
                                @endif
                                <p class="mt-6 text-sm font-medium text-ink">
                                    <span class="text-2xl font-medium tracking-[-0.03em] text-primary">{{ count($pillar['services']) }}</span>
                                    services
                                </p>
                            </div>
                        </header>

                        <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-8">
                            @foreach ($pillar['services'] as $index => $service)
                                <li
                                    class="reveal"
                                    style="--i: {{ $index }}"
                                    x-data
                                    x-intersect.once="$el.classList.add('is-visible')"
                                >
                                    <a href="{{ url('/services/' . $service['slug']) }}" class="group flex h-full flex-col rounded-[var(--radius-card)] border border-line bg-bg p-6 shadow-[var(--shadow-card)] transition-[border-color,box-shadow] duration-300 hover:border-primary/40 hover:shadow-[var(--shadow-float)]">
                                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-[var(--radius-control)] bg-tint-blue text-primary-hover transition-colors duration-200 group-hover:bg-primary group-hover:text-white">
                                            <x-ui.icon :name="$serviceIcons[$service['slug']] ?? 'briefcase'" class="w-5 h-5" />
                                        </span>
                                        <h3 class="mt-6 text-base font-semibold text-ink">{{ $service['titre'] }}</h3>
                                        @if (! empty($service['resume']))
                                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-soft">{{ $service['resume'] }}</p>
                                        @endif
                                        <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-ink">
                                            En savoir plus
                                            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-bg pb-20 md:pb-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <x-ui.cta-panel
                eyebrow="PREMIÈRE ÉTAPE RECOMMANDÉE"
                title="Vous ne savez pas par quel service commencer ?"
                text="Réalisez le Diagnostic Express en 2 minutes pour identifier immédiatement vos points de vigilance."
                :href="url('/diagnostic')"
                label="Faire mon diagnostic fiscal"
            />
        </div>
    </section>
</x-layout.app>
