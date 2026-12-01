@php
    /*
     | Diagnostic Express — vue unique.
     | $split = true (accueil) : carte à 2 volets (volet sombre de progression + volet questionnaire).
     | $split = false (page /diagnostic) : volet questionnaire seul dans une carte.
     */
    // Questions, réponses et barème : copywriting validé (App\Support\DiagnosticQuestions).
    $steps = \App\Support\DiagnosticQuestions::STEPS;
    $stepLabels = array_map(fn ($st) => $st['label'], $steps);

    $answers = [];
    foreach ($steps as $i => $st) {
        $answers[$i] = $st['options'][$this->{$st['field']}]['title'] ?? null;
    }

    $levelStyles = [
        'critique' => ['stroke' => 'text-danger', 'dot' => 'bg-danger', 'pill' => 'text-danger'],
        'modere' => ['stroke' => 'text-accent', 'dot' => 'bg-accent', 'pill' => 'text-ink'],
        'maitrise' => ['stroke' => 'text-success', 'dot' => 'bg-success', 'pill' => 'text-success-text'],
    ];
    $levelKey = array_key_exists($niveauRisque, $levelStyles) ? $niveauRisque : 'modere';
    $level = \App\Support\DiagnosticQuestions::LEVELS[$levelKey] + $levelStyles[$levelKey];

    // Détail réel du score (même barème que le calcul serveur).
    $breakdown = [
        ['label' => $steps[2]['label'], 'value' => \App\Support\DiagnosticQuestions::percent(2, $comptabilite_declarations)],
        ['label' => $steps[3]['label'], 'value' => \App\Support\DiagnosticQuestions::percent(3, $strategie_optimisation)],
    ];

    $recoTags = [
        ['label' => 'Prioritaire', 'class' => 'bg-tint-orange text-ink'],
        ['label' => 'Recommandé', 'class' => 'bg-tint-blue text-primary-hover'],
        ['label' => 'Opportunité', 'class' => 'bg-surface text-success-text'],
    ];

    $ring = 2 * M_PI * 52;
    $dashOffset = round($ring * (1 - ($score / 100)), 2);
    $progress = $submitted ? 100 : ($step / 4) * 100;
@endphp

<div
    class="{{ $split
        ? 'grid grid-cols-1 overflow-hidden rounded-[var(--radius-panel)] border border-line bg-bg shadow-[var(--shadow-float)] lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]'
        : 'rounded-[var(--radius-card)] border border-line bg-bg shadow-[var(--shadow-card)]' }}"
>
    {{-- ═══════════ Volet sombre (accueil uniquement) ═══════════ --}}
    @if ($split)
        <aside class="relative isolate flex flex-col overflow-hidden bg-secondary px-6 py-8 text-white sm:px-8 sm:py-10 lg:px-10 lg:py-12">
            <svg class="pointer-events-none absolute -right-24 -top-24 -z-10 h-80 w-80 text-white/[0.07]" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                <circle cx="200" cy="200" r="198" stroke="currentColor" />
                <circle cx="200" cy="200" r="140" stroke="currentColor" />
            </svg>

            <p class="inline-flex items-center gap-2 self-start rounded-[var(--radius-pill)] border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-white">
                <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                Auto-évaluation confidentielle
            </p>

            <h2 class="mt-6 text-[clamp(1.75rem,2.8vw,2.35rem)] font-bold leading-[1.1] tracking-[-0.03em] text-white">
                Quel est votre niveau réel d'exposition fiscale ?
            </h2>
            <p class="mt-4 text-sm leading-relaxed text-line sm:text-[15px]">
                Répondez à 4 questions rapides pour obtenir votre score de sécurité fiscale sur 100 et 3 recommandations immédiates adaptées à votre situation.
            </p>

            {{-- Progression --}}
            <ol class="mt-10 hidden space-y-1 lg:block" aria-label="Progression du diagnostic">
                @foreach ($stepLabels as $i => $label)
                    @php
                        $done = $submitted || $i < $step;
                        $current = ! $submitted && $i === $step;
                    @endphp
                    <li
                        class="relative flex items-start gap-4 rounded-[var(--radius-control)] px-3 py-3 transition-colors duration-300 {{ $current ? 'bg-white/[0.07] ring-1 ring-white/10' : '' }}"
                        @if ($current) aria-current="step" @endif
                    >
                        @if (! $loop->last)
                            <span class="absolute left-[1.65rem] top-12 h-[calc(100%-2.25rem)] w-px {{ $done ? 'bg-success' : 'bg-white/10' }}" aria-hidden="true"></span>
                        @endif

                        <span class="relative inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold transition-colors duration-300
                            {{ $done ? 'bg-success text-white' : ($current ? 'bg-primary text-white ring-4 ring-primary/25' : 'border border-white/15 text-line/70') }}">
                            @if ($done)
                                <x-ui.icon name="check" class="w-3.5 h-3.5" />
                            @else
                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                            @endif
                        </span>

                        <span class="min-w-0 flex-1 pt-0.5">
                            <span class="flex items-center justify-between gap-3">
                                <span class="text-sm font-medium {{ $done || $current ? 'text-white' : 'text-line/60' }}">{{ $label }}</span>
                                @if ($current)
                                    <span class="shrink-0 whitespace-nowrap rounded-[var(--radius-pill)] bg-primary/25 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.06em] text-white">En cours</span>
                                @endif
                            </span>
                            @if ($done && $answers[$i])
                                <span class="mt-0.5 block truncate text-xs text-success">{{ $answers[$i] }}</span>
                            @endif
                        </span>
                    </li>
                @endforeach
            </ol>

            {{-- Repères --}}
            <div class="mt-10 hidden flex-col gap-3 rounded-[var(--radius-card)] border border-white/10 bg-white/[0.04] p-4 lg:mt-auto lg:flex xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-[var(--radius-control)] bg-white/10 text-white">
                        <x-ui.icon name="lock" class="w-4 h-4" />
                    </span>
                    <span>
                        <span class="block text-[13px] font-semibold text-white">Confidentiel</span>
                        <span class="block text-xs text-line">Temps estimé : 2 min</span>
                    </span>
                </div>
                <div class="flex items-center gap-2.5 rounded-[var(--radius-control)] border border-white/10 bg-secondary px-3 py-2">
                    <svg viewBox="0 0 36 36" class="h-8 w-8 -rotate-90" aria-hidden="true">
                        <circle cx="18" cy="18" r="14" fill="none" stroke="currentColor" stroke-width="3.5" class="text-white/15" />
                        <circle cx="18" cy="18" r="14" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="87.96" stroke-dashoffset="{{ $submitted ? round(87.96 * (1 - $score / 100), 2) : 26 }}" class="text-success" />
                    </svg>
                    <span>
                        <span class="block text-[13px] font-semibold text-white">Score /100</span>
                        <span class="block text-xs text-line">+ 3 recommandations</span>
                    </span>
                </div>
            </div>
        </aside>
    @endif

    {{-- ═══════════ Volet questionnaire / résultat ═══════════ --}}
    <div class="flex flex-col p-5 sm:p-8 {{ $split ? 'lg:min-h-[40rem] lg:p-10' : '' }}">
        {{-- En-tête : étape + progression --}}
        <div>
            <div class="flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.06em] text-ink">
                    <span class="h-1.5 w-1.5 rounded-full {{ $submitted ? $level['dot'] : 'bg-ink' }}" aria-hidden="true"></span>
                    @if ($submitted)
                        Synthèse de votre diagnostic
                    @else
                        Étape {{ str_pad($step, 2, '0', STR_PAD_LEFT) }} / 04
                    @endif
                </span>

                @if ($submitted)
                    <span class="inline-flex items-center gap-1.5 rounded-[var(--radius-pill)] border border-line bg-surface px-2.5 py-1 text-xs font-semibold {{ $level['pill'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $level['dot'] }}" aria-hidden="true"></span>
                        {{ $level['title'] }}
                    </span>
                @else
                    <span class="rounded-[var(--radius-pill)] bg-surface px-2.5 py-1 text-xs font-medium text-ink-soft">{{ $stepLabels[$step] }}</span>
                @endif
            </div>

            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-surface" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) $progress }}" aria-label="Progression du diagnostic">
                <div class="h-full rounded-full bg-primary transition-[width] duration-500 ease-[var(--ease-out)]" style="width: {{ $progress }}%"></div>
            </div>
        </div>

        @if ($rateLimitError)
            <x-ui.alert variant="danger" class="mt-6">
                {{ $rateLimitError }}
            </x-ui.alert>
        @endif

        @if (! $submitted)
            <form wire:submit="submit" class="mt-8 flex flex-1 flex-col">
                <div class="hidden" aria-hidden="true">
                    <label for="diag-website">Site web</label>
                    <input id="diag-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>

                <fieldset wire:key="step-{{ $step }}" class="flex-1">
                    <legend class="text-xl font-semibold leading-snug tracking-[-0.015em] text-ink sm:text-[1.4rem]">{{ str_pad($step, 2, '0', STR_PAD_LEFT) }}. {{ $steps[$step]['question'] }}</legend>
                    <p class="mt-2 text-sm text-ink-soft">Sélectionnez l'option qui correspond le mieux à votre situation actuelle.</p>

                    @php
                        $model = $steps[$step]['field'];
                        $options = $steps[$step]['options'];
                        $layout = in_array($step, [1, 4], true) ? 'grid' : 'list';
                    @endphp

                    <div class="mt-6 grid gap-3 {{ $layout === 'grid' ? 'grid-cols-1 sm:grid-cols-2 sm:gap-4' : 'grid-cols-1' }}">
                        @foreach ($options as $val => $option)
                            <label
                                class="group/opt relative flex cursor-pointer rounded-[var(--radius-card)] border border-line bg-bg transition-[border-color,background-color,box-shadow] duration-200 hover:border-ink/30 has-[:checked]:border-primary has-[:checked]:bg-tint-blue/60 has-[:checked]:shadow-[0_0_0_1px_var(--color-primary)] has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary has-[:focus-visible]:ring-offset-2
                                    {{ $layout === 'grid' ? 'items-center gap-4 p-4 sm:min-h-[8.5rem] sm:flex-col sm:items-stretch sm:gap-0 sm:p-5' : 'items-center gap-4 p-4' }}"
                            >
                                <input type="radio" name="{{ $model }}" wire:model="{{ $model }}" value="{{ $val }}" @checked($this->{$model} === $val) class="sr-only">

                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-surface text-ink transition-colors duration-200 group-has-[:checked]/opt:bg-primary group-has-[:checked]/opt:text-white">
                                    <x-ui.icon :name="$option['icon']" class="w-[1.15rem] h-[1.15rem]" />
                                </span>

                                <span class="{{ $layout === 'grid' ? 'min-w-0 flex-1 sm:mt-auto sm:block sm:flex-none sm:pt-5 sm:pr-6' : 'min-w-0 flex-1' }}">
                                    <span class="block text-[15px] font-semibold leading-snug text-ink">{{ $option['title'] }}</span>
                                    @if (! empty($option['desc']))
                                        <span class="mt-1 block text-[13px] leading-relaxed text-ink-soft">{{ $option['desc'] }}</span>
                                    @endif
                                </span>

                                <span class="{{ $layout === 'grid' ? 'shrink-0 sm:absolute sm:right-4 sm:top-4' : 'shrink-0' }} inline-flex h-5 w-5 items-center justify-center rounded-full border border-line bg-bg text-white transition-colors duration-200 group-has-[:checked]/opt:border-primary group-has-[:checked]/opt:bg-primary" aria-hidden="true">
                                    <x-ui.icon name="check" class="w-3 h-3 opacity-0 transition-opacity duration-150 group-has-[:checked]/opt:opacity-100" />
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error($model)
                        <p class="mt-3 text-sm font-medium text-danger" role="alert">{{ $message }}</p>
                    @enderror

                    @if ($step === 4)
                        <p class="mt-8 border-t border-line pt-6 text-sm font-semibold text-ink">Vos coordonnées pour recevoir votre bilan</p>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <x-ui.field name="nom_prospect" label="Nom & Prénom" placeholder="Ex. Koffi Mensah" :required="true" wire:model="nom_prospect" :error="$errors->first('nom_prospect')" />
                            <x-ui.field name="telephone" label="Téléphone / WhatsApp" type="tel" placeholder="+229 01 ..." :required="true" wire:model="telephone" :error="$errors->first('telephone')" />
                            <div class="sm:col-span-2">
                                <x-ui.field name="email" label="Email professionnel (optionnel)" type="email" placeholder="dirigeant@entreprise.bj" wire:model="email" :error="$errors->first('email')" />
                            </div>
                        </div>
                    @endif
                </fieldset>

                {{-- Pied : confidentialité / retour + action --}}
                <div class="mt-8 flex flex-col-reverse gap-4 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                    @if ($step > 1)
                        <button type="button" wire:click="previousStep" class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 self-start rounded-[var(--radius-control)] px-2 text-sm font-medium text-ink-soft transition-colors hover:text-ink sm:self-auto">
                            <x-ui.icon name="arrow-left" class="w-4 h-4" />
                            Retour
                        </button>
                    @else
                        <span class="inline-flex items-center gap-2 text-[13px] text-muted">
                            <x-ui.icon name="shield-check" class="w-4 h-4" />
                            Confidentiel · Zéro engagement
                        </span>
                    @endif

                    @if ($step < 4)
                        <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep" class="inline-flex min-h-12 cursor-pointer items-center justify-center gap-2.5 rounded-[var(--radius-control)] bg-secondary px-6 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-hover disabled:opacity-60">
                            Continuer
                            <x-ui.icon name="arrow-right" class="w-4 h-4" wire:loading.remove wire:target="nextStep" />
                            <span wire:loading wire:target="nextStep" class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true"></span>
                        </button>
                    @else
                        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="inline-flex min-h-12 cursor-pointer items-center justify-center gap-2.5 rounded-[var(--radius-control)] bg-accent px-6 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover disabled:opacity-60">
                            Calculer mon score /100
                            <x-ui.icon name="arrow-right" class="w-4 h-4" wire:loading.remove wire:target="submit" />
                            <span wire:loading wire:target="submit" class="h-4 w-4 animate-spin rounded-full border-2 border-ink/25 border-t-ink" aria-hidden="true"></span>
                        </button>
                    @endif
                </div>
            </form>
        @else
            {{-- ═══════════ Résultat ═══════════ --}}
            <div class="mt-8 flex flex-1 flex-col">
                <div class="grid grid-cols-1 items-center gap-6 rounded-[var(--radius-card)] border border-line bg-surface p-5 sm:grid-cols-[auto_1fr] sm:gap-8 sm:p-6">
                    <div class="relative mx-auto h-32 w-32 shrink-0 sm:mx-0" aria-hidden="true">
                        <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90">
                            <circle cx="60" cy="60" r="52" fill="none" stroke="currentColor" stroke-width="9" class="text-line" />
                            <circle cx="60" cy="60" r="52" fill="none" stroke="currentColor" stroke-width="9" stroke-linecap="round" stroke-dasharray="{{ round($ring, 2) }}" stroke-dashoffset="{{ $dashOffset }}" class="{{ $level['stroke'] }} transition-[stroke-dashoffset] duration-700" />
                        </svg>
                        <span class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-[2rem] font-bold leading-none tracking-[-0.04em] text-ink">{{ $score }}<span class="text-sm font-medium tracking-normal text-muted">/100</span></span>
                            <span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-muted">Sécurité</span>
                        </span>
                    </div>

                    <div class="min-w-0">
                        <p class="sr-only">Score de sécurité fiscale : {{ $score }} sur 100.</p>
                        <h3 class="text-lg font-semibold leading-snug text-ink sm:text-xl">{{ $level['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $level['message'] }}</p>
                    </div>

                    <dl class="space-y-3 border-t border-line pt-5 sm:col-span-2">
                        @foreach ($breakdown as $item)
                            <div class="flex items-center gap-3 text-xs">
                                <dt class="w-32 shrink-0 text-ink-soft sm:w-36">{{ $item['label'] }}</dt>
                                <dd class="h-1.5 flex-1 overflow-hidden rounded-full bg-line" aria-hidden="true">
                                    <span class="block h-full rounded-full bg-primary transition-[width] duration-700" style="width: {{ $item['value'] }}%"></span>
                                </dd>
                                <dd class="w-10 shrink-0 text-right font-semibold text-ink">{{ $item['value'] }} %</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <h4 class="mt-8 text-xs font-semibold uppercase tracking-[0.06em] text-muted">Vos 3 recommandations immédiates</h4>
                <ol class="mt-3 space-y-3">
                    @foreach ($recommandations as $idx => $rec)
                        @php $tag = $recoTags[$idx] ?? $recoTags[2]; @endphp
                        <li class="flex items-start gap-3.5 rounded-[var(--radius-card)] border border-line bg-bg p-4">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-surface text-xs font-semibold text-ink">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="min-w-0 flex-1 pt-0.5 text-sm leading-relaxed text-ink">{{ $rec }}</p>
                            <span class="hidden shrink-0 rounded-[var(--radius-pill)] px-2.5 py-1 text-[11px] font-semibold sm:inline-flex {{ $tag['class'] }}">{{ $tag['label'] }}</span>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                    <button type="button" wire:click="resetWizard" class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 self-start px-2 text-sm font-medium text-ink-soft transition-colors hover:text-ink sm:self-auto">
                        <x-ui.icon name="refresh" class="w-4 h-4" />
                        Recommencer
                    </button>

                    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="{{ $this->whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[var(--radius-control)] border border-line px-5 text-sm font-medium text-ink transition-colors duration-200 hover:border-ink">
                            <x-ui.icon name="message-square" class="w-4 h-4" />
                            Discuter de mon score sur WhatsApp
                        </a>
                        <a href="{{ url('/rendez-vous?diagnostic_id=' . $diagnosticId) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[var(--radius-control)] bg-secondary px-5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-hover">
                            <x-ui.icon name="calendar" class="w-4 h-4" />
                            Transférer mon bilan vers une demande de RDV
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
