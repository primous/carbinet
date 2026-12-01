@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $styles = [
        'info' => [
            'box' => 'bg-tint-blue border-primary/30 text-ink',
            'icon' => 'info',
            'iconColor' => 'text-primary-hover',
        ],
        'warning' => [
            'box' => 'bg-tint-orange border-accent/40 text-ink',
            'icon' => 'alert-triangle',
            'iconColor' => 'text-ink',
        ],
        'success' => [
            'box' => 'bg-surface border-success-text/35 text-ink',
            'icon' => 'shield-check',
            'iconColor' => 'text-success-text',
        ],
        'danger' => [
            'box' => 'bg-tint-orange border-danger/45 text-danger',
            'icon' => 'alert-circle',
            'iconColor' => 'text-danger',
        ],
    ];

    $style = $styles[$variant] ?? $styles['info'];
@endphp

<div role="status" {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-[var(--radius-card)] border p-4 {$style['box']}"]) }}>
    <x-ui.icon :name="$style['icon']" class="w-5 h-5 mt-0.5 shrink-0 {{ $style['iconColor'] }}" />
    <div class="text-sm leading-relaxed">
        @if ($title)
            <p class="font-semibold mb-1">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>
