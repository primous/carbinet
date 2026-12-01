@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'right',
    'disabled' => false,
    'loadingTarget' => null,
])

@php
    $variants = [
        'accent' => 'bg-accent text-on-accent font-semibold border border-accent hover:bg-accent-hover hover:border-accent-hover focus-visible:outline-accent',
        'primary' => 'bg-primary text-on-primary font-medium border border-primary hover:bg-primary-hover hover:border-primary-hover focus-visible:outline-primary',
        'secondary' => 'bg-secondary text-on-secondary font-medium border border-secondary hover:bg-secondary-hover hover:border-secondary-hover focus-visible:outline-primary',
        'outline' => 'bg-bg text-ink font-medium border border-ink hover:bg-surface focus-visible:outline-primary',
        'outline-dark' => 'bg-transparent text-white font-medium border border-line/40 hover:bg-secondary-hover hover:border-white focus-visible:outline-accent',
        'ghost' => 'bg-transparent text-ink font-medium border border-transparent hover:bg-surface focus-visible:outline-primary',
        'ghost-dark' => 'bg-transparent text-white font-medium border border-transparent hover:bg-secondary-hover focus-visible:outline-accent',
    ];

    $sizes = [
        'sm' => 'min-h-10 px-3.5 py-2 text-sm gap-2',
        'md' => 'min-h-11 px-5 py-2.5 text-sm gap-2',
        'lg' => 'min-h-12 px-6 py-3 text-base gap-2.5',
    ];

    $baseClasses = 'inline-flex items-center justify-center rounded-[var(--radius-pill)] transition-colors duration-200 ease-[var(--ease-out)] select-none max-w-full text-center leading-snug cursor-pointer disabled:opacity-50 disabled:pointer-events-none aria-disabled:opacity-50 aria-disabled:pointer-events-none';
    $classes = trim($baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']));
@endphp

@if ($href)
    <a
        href="{{ $disabled ? '#' : $href }}"
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" class="w-4 h-4 shrink-0" />
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" class="w-4 h-4 shrink-0" />
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($disabled) disabled aria-disabled="true" @endif
        @if ($loadingTarget)
            wire:loading.attr="disabled"
            wire:target="{{ $loadingTarget }}"
        @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon && $iconPosition === 'left')
            <x-ui.icon :name="$icon" class="w-4 h-4 shrink-0" />
        @endif
        <span>{{ $slot }}</span>
        @if ($loadingTarget)
            <span wire:loading wire:target="{{ $loadingTarget }}" class="font-sans text-xs" aria-hidden="true">...</span>
        @endif
        @if ($icon && $iconPosition === 'right')
            <x-ui.icon :name="$icon" class="w-4 h-4 shrink-0" @if($loadingTarget) wire:loading.remove wire:target="{{ $loadingTarget }}" @endif />
        @endif
    </button>
@endif
