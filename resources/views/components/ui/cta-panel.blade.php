{{--
    Panneau d'appel à l'action (noir d'ancrage, arrondi, arcs fins) — fin de page.
    Usage : <x-ui.cta-panel eyebrow="…" title="…" text="…" href="…" label="…" />
--}}
@props([
    'eyebrow' => null,
    'title',
    'text' => null,
    'href',
    'label',
    'secondaryHref' => null,
    'secondaryLabel' => null,
])

<div {{ $attributes->merge(['class' => 'relative isolate overflow-hidden rounded-[var(--radius-panel)] bg-secondary px-6 py-10 text-white sm:px-10 sm:py-12 lg:px-14 lg:py-14']) }}>
    <svg class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[30rem] w-[30rem] text-white/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
        <circle cx="200" cy="200" r="198" stroke="currentColor" />
        <circle cx="200" cy="200" r="140" stroke="currentColor" />
        <circle cx="200" cy="200" r="82" stroke="currentColor" />
    </svg>

    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            @if ($eyebrow)
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-line">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif
            <h2 class="mt-4 text-[clamp(1.6rem,2.8vw,2.25rem)] font-medium leading-[1.15] tracking-[-0.025em] text-white">{{ $title }}</h2>
            @if ($text)
                <p class="mt-3 text-sm leading-relaxed text-line sm:text-[15px]">{{ $text }}</p>
            @endif
        </div>

        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
            @if ($secondaryHref && $secondaryLabel)
                <a href="{{ $secondaryHref }}" class="inline-flex min-h-12 items-center justify-center rounded-[var(--radius-pill)] border border-white/25 px-6 text-sm font-medium text-white transition-colors duration-200 hover:bg-white/10">
                    {{ $secondaryLabel }}
                </a>
            @endif
            <a href="{{ $href }}" class="group/cta inline-flex min-h-12 items-center justify-between gap-4 rounded-[var(--radius-pill)] bg-accent py-1.5 pl-6 pr-1.5 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover">
                <span>{{ $label }}</span>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-white transition-transform duration-200 group-hover/cta:rotate-45">
                    <x-ui.icon name="arrow-up-right" class="w-4 h-4" />
                </span>
            </a>
        </div>
    </div>
</div>
