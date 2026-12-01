@props([
    'variant' => 'default',
    'dot' => false,
    'icon' => null,
])

@php
    $variants = [
        'default' => 'bg-surface text-ink-soft border-line',
        'active' => 'bg-bg text-ink border-line',
        'primary' => 'bg-tint-blue text-primary-hover border-primary/25',
        'accent' => 'bg-tint-orange text-ink border-accent/40',
        'dark' => 'bg-secondary text-white border-secondary-hover',
        'success' => 'bg-surface text-success-text border-success-text/30',
        'danger' => 'bg-tint-orange text-danger border-danger/35',
    ];

    $dotColors = [
        'default' => 'bg-muted',
        'active' => 'bg-accent',
        'primary' => 'bg-primary',
        'accent' => 'bg-accent',
        'dark' => 'bg-accent',
        'success' => 'bg-success-text',
        'danger' => 'bg-danger',
    ];

    $classes = 'inline-flex items-center gap-2 rounded-[var(--radius-badge)] border px-2.5 py-1 font-sans text-xs font-medium tracking-wider uppercase ' . ($variants[$variant] ?? $variants['default']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($dot)
        <span class="inline-block h-2 w-2 rounded-full {{ $dotColors[$variant] ?? $dotColors['default'] }}" aria-hidden="true"></span>
    @endif
    @if ($icon)
        <x-ui.icon :name="$icon" class="w-3.5 h-3.5 shrink-0" />
    @endif
    <span>{{ $slot }}</span>
</span>
