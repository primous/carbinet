{{--
    Accueil · Section 5 — Le Fondateur
    Composition de la référence : fond clair, carte portrait sombre à gauche (badge, fonction, nom)
    + bouton LinkedIn pleine largeur ; à droite surtitre à filet, grand titre, biographie, citation
    à filet orange, rangée de chiffres (preuves, masquées en production tant que fictives),
    grille 2×2 d'engagements numérotés.
    Biographie : copywriting validé, mot pour mot (réparti en paragraphe / citation / paragraphe).
--}}
@php
    $linkedinUrl = $cabinet['linkedin_url'];
    $showProof = \App\Support\HomeContent::showProof();
    $proof = \App\Support\HomeContent::get('proof') ?? [];
    $items = [
        ['title' => 'Rigueur réglementaire', 'text' => 'Maîtrise pointue des textes fiscaux et comptables applicables au Bénin.'],
        ['title' => 'Éthique & Zéro fraude', 'text' => "Des schémas d'optimisation strictement légaux et défendables."],
        ['title' => 'Accessibilité & Transparence', 'text' => 'Des explications claires, sans jargon inutile, centrées sur vos résultats.'],
        ['title' => 'Analyse & gestion des risques', 'text' => 'Une lecture financière de chaque décision pour sécuriser votre activité.'],
    ];
@endphp

<section id="fondateur" class="scroll-mt-20 bg-surface py-24 md:py-32">
    <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">

            {{-- ── Colonne portrait ───────────────────────────────── --}}
            <div class="lg:col-span-5">
                <div class="mx-auto max-w-[26rem] lg:sticky lg:top-28 lg:mx-0 lg:max-w-none">
                    <figure x-data="{ imgError: false }" class="relative aspect-[4/5] overflow-hidden rounded-[var(--radius-card)] bg-secondary">
                        <img
                            x-show="!imgError"
                            x-on:error="imgError = true"
                            src="{{ \App\Support\HomeContent::founderPortraitUrl() }}"
                            alt="Portrait d'Orpheric Joris TOKPO, Associé-Gérant du Cabinet IFS SARL"
                            width="400"
                            height="500"
                            loading="lazy"
                            decoding="async"
                            class="absolute inset-0 h-full w-full object-cover object-[50%_15%]"
                        />
                        <div x-show="imgError" x-cloak class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
                            <span class="text-7xl font-semibold tracking-tight text-white/10">OJT</span>
                        </div>

                        <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-[var(--radius-pill)] bg-bg px-3 py-1.5 text-xs font-semibold text-ink shadow-[var(--shadow-card)]">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                            Associé-Gérant · Cabinet IFS SARL
                        </span>

                        <figcaption class="absolute inset-x-0 bottom-0 bg-secondary px-6 py-5 sm:px-7 sm:py-6">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-line">Financier Fiscaliste</p>
                            <p class="mt-1.5 text-2xl font-semibold tracking-[-0.02em] text-white sm:text-[1.75rem]">Orpheric Joris TOKPO</p>
                        </figcaption>
                    </figure>

                    <a
                        href="{{ $linkedinUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group mt-4 flex min-h-12 items-center justify-between gap-3 rounded-[var(--radius-control)] bg-secondary px-5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-hover"
                    >
                        <span class="inline-flex items-center gap-3">
                            <x-ui.icon name="linkedin" class="w-[1.1rem] h-[1.1rem]" />
                            Voir le profil LinkedIn d'Orpheric Joris TOKPO
                        </span>
                        <x-ui.icon name="arrow-up-right" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                    </a>

                    {{-- FICTIF — À REMPLACER dans config/home.php (masqué en production tant que non validé) --}}
                    @if ($showProof)
                        <p class="mt-3 text-xs text-muted">RCCM : {{ \App\Support\HomeContent::get('legal')['rccm'] ?? '' }} · IFU : {{ \App\Support\HomeContent::get('legal')['ifu'] ?? '' }}</p>
                    @endif
                </div>
            </div>

            {{-- ── Colonne texte ─────────────────────────────────── --}}
            <div class="lg:col-span-7">
                <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-primary-hover">
                    <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                    Votre interlocuteur principal
                </p>

                <h2 class="mt-5 text-[clamp(2rem,3.8vw,3.1rem)] font-medium leading-[1.1] tracking-[-0.035em] text-ink">
                    Optimiser votre fiscalité, <span class="text-primary">légalement</span> et sans compromis.
                </h2>

                <div class="mt-7 max-w-[38rem] space-y-5 text-[15px] leading-[1.75] text-ink-soft">
                    <p>Financier Fiscaliste de formation et Associé-Gérant du Cabinet IFS SARL, j'accompagne depuis plusieurs années les entrepreneurs et toutes personnes ayant des intérêts avec le fisc.</p>
                    <p>Reconnu pour ma rigueur, mon expertise et mon engagement, j'ai établi le Cabinet IFS SARL au Bénin comme une référence en conseil, stratégie fiscale et comptable. Mon approche repose sur une maîtrise approfondie des réglementations fiscales en vigueur et une priorité absolue : défendre vos intérêts en toute transparence.</p>
                </div>

                <blockquote class="mt-8 max-w-[38rem] border-l-2 border-accent py-1 pl-6">
                    <p class="text-lg font-medium leading-relaxed tracking-[-0.01em] text-ink sm:text-xl">
                        « Mon objectif est clair : optimiser votre fiscalité de manière légale et éthique, en évitant toute forme de fraude. »
                    </p>
                </blockquote>

                {{-- Chiffres de preuve (FICTIFS tant que config/home.php n'est pas rempli) --}}
                @if ($showProof && count($proof) > 0)
                    <dl class="mt-10 grid grid-cols-1 border-y border-line sm:grid-cols-3">
                        @foreach ($proof as $item)
                            <div class="py-5 sm:px-6 sm:first:pl-0 {{ ! $loop->first ? 'border-t border-line sm:border-l sm:border-t-0' : '' }}">
                                <dt class="sr-only">{{ $item['label'] }}</dt>
                                <dd class="text-[2rem] font-medium leading-none tracking-[-0.04em] text-ink">{{ $item['value'] }}</dd>
                                <dd class="mt-2 text-[13px] leading-snug text-ink-soft">{{ $item['label'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                {{-- Engagements --}}
                <ul class="mt-12 grid grid-cols-1 gap-x-12 gap-y-10 sm:grid-cols-2">
                    @foreach ($items as $index => $item)
                        <li
                            class="reveal relative border-t border-line pt-6"
                            style="--i: {{ $index }}"
                            x-data
                            x-intersect.once="$el.classList.add('is-visible')"
                        >
                            <span class="absolute -top-px left-0 h-0.5 w-10 bg-primary" aria-hidden="true"></span>
                            <p class="text-xs font-semibold tracking-[0.08em] text-primary-hover" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="mt-3 text-base font-semibold text-ink">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $item['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
