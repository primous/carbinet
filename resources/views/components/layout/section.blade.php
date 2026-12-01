@props([
    'tone' => 'bg',
    'grid' => false,
    'compact' => false,
    'bordered' => true,
])

@php
    $tones = [
        'bg' => 'bg-bg text-ink',
        'surface' => 'bg-surface text-ink',
        'dark' => 'bg-secondary text-white',
    ];

    $borderClass = $bordered
        ? ($tone === 'dark' ? 'border-b border-secondary-hover' : 'border-b border-line')
        : '';

    $gridClass = $grid
        ? ($tone === 'dark' ? 'swiss-grid-bg-dark' : 'swiss-grid-bg')
        : '';

    $spacingClass = $compact ? 'py-8 md:py-10' : 'py-16 md:py-24';
@endphp

<section {{ $attributes->merge(['class' => trim(($tones[$tone] ?? $tones['bg']) . " {$borderClass} {$gridClass} {$spacingClass}")]) }}>
    {{ $slot }}
</section>
