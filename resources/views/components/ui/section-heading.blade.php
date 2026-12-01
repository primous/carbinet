@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'as' => 'h2',
    'align' => 'left',
    'tone' => 'light',
    'dot' => false,
])

@php
    $allowedTags = ['h1', 'h2', 'h3', 'h4'];
    $tag = in_array($as, $allowedTags, true) ? $as : 'h2';
    $alignClass = $align === 'center' ? 'text-center mx-auto' : 'text-left';
    $titleColor = $tone === 'dark' ? 'text-white' : 'text-ink';
    $subtitleColor = $tone === 'dark' ? 'text-line' : 'text-ink-soft';
    $eyebrowColor = $tone === 'dark' ? 'text-line border-secondary-hover bg-secondary' : 'text-ink-soft border-line bg-surface';
@endphp

<div {{ $attributes->merge(['class' => "max-w-3xl {$alignClass}"]) }}>
    @if ($eyebrow)
        <div class="mb-4 inline-flex items-center gap-2 rounded-[var(--radius-badge)] border px-2.5 py-1 font-sans text-xs font-medium tracking-wider uppercase {{ $eyebrowColor }}">
            @if ($dot)
                <span class="inline-block h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>
            @endif
            <span>{{ $eyebrow }}</span>
        </div>
    @endif

    <{{ $tag }} class="font-semibold tracking-tight {{ $titleColor }}">
        {{ $title }}
    </{{ $tag }}>

    @if ($subtitle)
        <p class="mt-4 max-w-[68ch] text-base sm:text-lg leading-relaxed {{ $subtitleColor }} {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
