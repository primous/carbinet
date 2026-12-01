{{--
    Carte Google Maps du cabinet, chargée uniquement au clic (aucune donnée envoyée à Google avant).
    Usage : <x-ui.map class="h-64" />  — la hauteur se règle avec la classe passée.
--}}
@props([
    'title' => 'Localisation du Cabinet IFS SARL sur Google Maps',
])

@php
    $embedUrl = config('cabinet.maps_embed_url');
    $mapsUrl = $cabinet['maps_url'];
@endphp

<div
    x-data="{ loaded: false }"
    {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface']) }}
>
    <template x-if="loaded">
        <iframe
            src="{{ $embedUrl }}"
            title="{{ $title }}"
            class="absolute inset-0 h-full w-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
    </template>

    <div x-show="!loaded" class="swiss-grid-bg absolute inset-0 flex flex-col items-center justify-center gap-3 px-5 py-4 text-center">
        <span class="relative inline-flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white shadow-[var(--shadow-float)]">
            <x-ui.icon name="map-pin" class="w-5 h-5" />
            <span class="absolute -bottom-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rotate-45 bg-primary" aria-hidden="true"></span>
        </span>
        <div>
            <p class="text-sm font-medium text-ink">IFS Cabinet Conseil — Cabinet IFS SARL</p>
            <p class="mt-1 text-xs text-ink-soft">Bénin</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button
                type="button"
                @click="loaded = true"
                class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-[var(--radius-control)] bg-secondary px-4 text-[13px] font-medium text-white transition-colors duration-200 hover:bg-secondary-hover"
            >
                <x-ui.icon name="map-pin" class="w-3.5 h-3.5" />
                Afficher la carte
            </button>
            <a
                href="{{ $mapsUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex min-h-11 items-center gap-1.5 rounded-[var(--radius-control)] border border-line bg-bg px-4 text-[13px] font-medium text-ink transition-colors duration-200 hover:border-ink"
            >
                Ouvrir dans Google Maps
                <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </div>
        <p class="max-w-xs text-[11px] leading-snug text-muted">L'affichage de la carte charge un contenu de Google, soumis à sa politique de confidentialité.</p>
    </div>
</div>
