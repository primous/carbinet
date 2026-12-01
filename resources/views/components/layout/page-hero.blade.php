{{--
    En-tête des pages intérieures — déclinaison du hero de l'accueil :
    bannière bleue arrondie (inset), menu en verre posé dessus (<x-layout.app :overlayNav="true">),
    fil d'Ariane en verre, surtitre, H1 très gras, chapeau, slot libre (badges, méta, actions).

    Usage :
    <x-layout.page-hero eyebrow="…" title="…" subtitle="…" :breadcrumbs="[['label' => 'Services', 'href' => url('/services')], ['label' => 'Titre']]" />
--}}
@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="bg-bg px-2 pt-2 sm:px-3 sm:pt-3">
    <div class="relative isolate overflow-hidden rounded-[var(--radius-panel)] bg-primary text-white">
        <svg class="pointer-events-none absolute -right-40 -top-24 -z-10 h-[34rem] w-[34rem] text-white/15 sm:-right-24 lg:-right-10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
            <circle cx="200" cy="200" r="198" stroke="currentColor" />
            <circle cx="200" cy="200" r="150" stroke="currentColor" />
            <circle cx="200" cy="200" r="102" stroke="currentColor" />
            <circle cx="200" cy="200" r="54" stroke="currentColor" />
        </svg>

        <x-layout.container class="relative pb-14 pt-28 sm:pb-16 sm:pt-36 lg:pb-20 lg:pt-40">
            @if (count($breadcrumbs) > 0)
                <nav aria-label="Fil d'Ariane" class="mb-6">
                    <ol class="inline-flex max-w-full flex-wrap items-center gap-x-2 gap-y-1 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                        <li><a href="{{ url('/') }}" class="underline-offset-4 hover:underline">Accueil</a></li>
                        @foreach ($breadcrumbs as $crumb)
                            <li class="inline-flex min-w-0 items-center gap-2">
                                <x-ui.icon name="chevron-right" class="w-3 h-3 shrink-0" />
                                @if (! empty($crumb['href']) && ! $loop->last)
                                    <a href="{{ $crumb['href'] }}" class="underline-offset-4 hover:underline">{{ $crumb['label'] }}</a>
                                @else
                                    <span aria-current="page" class="truncate">{{ $crumb['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @elseif ($eyebrow)
                <p class="mb-6 inline-flex items-center gap-2 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-white" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif

            @if (count($breadcrumbs) > 0 && $eyebrow)
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.1em] text-white">{{ $eyebrow }}</p>
            @endif

            <h1 class="max-w-[22ch] text-[clamp(2.1rem,4.4vw,3.75rem)] font-bold leading-[1.06] tracking-[-0.035em] text-white">
                {{ $title }}
            </h1>

            @if ($subtitle)
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white sm:text-lg">
                    {{ $subtitle }}
                </p>
            @endif

            @if (trim($slot) !== '')
                <div class="mt-8">
                    {{ $slot }}
                </div>
            @endif
        </x-layout.container>
    </div>
</section>
