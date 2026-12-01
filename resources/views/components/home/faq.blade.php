{{--
    Accueil · FAQ
    Bloc FAQ de la maquette : titre centré, liste étroite de lignes claires, icône + / − à droite,
    une question ouverte à la fois. Contenu : config/home.php → faq.
--}}
@php
    $faq = \App\Support\HomeContent::get('faq');
@endphp

<section id="faq" class="scroll-mt-20 bg-bg pb-24 md:pb-32">
    <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-xl text-center">
            <span class="inline-flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.06em] text-primary-hover"><span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>{{ $faq['eyebrow'] }}</span>
            <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.18] tracking-[-0.025em] text-ink">{{ $faq['title'] }}</h2>
        </div>

        <div x-data="{ open: 0 }" class="mx-auto mt-12 max-w-2xl space-y-3">
            @foreach ($faq['items'] as $index => $item)
                <div class="rounded-[var(--radius-control)] bg-surface transition-colors duration-200" :class="open === {{ $index }} && 'bg-tint-blue'">
                    <h3>
                        <button
                            type="button"
                            id="faq-q-{{ $index }}"
                            aria-controls="faq-a-{{ $index }}"
                            :aria-expanded="(open === {{ $index }}).toString()"
                            @click="open = open === {{ $index }} ? null : {{ $index }}"
                            class="flex min-h-14 w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left text-sm font-medium text-ink"
                        >
                            <span>{{ $item['q'] }}</span>
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full transition-colors duration-200" :class="open === {{ $index }} ? 'bg-primary text-white' : 'bg-bg text-ink'">
                                <x-ui.icon name="plus" class="w-3.5 h-3.5" x-show="open !== {{ $index }}" />
                                <x-ui.icon name="minus" class="w-3.5 h-3.5" x-show="open === {{ $index }}" x-cloak />
                            </span>
                        </button>
                    </h3>
                    <div
                        id="faq-a-{{ $index }}"
                        role="region"
                        aria-labelledby="faq-q-{{ $index }}"
                        x-show="open === {{ $index }}"
                        x-collapse
                        @if ($index !== 0) x-cloak @endif
                    >
                        <p class="px-5 pb-5 pr-14 text-sm leading-relaxed text-ink-soft">{{ $item['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
