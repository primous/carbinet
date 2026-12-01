@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Orpheric Joris TOKPO',
        'jobTitle' => 'Associé-Gérant',
        'worksFor' => [
            '@type' => 'Organization',
            'name' => 'International Fisc Solving (Cabinet IFS SARL)',
            'url' => url('/'),
        ],
        'sameAs' => [
            $cabinet['linkedin_url'],
        ],
    ];
@endphp

<x-layout.app
    title="Le Cabinet & Fondateur — Orpheric Joris TOKPO | IFS Cabinet Conseil"
    description="Découvrez Cabinet IFS SARL (International Fisc Solving) et son Associé-Gérant Orpheric Joris TOKPO : conseil fiscal, comptable et juridique 100 % légal au Bénin."
    :jsonLd="$jsonLd"
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="À PROPOS · CABINET IFS SARL"
        title="Une autorité calme au service de la sécurité fiscale des dirigeants."
        subtitle="International Fisc Solving (IFS Cabinet Conseil) accompagne PME, PMI, entrepreneurs individuels, professions libérales et investisseurs de la diaspora dans la maîtrise de leurs obligations au Bénin."
    />

    <x-home.founder />

    @php
        $principles = [
            ['title' => 'Rigueur SYSCOHADA & CGI', 'text' => "Chaque écriture, déclaration ou avis repose sur les textes comptables et fiscaux applicables en République du Bénin.", 'icon' => 'file-text'],
            ['title' => 'Transparence des honoraires', 'text' => "Pas de promesse floue ni de tarification opaque : un devis écrit est établi après qualification de votre dossier.", 'icon' => 'shield-check'],
            ['title' => 'Pont diaspora – Bénin', 'text' => "Accompagnement structuré à distance ou sur place pour les Béninois de l'étranger qui investissent ou créent une société.", 'icon' => 'globe'],
        ];
    @endphp

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="relative isolate overflow-hidden rounded-[var(--radius-panel)] bg-tint-blue px-5 py-10 sm:px-10 sm:py-12 lg:px-12 lg:py-14">
                <svg class="pointer-events-none absolute -right-28 -top-32 -z-10 h-[28rem] w-[28rem] text-primary/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                    <circle cx="200" cy="200" r="198" stroke="currentColor" />
                    <circle cx="200" cy="200" r="140" stroke="currentColor" />
                    <circle cx="200" cy="200" r="82" stroke="currentColor" />
                </svg>

                <ul class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
                    @foreach ($principles as $index => $item)
                        <li
                            class="reveal flex flex-col rounded-[var(--radius-card)] bg-bg p-6 shadow-[var(--shadow-card)] sm:p-7"
                            style="--i: {{ $index }}"
                            x-data
                            x-intersect.once="$el.classList.add('is-visible')"
                        >
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-1.5 rounded-[var(--radius-pill)] bg-surface px-2.5 py-1 text-xs font-semibold text-primary-hover">PRINCIPE {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-[var(--radius-control)] bg-primary text-white">
                                    <x-ui.icon :name="$item['icon']" class="w-[1.1rem] h-[1.1rem]" />
                                </span>
                            </div>
                            <h2 class="mt-8 text-lg font-semibold leading-snug text-ink">{{ $item['title'] }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $item['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</x-layout.app>
