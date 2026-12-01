@props([
    'article',
])

@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['titre'],
        'description' => $article['extrait'],
        'author' => [
            '@type' => 'Person',
            'name' => $article['auteur'] ?? 'Orpheric Joris TOKPO',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Cabinet IFS SARL',
        ],
    ];
@endphp

<x-layout.app
    title="{{ $article['meta_title'] ?? $article['titre'] . ' — IFS Cabinet Conseil' }}"
    description="{{ $article['meta_description'] ?? $article['extrait'] }}"
    ogType="article"
    :ogImage="$article['image'] ?? null"
    :jsonLd="$jsonLd"
    :overlayNav="true"
>
    <x-layout.page-hero
        :eyebrow="$article['categorie']"
        :title="$article['titre']"
        :subtitle="$article['extrait']"
        :breadcrumbs="[['label' => 'Ressources', 'href' => url('/blog')], ['label' => $article['titre']]]"
    >
        @if (! empty($article['published_at']))
            <p class="inline-flex items-center gap-2 rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                <x-ui.icon name="calendar" class="w-3.5 h-3.5" />
                Publié le {{ $article['published_at'] }}
            </p>
        @endif
    </x-layout.page-hero>

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            @if (! empty($article['image']))
                <figure class="mx-auto mb-14 max-w-[56rem] overflow-hidden rounded-[var(--radius-card)] bg-surface">
                    <img src="{{ $article['image'] }}" alt="Visuel de l'article « {{ $article['titre'] }} »" decoding="async" class="aspect-[16/9] h-full w-full object-cover" />
                </figure>
            @endif

            <article class="mx-auto max-w-[42rem] space-y-6 text-[16px] leading-[1.8] text-ink-soft sm:text-[17px]">
                @foreach (preg_split('/\R{2,}/', trim($article['contenu'] ?? '')) as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            </article>

            <x-ui.cta-panel
                class="mt-20"
                eyebrow="BESOIN D'UN AVIS SUR VOTRE DOSSIER ?"
                title="Évaluez votre situation fiscale en 2 minutes"
                :href="url('/diagnostic')"
                label="Faire le diagnostic"
            />
        </div>
    </section>
</x-layout.app>
