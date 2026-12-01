@php
    $faq = [
        ['q' => 'Mes réponses restent-elles confidentielles ?', 'a' => "Oui. Les informations transmises servent exclusivement à calculer votre indice /100 et, si vous le souhaitez, à préparer votre entretien avec Cabinet IFS SARL. Aucune donnée n'est partagée avec des tiers."],
        ['q' => 'Ce diagnostic remplace-t-il un audit comptable et fiscal complet ?', 'a' => "Non. Il constitue un premier indicateur de maturité et de risque en 2 minutes. Lors de la consultation confidentielle, nos conseillers analysent vos liasses, déclarations DGI et pièces probantes."],
        ['q' => 'Puis-je envoyer directement mon résultat par WhatsApp ?', 'a' => "Oui. Dès l'affichage de votre score /100, un bouton génère un message pré-rempli vers notre ligne professionnelle " . $cabinet['phone'] . "."],
    ];
@endphp

<x-layout.app
    title="Diagnostic Fiscal Express (2 min) — IFS Cabinet Conseil"
    description="Évaluez gratuitement votre conformité DGI et SYSCOHADA au Bénin en 4 étapes : obtenez votre score /100 et 3 recommandations légales immédiates."
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="OUTIL INTERACTIF · 4 ÉTAPES"
        title="Diagnostic Express de Sécurité Fiscale"
        subtitle="Mesurez votre niveau d'exposition face à l'administration fiscale béninoise et identifiez vos marges d'optimisation 100 % légales."
    />

    <section id="diagnostic" class="scroll-mt-20 bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div id="diagnostic-simulateur">
                <livewire:diagnostic-wizard :split="true" />
            </div>
        </div>
    </section>

    <section class="bg-bg pb-20 md:pb-28">
        <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center">
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.06em] text-primary-hover">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    QUESTIONS FRÉQUENTES
                </p>
                <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.18] tracking-[-0.025em] text-ink">Comment fonctionne ce diagnostic ?</h2>
            </div>
            <x-ui.faq-list :items="$faq" class="mx-auto mt-12 max-w-2xl" />
        </div>
    </section>
</x-layout.app>
