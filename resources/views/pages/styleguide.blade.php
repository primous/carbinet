<x-layout.app
    title="Styleguide Design System — IFS Cabinet Conseil"
    description="Référentiel visuel interne : tokens couleur, échelle typographique Geist et composants UI IFS Cabinet Conseil."
>
    <x-layout.section tone="bg" :grid="true">
        <x-layout.container>
            <x-ui.section-heading
                as="h1"
                eyebrow="STYLEGUIDE · SWISS FINANCIAL GRID"
                title="Référentiel des composants & tokens"
                subtitle="Page de vérification visuelle à 375 px, 768 px et 1280 px pour valider la cohérence de la charte 70 / 18 / 7 / 5."
                :dot="true"
            />
        </x-layout.container>
    </x-layout.section>

    <x-layout.section tone="surface">
        <x-layout.container class="space-y-12">
            {{-- Palette --}}
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold text-ink">1. Tokens de couleur</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] border border-line bg-bg"></div>
                        <p class="font-sans text-xs font-semibold text-ink">bg</p>
                        <p class="font-sans text-xs text-muted">70 % fond</p>
                    </div>
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] border border-line bg-surface"></div>
                        <p class="font-sans text-xs font-semibold text-ink">surface</p>
                        <p class="font-sans text-xs text-muted">70 % clair</p>
                    </div>
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] bg-secondary"></div>
                        <p class="font-sans text-xs font-semibold text-ink">secondary / ink</p>
                        <p class="font-sans text-xs text-muted">18 % ancrage</p>
                    </div>
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] bg-primary"></div>
                        <p class="font-sans text-xs font-semibold text-ink">primary</p>
                        <p class="font-sans text-xs text-muted">7 % identité</p>
                    </div>
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] bg-accent"></div>
                        <p class="font-sans text-xs font-semibold text-ink">accent</p>
                        <p class="font-sans text-xs text-muted">≤ 5 % action</p>
                    </div>
                    <div class="rounded-[var(--radius-card)] border border-line bg-bg p-4 space-y-2">
                        <div class="h-10 rounded-[var(--radius-control)] bg-tint-blue border border-primary/25"></div>
                        <p class="font-sans text-xs font-semibold text-ink">tint-blue</p>
                        <p class="font-sans text-xs text-muted">actif doux</p>
                    </div>
                </div>
            </div>

            {{-- Boutons --}}
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold text-ink">2. Boutons & États</h2>
                <div class="flex flex-wrap items-center gap-3 rounded-[var(--radius-card)] border border-line bg-bg p-6">
                    <x-ui.button variant="accent" icon="arrow-right">Accent (#FF6B00 + #0A0A0A)</x-ui.button>
                    <x-ui.button variant="primary" icon="check">Primary (#1B72D6)</x-ui.button>
                    <x-ui.button variant="secondary">Secondary (#0A0A0A)</x-ui.button>
                    <x-ui.button variant="outline">Outline</x-ui.button>
                    <x-ui.button variant="ghost">Ghost</x-ui.button>
                    <x-ui.button variant="secondary" :disabled="true">Disabled</x-ui.button>
                </div>
                <div class="flex flex-wrap items-center gap-3 rounded-[var(--radius-card)] border border-secondary-hover bg-secondary p-6">
                    <x-ui.button variant="accent" icon="arrow-right">CTA Hero sombre</x-ui.button>
                    <x-ui.button variant="outline-dark" icon="calendar">Outline dark</x-ui.button>
                    <x-ui.button variant="ghost-dark">Ghost dark</x-ui.button>
                </div>
            </div>

            {{-- Badges, Alertes & Cartes --}}
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold text-ink">3. Badges, Alertes & Cartes</h2>
                <div class="flex flex-wrap gap-2.5">
                    <x-ui.badge variant="default">Défaut</x-ui.badge>
                    <x-ui.badge variant="active" :dot="true">Actif</x-ui.badge>
                    <x-ui.badge variant="primary">Pilier 01</x-ui.badge>
                    <x-ui.badge variant="accent">Attention</x-ui.badge>
                    <x-ui.badge variant="success">Conforme</x-ui.badge>
                    <x-ui.badge variant="danger">Critique</x-ui.badge>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-ui.alert variant="info" title="Information">Lecture conforme aux textes DGI.</x-ui.alert>
                    <x-ui.alert variant="warning" title="Vigilance">Un levier légal identifié.</x-ui.alert>
                    <x-ui.alert variant="success" title="Validation">Dossier enregistré.</x-ui.alert>
                    <x-ui.alert variant="danger" title="Risque critique">Score inférieur à 50/100.</x-ui.alert>
                </div>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
