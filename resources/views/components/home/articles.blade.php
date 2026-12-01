{{--
    Accueil · Ressources fiscales (3 derniers articles publiés, gérés dans l'admin)
--}}
@props([
    'articles' => [],
])

@if (count($articles) > 0)
    <section id="ressources" class="scroll-mt-20 bg-bg pb-24 md:pb-32">
        <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.06em] text-primary-hover"><span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>Ressources</span>
                    <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.18] tracking-[-0.025em] text-ink">Ressources Fiscales &amp; Guides DGI</h2>
                </div>
                <a href="{{ url('/blog') }}" class="inline-flex min-h-11 items-center gap-2 self-start rounded-[var(--radius-control)] border border-line px-4 text-sm font-medium text-ink transition-colors duration-200 hover:border-ink sm:self-auto">
                    <span>Tous les articles</span>
                    <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </a>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-3">
                @foreach (array_slice($articles, 0, 3) as $index => $article)
                    <a
                        href="{{ url('/blog/' . $article['slug']) }}"
                        class="reveal group flex flex-col rounded-[var(--radius-card)] border border-line border-b-[3px] border-b-primary bg-bg p-6 shadow-[var(--shadow-card)] transition-shadow duration-300 hover:shadow-[var(--shadow-float)]"
                        style="--i: {{ $index }}"
                        x-data
                        x-intersect.once="$el.classList.add('is-visible')"
                    >
                        @if (! empty($article['image']))
                            <span class="-mx-6 -mt-6 mb-6 block aspect-[16/9] overflow-hidden rounded-t-[var(--radius-card)] bg-surface ">
                                <img src="{{ $article['image'] }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-500 ease-[var(--ease-out)] group-hover:scale-[1.03]" />
                            </span>
                        @endif
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="rounded-[var(--radius-badge)] bg-tint-blue px-2 py-1 font-medium text-primary-hover">{{ $article['categorie'] }}</span>
                            @if (! empty($article['published_at']))
                                <span class="text-muted">{{ $article['published_at'] }}</span>
                            @endif
                        </div>
                        <h3 class="mt-5 text-base font-medium leading-snug text-ink transition-colors duration-150 group-hover:text-primary-hover">{{ $article['titre'] }}</h3>
                        <p class="mt-3 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-soft">{{ $article['extrait'] }}</p>
                        <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-ink">
                            Lire l'article
                            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
