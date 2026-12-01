@props([
    'title',
    'open' => false,
    'id' => null,
])

@php
    $panelId = $id ?? 'accordion-' . md5($title . uniqid('', true));
@endphp

<div x-data="{ open: @js($open) }" {{ $attributes->merge(['class' => 'rounded-[var(--radius-card)] border border-line bg-bg']) }}>
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="{{ $panelId }}"
        class="flex min-h-12 w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-medium text-ink transition-colors duration-150 hover:bg-surface cursor-pointer"
    >
        <span>{{ $title }}</span>
        <x-ui.icon
            name="chevron-down"
            class="w-5 h-5 shrink-0 text-ink-soft transition-transform duration-200"
            x-bind:class="open ? 'rotate-180' : ''"
        />
    </button>

    <div
        id="{{ $panelId }}"
        x-show="open"
        x-collapse
        x-cloak
        class="border-t border-line px-5 py-4 text-sm leading-relaxed text-ink-soft"
    >
        {{ $slot }}
    </div>
</div>
