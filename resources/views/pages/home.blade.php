@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => ['AccountingService', 'LegalService'],
        'name' => 'International Fisc Solving · IFS Cabinet Conseil (Cabinet IFS SARL)',
        'url' => url('/'),
        'telephone' => str_replace('tel:', '', $cabinet['phone_href']),
        'email' => $cabinet['email'],
        'image' => asset('images/og-ifs-cabinet.png'),
        'founder' => [
            '@type' => 'Person',
            'name' => 'Orpheric Joris TOKPO',
            'jobTitle' => 'Associé-Gérant',
            'sameAs' => $cabinet['linkedin_url'],
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'addressCountry' => 'BJ',
        ],
        'openingHours' => ['Mo-Fr 08:00-18:00', 'Sa 08:00-14:00'],
        'sameAs' => [
            $cabinet['linkedin_url'],
            $cabinet['facebook_url'],
            $cabinet['instagram_url'],
        ],
    ];
@endphp

<x-layout.app :jsonLd="$jsonLd" :overlayNav="true">
    {{-- Section 1 : Hero + bandeau de chiffres (blanc → bleu) --}}
    <x-home.hero />
    <x-home.stats />

    {{-- Section 2 : Le Problème Unique (noir pleine largeur) --}}
    <x-home.problem />

    {{-- Section 3 : Diagnostic Express (blanc) --}}
    <x-home.diagnostic />

    {{-- Méthode d'accompagnement (bleu pleine largeur) --}}
    <x-home.process />

    {{-- Section 5 : Le Fondateur (blanc) + preuves & témoignages (panneau noir, masqué en production tant que fictif) --}}
    <x-home.founder />
    <x-home.testimonials />

    {{-- Section 4 : Les 3 Piliers d'Intervention (blanc, carte bleue) --}}
    <x-home.pillars :pillars="$pillars ?? null" />

    {{-- Ressources fiscales + FAQ (blanc) --}}
    <x-home.articles :articles="$latestArticles ?? []" />
    <x-home.faq />

    {{-- Section 6 : Prise de Rendez-vous (panneau noir) --}}
    <x-home.appointment />
</x-layout.app>
