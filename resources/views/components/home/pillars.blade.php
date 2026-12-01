{{--
    Accueil · Section 4 — Les 3 Piliers d'Intervention (10 Services)
    Bloc « offres » de la maquette : en-tête centré (badge, titre, chapeau), cartes blanches à liseré bas
    et une carte sombre mise en avant ; grand chiffre, bouton pleine largeur, liste cochée.
--}}
@props([
    'pillars' => null,
])

@php
    // Secours si la base est vide — structure et textes des 3 piliers du copywriting validé.
    $copyPillars = [
        [
            'code' => '01',
            'titre' => 'Stratégie & Optimisation Fiscale',
            'promesse' => 'Réduire légalement votre charge fiscale et sécuriser durablement vos rapports avec le fisc.',
            'services' => [
                ['slug' => 'conseil-fiscal', 'titre' => 'Conseil fiscal'],
                ['slug' => 'declarations-de-revenus', 'titre' => 'Déclarations de revenus'],
                ['slug' => 'imposition-des-petites-entreprises', 'titre' => 'Imposition des petites entreprises'],
                ['slug' => 'droit-fiscal', 'titre' => 'Droit fiscal'],
            ],
        ],
        [
            'code' => '02',
            'titre' => 'Comptabilité & Pilotage Financier',
            'promesse' => "Disposer d'une comptabilité irréprochable et d'indicateurs fiables pour décider sans risque.",
            'services' => [
                ['slug' => 'comptabilite', 'titre' => 'Comptabilité'],
                ['slug' => 'tenue-de-livres', 'titre' => 'Tenue de livres'],
                ['slug' => 'conseil-financier', 'titre' => 'Conseil financier'],
            ],
        ],
        [
            'code' => '03',
            'titre' => 'Conseil Stratégique & Sécurité Juridique',
            'promesse' => 'Protéger vos intérêts et structurer votre développement sur des bases juridiques solides.',
            'services' => [
                ['slug' => 'conseil-en-affaires', 'titre' => 'Conseil en affaires'],
                ['slug' => 'consultation-juridique', 'titre' => 'Consultation juridique'],
                ['slug' => 'droit-des-affaires', 'titre' => 'Droit des affaires'],
            ],
        ],
    ];

    // Piliers de la base (modifiables dans l'admin) ; texte validé ci-dessus en secours.
    $displayPillars = ! empty($pillars) ? $pillars : $copyPillars;
    $featured = '02';
@endphp

<section id="services" class="scroll-mt-20 bg-bg pb-24 md:pb-32">
    <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 font-sans text-[11px] font-medium uppercase tracking-[0.06em] text-primary-hover"><span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>Expertise sur-mesure</span>
            <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.18] tracking-[-0.025em] text-ink">
                Une approche globale&nbsp;: Fiscalité, Comptabilité et Droit au service de votre sérénité.
            </h2>
            <p class="mx-auto mt-4 max-w-[30rem] text-sm leading-relaxed text-ink-soft">
                Chaque mission est calibrée sur vos réalités opérationnelles pour transformer vos obligations légales en avantage compétitif.
            </p>
        </div>

        <div class="mx-auto mt-14 grid max-w-xl grid-cols-1 gap-5 lg:max-w-none lg:grid-cols-3 lg:items-start">
            @foreach ($displayPillars as $index => $pillar)
                @php $dark = $pillar['code'] === $featured; @endphp
                <article
                    class="reveal flex h-full flex-col rounded-[var(--radius-card)] p-6 {{ $dark ? 'bg-primary text-white shadow-[var(--shadow-float)] lg:-mt-3 lg:pb-9' : 'border border-line border-b-[3px] border-b-primary bg-bg shadow-[var(--shadow-card)]' }}"
                    style="--i: {{ $index }}"
                    x-data
                    x-intersect.once="$el.classList.add('is-visible')"
                >
                    <p class="font-sans text-xs {{ $dark ? 'text-white' : 'text-muted' }}">Pilier {{ $pillar['code'] }}</p>
                    <h3 class="mt-2 text-[15px] font-medium leading-snug {{ $dark ? 'text-white' : 'text-primary-hover' }}">{{ $pillar['titre'] }}</h3>
                    <p class="mt-2 text-[13px] leading-relaxed {{ $dark ? 'text-white' : 'text-ink-soft' }}">{{ $pillar['promesse'] }}</p>

                    <p class="mt-6 flex items-baseline gap-1.5">
                        <span class="text-3xl font-medium tracking-[-0.03em]">{{ count($pillar['services']) }}</span>
                        <span class="text-[13px] {{ $dark ? 'text-white' : 'text-muted' }}">services</span>
                    </p>

                    <a
                        href="#rendez-vous"
                        class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-[var(--radius-control)] px-4 text-[13px] font-medium transition-colors duration-200 {{ $dark ? 'bg-bg text-ink hover:bg-tint-blue' : 'bg-secondary text-white hover:bg-secondary-hover' }}"
                    >
                        Réserver une consultation
                    </a>

                    <ul class="mt-6 space-y-1 border-t pt-5 {{ $dark ? 'border-white/25' : 'border-line' }}">
                        @foreach ($pillar['services'] as $service)
                            <li>
                                <a href="{{ url('/services/' . $service['slug']) }}" class="group flex min-h-9 items-center gap-2.5 text-[13px] {{ $dark ? 'text-white' : 'text-ink' }}">
                                    <x-ui.icon name="check" class="w-3.5 h-3.5 shrink-0 {{ $dark ? 'text-white' : 'text-primary-hover' }}" />
                                    <span class="underline decoration-transparent underline-offset-4 transition-colors duration-150 group-hover:decoration-current">{{ $service['titre'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
