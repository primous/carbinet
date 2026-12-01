@props([
    'articles' => [],
    'paginator' => null,
])

<x-layout.app
    title="Ressources Fiscales & Guides Bénin — IFS Cabinet Conseil"
    description="Analyses pratiques sur la fiscalité béninoise, le contrôle DGI, la TPS, l'IS et la comptabilité SYSCOHADA pour dirigeants d'entreprise."
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="RESSOURCES FISCALES · BÉNIN"
        title="Décryptages pratiques de la fiscalité et du droit des affaires."
        subtitle="Des repères clairs sur vos obligations DGI, l'optimisation légale et la gouvernance comptable des PME au Bénin."
    />

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            @if (count($articles) > 0)
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $index => $article)
                        <a
                            href="{{ url('/blog/' . $article['slug']) }}"
                            class="reveal group flex flex-col rounded-[var(--radius-card)] border border-line border-b-[3px] border-b-primary bg-bg p-6 shadow-[var(--shadow-card)] transition-shadow duration-300 hover:shadow-[var(--shadow-float)] sm:p-7"
                            style="--i: {{ $index % 3 }}"
                            x-data
                            x-intersect.once="$el.classList.add('is-visible')"
                        >
                            @if (! empty($article['image']))
                                <span class="-mx-6 -mt-6 mb-6 block aspect-[16/9] overflow-hidden rounded-t-[var(--radius-card)] bg-surface sm:-mx-7 sm:-mt-7">
                                    <img src="{{ $article['image'] }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-500 ease-[var(--ease-out)] group-hover:scale-[1.03]" />
                                </span>
                            @endif
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="rounded-[var(--radius-badge)] bg-tint-blue px-2 py-1 font-medium text-primary-hover">{{ $article['categorie'] }}</span>
                                @if (! empty($article['published_at']))
                                    <span class="text-muted">{{ $article['published_at'] }}</span>
                                @endif
                            </div>
                            <h2 class="mt-6 text-lg font-semibold leading-snug text-ink transition-colors duration-150 group-hover:text-primary-hover">{{ $article['titre'] }}</h2>
                            <p class="mt-3 line-clamp-4 flex-1 text-sm leading-relaxed text-ink-soft">{{ $article['extrait'] }}</p>
                            <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-ink">
                                Lire l'analyse
                                <x-ui.icon name="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
                            </span>
                        </a>
                    @endforeach
                </div>

                @if ($paginator && $paginator->hasPages())
                    <div class="mt-12">
                        {{ $paginator->links() }}
                    </div>
                @endif
            @else
                <div class="mx-auto max-w-lg rounded-[var(--radius-panel)] border border-line bg-surface px-6 py-14 text-center">
                    <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-tint-blue text-primary-hover">
                        <x-ui.icon name="file-text" class="w-5 h-5" />
                    </span>
                    <h2 class="mt-5 text-lg font-semibold text-ink">Aucun article publié pour le moment</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Nos prochaines notes techniques sur la fiscalité béninoise sont en cours de mise en ligne.</p>
                    <a href="{{ url('/diagnostic') }}" class="mt-6 inline-flex min-h-12 items-center justify-center gap-2 rounded-[var(--radius-pill)] bg-accent px-6 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover">
                        Faire mon diagnostic fiscal
                        <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layout.app>
