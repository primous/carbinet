@props([
    'variant' => 'default',
    'padding' => 'p-6 sm:p-8',
    'href' => null,
    'interactive' => false,
])

@php
    $variants = [
        'default' => 'bg-bg text-ink border-line shadow-[var(--shadow-card)]',
        'surface' => 'bg-surface text-ink border-line shadow-[var(--shadow-card)]',
        'dark' => 'bg-secondary text-white border-secondary-hover',
    ];

    $isClickable = filled($href) || $interactive;
    $hoverClasses = $isClickable
        ? ($variant === 'dark'
            ? 'transition-colors duration-300 ease-[var(--ease-out)] hover:border-line/50'
            : 'transition-colors duration-300 ease-[var(--ease-out)] hover:border-ink/40')
        : '';

    $classes = trim('relative rounded-[var(--radius-card)] border ' . ($variants[$variant] ?? $variants['default']) . ' ' . $padding . ' ' . $hoverClasses);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if ($href)
        <a href="{{ $href }}" class="focus-visible:outline-none after:absolute after:inset-0 after:rounded-[var(--radius-card)]">
            <span class="sr-only">Consulter</span>
        </a>
    @endif
    {{ $slot }}
</div>
