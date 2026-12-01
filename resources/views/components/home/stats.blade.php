{{--
    Accueil · Chiffres clés (sous le hero)
    Composition de la référence « Key Reasons » : panneau teinté arrondi, grand titre à gauche,
    chapeau court à droite, 3 cartes blanches (badge icône + libellé, très grand chiffre
    avec exposant, description). Contenu : config/home.php → stats.
--}}
@php
    $stats = \App\Support\HomeContent::get('stats');
@endphp

<section class="bg-bg py-16 md:py-24">
    <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[var(--radius-panel)] bg-tint-blue px-5 py-10 sm:px-10 sm:py-12 lg:px-12 lg:py-14">
            <svg class="pointer-events-none absolute -right-28 -top-32 h-[28rem] w-[28rem] text-primary/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                <circle cx="200" cy="200" r="198" stroke="currentColor" />
                <circle cx="200" cy="200" r="140" stroke="currentColor" />
                <circle cx="200" cy="200" r="82" stroke="currentColor" />
            </svg>

            <div class="relative grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-start lg:gap-10">
                <h2 class="max-w-[16ch] text-[clamp(1.9rem,3.6vw,2.9rem)] font-medium leading-[1.08] tracking-[-0.035em] text-ink lg:col-span-7">
                    {{ $stats['title'] }}
                </h2>
                <p class="max-w-md text-sm leading-relaxed text-ink-soft lg:col-span-4 lg:col-start-9 lg:pt-2">
                    {{ $stats['intro'] }}
                </p>
            </div>

            <dl class="relative mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-5 lg:mt-12">
                @foreach ($stats['items'] as $index => $item)
                    <div
                        class="reveal flex flex-col rounded-[var(--radius-card)] bg-bg p-5 shadow-[var(--shadow-card)] transition-shadow duration-300 hover:shadow-[var(--shadow-float)] sm:p-6"
                        style="--i: {{ $index }}"
                        x-data
                        x-intersect.once="$el.classList.add('is-visible')"
                    >
                        <dt class="inline-flex items-center gap-1.5 self-start rounded-[var(--radius-pill)] bg-surface px-2.5 py-1 text-xs font-medium text-ink-soft">
                            <x-ui.icon :name="$item['icon']" class="w-3.5 h-3.5 text-primary" />
                            {{ $item['badge'] }}
                        </dt>
                        <dd class="mt-6 flex items-start text-[clamp(3rem,5.2vw,4.25rem)] font-medium leading-none tracking-[-0.05em] text-ink">
                            {{ $item['value'] }}@if ($item['suffix'])<span class="ml-1 mt-[0.12em] text-[0.42em] font-semibold tracking-normal text-primary">{{ $item['suffix'] }}</span>@endif
                        </dd>
                        <dd class="mt-4 text-[13px] leading-relaxed text-ink-soft">{{ $item['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
