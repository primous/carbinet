@props([
    'title' => 'International Fisc Solving · IFS Cabinet Conseil — Conseil fiscal, comptable & juridique au Bénin',
    'description' => 'Cabinet IFS SARL accompagne dirigeants de PME/PMI, entrepreneurs et professions libérales au Bénin : conformité DGI, optimisation 100 % légale, zéro fraude.',
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
    'jsonLd' => null,
])

@php
    $resolvedCanonical = $canonical ?? url()->current();
    $resolvedOgImage = $ogImage ?? asset('images/og-ifs-cabinet.png');
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

<meta property="og:locale" content="fr_BJ">
<meta property="og:site_name" content="International Fisc Solving · IFS Cabinet Conseil">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:image" content="{{ $resolvedOgImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $resolvedOgImage }}">

@if (is_array($jsonLd) && ! empty($jsonLd))
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@stack('jsonld')
