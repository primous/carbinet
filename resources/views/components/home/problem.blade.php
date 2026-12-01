{{--
    Accueil · Section 2 — Le Problème Unique
    Rangée « visuel à gauche / texte à droite » de la maquette : section noire pleine largeur, panneau gris anthracite avec
    3 cartes flottantes décalées qui débordent du panneau (les 3 cartes de risques).
--}}
@php
    $risks = [
        [
            'icon' => 'calculator',
            'title' => 'Surimposition silencieuse',
            'text' => 'Absence de structuration adaptée à la taille de votre entreprise, entraînant une perte directe de trésorerie chaque année.',
            'align' => 'self-end', 'shift' => 'translate-x-3 sm:translate-x-8',
        ],
        [
            'icon' => 'alert-triangle',
            'title' => 'Exposition au redressement',
            'text' => "Tenue de livres approximative ou déclarations de revenus tardives qui fragilisent votre dossier face à l'administration fiscale.",
            'align' => 'self-start', 'shift' => '-translate-x-3 sm:-translate-x-8',
        ],
        [
            'icon' => 'scale',
            'title' => 'Décisions sans visibilité juridique',
            'text' => 'Croissance freinée par un manque de cadrage en droit des affaires et en analyse financière des risques.',
            'align' => 'self-end', 'shift' => 'translate-x-2 sm:translate-x-5',
        ],
    ];
@endphp

<section id="probleme" class="scroll-mt-20 bg-secondary py-24 text-white md:py-32">
    <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-2 lg:gap-20">
            <div class="order-2 lg:order-1">
                <div class="mx-auto flex max-w-[22rem] flex-col gap-4 rounded-[var(--radius-card)] bg-secondary-hover px-4 py-10 sm:max-w-[24rem] sm:px-6">
                    @foreach ($risks as $index => $risk)
                        <div
                            class="reveal w-[88%] {{ $risk['align'] }}"
                            style="--i: {{ $index }}"
                            x-data
                            x-intersect.once="$el.classList.add('is-visible')"
                        >
                            <div class="{{ $risk['shift'] }} rounded-[var(--radius-control)] {{ $index === 1 ? 'border-b-[3px] border-b-primary' : '' }} bg-bg p-3.5 text-ink shadow-[0_20px_40px_-20px_rgba(0,0,0,0.6)]">
                                <div class="flex items-center gap-2.5">
                                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                        <x-ui.icon :name="$risk['icon']" class="w-3.5 h-3.5" />
                                    </span>
                                    <h3 class="text-[13px] font-medium leading-snug text-ink">{{ $risk['title'] }}</h3>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-ink-soft">{{ $risk['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <span class="inline-flex items-center gap-2 font-sans text-[11px] font-medium uppercase tracking-[0.06em] text-line"><span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>Le constat sur le terrain</span>
                <h2 class="mt-5 max-w-[18ch] text-[clamp(2rem,3.6vw,2.9rem)] font-medium leading-[1.1] tracking-[-0.03em] text-white">
                    Une fiscalité subie coûte deux fois plus cher qu'une fiscalité maîtrisée.
                </h2>
                <p class="mt-5 max-w-[30rem] text-[15px] leading-relaxed text-line">
                    La majorité des dirigeants d'entreprises et contribuables font face au même dilemme : soit ils paient trop d'impôts par méconnaissance des dispositifs légaux, soit ils accumulent des erreurs déclaratives qui exposent leur activité à des pénalités lourdes lors d'un contrôle fiscal.
                </p>
                <a
                    href="#diagnostic"
                    class="mt-8 inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] bg-bg px-5 text-sm font-medium text-ink transition-colors duration-200 hover:bg-line"
                >
                    <span>Évaluer mon risque fiscal</span>
                    <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </a>
            </div>
        </div>
    </div>
</section>
