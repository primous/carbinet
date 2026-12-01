{{--
    Accueil · Section 3 — Diagnostic Express de Sécurité Fiscale
    Carte unique à 2 volets (livewire:diagnostic-wizard en mode split) :
    volet sombre (titre, progression, repères) + volet blanc (questions, résultat).
--}}
<section id="diagnostic" class="scroll-mt-20 bg-bg py-24 md:py-32">
    <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
        <div id="diagnostic-simulateur">
            <livewire:diagnostic-wizard :split="true" />
        </div>
    </div>
</section>
