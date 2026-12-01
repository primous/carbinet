@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
    'jsonLd' => null,
    // Accueil : barre de navigation transparente posée sur le hero.
    'overlayNav' => false,
])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <x-layout.seo
        :title="$title ?? 'International Fisc Solving · IFS Cabinet Conseil — Conseil fiscal, comptable & juridique au Bénin'"
        :description="$description ?? 'Cabinet IFS SARL accompagne dirigeants de PME/PMI, entrepreneurs et professions libérales au Bénin : conformité DGI, optimisation 100 % légale, zéro fraude.'"
        :canonical="$canonical"
        :ogType="$ogType"
        :ogImage="$ogImage"
        :jsonLd="$jsonLd"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
</head>
<body class="min-h-screen flex flex-col bg-bg text-ink antialiased selection:bg-tint-blue selection:text-primary-hover">
    <x-layout.navbar :overlay="$overlayNav" />

    <main id="main-content" tabindex="-1" class="flex-1">
        {{ $slot }}
    </main>

    <x-layout.footer />

    @livewireScripts
</body>
</html>
