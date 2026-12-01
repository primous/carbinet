{{--
    Accueil · Section 1 — Hero « bannière »
    Composition de la référence : grand cadre arrondi plein écran, visuel teinté en fond,
    menu en verre posé dessus (layout.navbar en mode overlay), badge en verre, titre très gras,
    2 boutons pilule (plein + verre), pastilles en verre en bas à droite, nom de marque géant
    rogné par le bas du cadre.
    Visuel : photo téléversée dans l'admin (Contenu du site) ou config('home.hero_image'), sinon illustration « liasse fiscale ».
--}}
@php
    $proofs = [
        '100 % Légal & Éthique (Zéro fraude)',
        'Conformité réglementaire Bénin',
        'Accompagnement sur-mesure',
    ];
    $heroImageUrl = \App\Support\HomeContent::heroImageUrl();
    $hasPhoto = $heroImageUrl !== null;
@endphp

<section class="bg-bg px-2 pt-2 sm:px-3 sm:pt-3">
    <div class="relative isolate flex min-h-[max(42rem,calc(100svh-0.5rem))] flex-col overflow-hidden rounded-[var(--radius-panel)] bg-primary text-white sm:min-h-[max(46rem,calc(100svh-0.75rem))]">

        {{-- ── Visuel de fond ─────────────────────────────────────────── --}}
        @if ($hasPhoto)
            <img
                src="{{ $heroImageUrl }}"
                alt=""
                class="absolute inset-0 -z-10 h-full w-full object-cover object-[60%_center] grayscale"
                fetchpriority="high"
                decoding="async"
            />
            <div class="absolute inset-0 -z-10 bg-primary mix-blend-multiply" aria-hidden="true"></div>
        @else
            <svg
                class="pointer-events-none absolute -bottom-10 -right-24 -z-10 w-[130%] max-w-none text-white opacity-60 sm:-right-16 sm:w-[90%] sm:opacity-80 lg:-bottom-6 lg:right-[-2%] lg:w-[62%] lg:max-w-[960px] lg:opacity-100"
                viewBox="0 0 900 760"
                fill="none"
                aria-hidden="true"
            >
                {{-- arcs concentriques --}}
                <g stroke="currentColor" stroke-opacity="0.14">
                    <circle cx="640" cy="400" r="330" />
                    <circle cx="640" cy="400" r="250" />
                    <circle cx="640" cy="400" r="170" />
                </g>

                {{-- feuille arrière --}}
                <g transform="rotate(9 600 360)">
                    <rect x="450" y="120" width="300" height="400" rx="20" fill="currentColor" fill-opacity="0.05" stroke="currentColor" stroke-opacity="0.28" stroke-width="1.5" />
                    <g stroke="currentColor" stroke-opacity="0.22" stroke-width="6" stroke-linecap="round">
                        <path d="M485 170h110" /><path d="M485 215h220" /><path d="M485 250h190" /><path d="M485 285h205" />
                    </g>
                </g>

                {{-- liasse fiscale (feuille avant) --}}
                <g transform="rotate(-5 470 440)">
                    <rect x="290" y="210" width="340" height="450" rx="22" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-opacity="0.5" stroke-width="1.5" />
                    <rect x="322" y="246" width="130" height="12" rx="6" fill="currentColor" fill-opacity="0.6" />
                    <rect x="322" y="268" width="86" height="8" rx="4" fill="currentColor" fill-opacity="0.3" />
                    <g stroke="currentColor" stroke-opacity="0.3">
                        <path d="M322 312h276" /><path d="M322 348h276" /><path d="M322 384h276" /><path d="M322 420h276" /><path d="M322 456h276" /><path d="M322 492h276" />
                        <path d="M520 312v180" />
                    </g>
                    <g fill="currentColor" fill-opacity="0.35">
                        <rect x="322" y="324" width="120" height="8" rx="4" /><rect x="534" y="324" width="50" height="8" rx="4" />
                        <rect x="322" y="360" width="150" height="8" rx="4" /><rect x="544" y="360" width="40" height="8" rx="4" />
                        <rect x="322" y="396" width="104" height="8" rx="4" /><rect x="530" y="396" width="54" height="8" rx="4" />
                        <rect x="322" y="432" width="138" height="8" rx="4" /><rect x="548" y="432" width="36" height="8" rx="4" />
                        <rect x="322" y="468" width="96" height="8" rx="4" /><rect x="538" y="468" width="46" height="8" rx="4" />
                    </g>
                    <path d="M322 522h276" stroke="currentColor" stroke-opacity="0.65" stroke-width="2.5" />
                    <rect x="322" y="538" width="70" height="10" rx="5" fill="currentColor" fill-opacity="0.6" />
                    <rect x="526" y="538" width="58" height="10" rx="5" fill="currentColor" fill-opacity="0.6" />

                    {{-- tampon « conforme » --}}
                    <g transform="rotate(-14 548 612)">
                        <circle cx="548" cy="612" r="50" stroke="currentColor" stroke-opacity="0.8" stroke-width="3" />
                        <circle cx="548" cy="612" r="40" stroke="currentColor" stroke-opacity="0.55" stroke-dasharray="3 5" />
                        <path d="m530 606 12 12 24-24" stroke="currentColor" stroke-opacity="0.9" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                        <text x="548" y="642" text-anchor="middle" fill="currentColor" fill-opacity="0.85" font-size="10" font-weight="600" letter-spacing="2">CONFORME</text>
                    </g>
                </g>

                {{-- carte « trésorerie » --}}
                <g>
                    <rect x="630" y="430" width="240" height="180" rx="18" fill="currentColor" fill-opacity="0.08" stroke="currentColor" stroke-opacity="0.4" stroke-width="1.5" />
                    <rect x="656" y="456" width="90" height="10" rx="5" fill="currentColor" fill-opacity="0.55" />
                    <g fill="currentColor" fill-opacity="0.3">
                        <rect x="660" y="550" width="22" height="34" rx="4" />
                        <rect x="696" y="534" width="22" height="50" rx="4" />
                        <rect x="732" y="540" width="22" height="44" rx="4" />
                        <rect x="768" y="516" width="22" height="68" rx="4" />
                        <rect x="804" y="496" width="22" height="88" rx="4" />
                    </g>
                    <path d="M664 540 707 520 743 528 779 500 815 478" stroke="currentColor" stroke-opacity="0.9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="815" cy="478" r="6" fill="currentColor" />
                </g>
            </svg>
        @endif

        {{-- ── Contenu ───────────────────────────────────────────────── --}}
        <div class="relative z-10 flex flex-1 flex-col">
            <x-layout.container class="flex flex-1 flex-col pt-28 sm:pt-36 lg:pt-40">
                <p class="inline-flex max-w-full items-start gap-2 self-start rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-1.5 text-xs font-medium leading-snug text-white backdrop-blur-md sm:text-[13px]">
                    <span class="mt-[0.45em] h-1.5 w-1.5 shrink-0 rounded-full bg-white" aria-hidden="true"></span>
                    <span>Cabinet IFS SARL · Conseil fiscal, comptable &amp; juridique au Bénin et à l'international</span>
                </p>

                <h1 class="mt-6 max-w-[15ch] text-[clamp(2.6rem,5.4vw,5rem)] font-bold leading-[1.02] tracking-[-0.04em] text-white">
                    {{ $cabinet['hero_title'] }}
                </h1>

                <p class="mt-6 max-w-[34rem] text-base leading-relaxed text-white sm:text-lg">
                    Le Cabinet IFS SARL sécurise votre comptabilité, structure vos obligations et optimise légalement votre fiscalité — avec zéro zone grise.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                    <a
                        href="#diagnostic"
                        class="group/cta inline-flex min-h-12 items-center justify-between gap-4 rounded-[var(--radius-pill)] bg-accent py-1.5 pl-6 pr-1.5 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover focus-visible:outline-white sm:justify-start"
                    >
                        <span>Faire mon diagnostic fiscal gratuit (2&nbsp;min)</span>
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-white transition-transform duration-200 group-hover/cta:rotate-45">
                            <x-ui.icon name="arrow-up-right" class="w-4 h-4" />
                        </span>
                    </a>
                    <a
                        href="#rendez-vous"
                        class="inline-flex min-h-12 items-center justify-center rounded-[var(--radius-pill)] border border-white/30 bg-secondary/20 px-6 text-sm font-medium text-white backdrop-blur-md transition-colors duration-200 hover:bg-secondary/35 focus-visible:outline-white"
                    >
                        Réserver une consultation
                    </a>
                </div>

                {{-- Preuves : dans le flux jusqu'au xl --}}
                <ul class="mt-8 flex flex-wrap gap-2 xl:hidden">
                    @foreach ($proofs as $proof)
                        <li class="inline-flex items-center gap-2 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-2 text-xs font-medium text-white backdrop-blur-md">
                            <x-ui.icon name="check" class="w-3.5 h-3.5 shrink-0" />
                            {{ $proof }}
                        </li>
                    @endforeach
                </ul>
            </x-layout.container>

            {{-- Nom de marque géant, rogné par le bas du cadre --}}
            <div class="pointer-events-none mt-12 select-none" aria-hidden="true">
                <x-layout.container>
                    <p class="-mb-[0.1em] whitespace-nowrap text-[15vw] font-bold leading-[0.85] tracking-[-0.055em] text-white sm:text-[12vw] lg:text-[10vw] 2xl:text-[9.5rem]">Fisc Solving</p>
                </x-layout.container>
            </div>
        </div>

        {{-- Preuves : pastilles en verre en bas à droite (xl et +) --}}
        <ul class="absolute bottom-8 right-8 z-10 hidden flex-col items-end gap-2 xl:flex">
            @foreach ($proofs as $proof)
                <li class="inline-flex items-center gap-2.5 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-4 py-2.5 text-[13px] font-medium text-white backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-white" aria-hidden="true"></span>
                    {{ $proof }}
                </li>
            @endforeach
        </ul>
    </div>
</section>
