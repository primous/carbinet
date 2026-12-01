{{--
    Accueil · Preuves & témoignages
    ⚠ Contenu FICTIF tant que config/home.php n'est pas rempli : ce bloc ne s'affiche que si
    home.show_placeholder_content vaut true (local par défaut, jamais en production).
--}}
@if (\App\Support\HomeContent::showProof())
    @php
        $t = \App\Support\HomeContent::get('testimonials');
    @endphp

    <section class="bg-bg pb-24 md:pb-32">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[var(--radius-card)] bg-secondary px-5 py-14 text-white sm:px-10 lg:px-14 lg:py-16">
                <svg class="pointer-events-none absolute -right-32 -top-40 h-[30rem] w-[30rem] text-white/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                    <circle cx="200" cy="200" r="198" stroke="currentColor" />
                    <circle cx="200" cy="200" r="140" stroke="currentColor" />
                </svg>

                <div class="relative grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-5">
                        <span class="inline-flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.06em] text-line"><span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>{{ $t['eyebrow'] }}</span>
                        <h2 class="mt-4 text-[clamp(1.75rem,3vw,2.4rem)] font-medium leading-[1.15] tracking-[-0.025em] text-white">{{ $t['title'] }}</h2>
                    </div>

                </div>

                <div class="relative mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($t['items'] as $index => $item)
                        @php $featured = $index === 1; @endphp
                        <figure
                            class="reveal flex flex-col rounded-[var(--radius-card)] p-6 {{ $featured ? 'bg-primary text-white' : 'bg-bg text-ink' }}"
                            style="--i: {{ $index }}"
                            x-data
                            x-intersect.once="$el.classList.add('is-visible')"
                        >
                            <x-ui.icon name="quote" class="w-6 h-6 {{ $featured ? 'text-white' : 'text-primary' }}" />
                            <blockquote class="mt-4 flex-1 text-sm leading-relaxed {{ $featured ? 'text-white' : 'text-ink' }}">
                                « {{ $item['quote'] }} »
                            </blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t pt-4 {{ $featured ? 'border-white/30' : 'border-line' }}">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $featured ? 'bg-bg text-primary-hover' : 'bg-primary text-white' }}" aria-hidden="true">{{ str_replace(['.', ' '], '', $item['name']) }}</span>
                                <span>
                                    <span class="block text-sm font-medium">{{ $item['name'] }}</span>
                                    <span class="block text-[13px] {{ $featured ? 'text-white' : 'text-ink-soft' }}">{{ $item['role'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
