<x-layout.app
    :overlayNav="true"
    title="Mentions Légales — IFS Cabinet Conseil"
    description="Mentions légales du site officiel d'International Fisc Solving (Cabinet IFS SARL), Bénin."
>
    <x-layout.page-hero
        eyebrow="INFORMATIONS LÉGALES"
        title="Mentions légales"
        subtitle="Identification de l'éditeur, hébergement et cadre réglementaire du site International Fisc Solving."
    />

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-[44rem] divide-y divide-line text-[15px] leading-[1.75] text-ink-soft">
                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">1. Éditeur du site</h2>
                    <p><strong class="font-semibold text-ink">Enseigne :</strong> IFS Cabinet Conseil — <strong class="font-semibold text-ink">Marque :</strong> International Fisc Solving</p>
                    <p><strong class="font-semibold text-ink">Raison sociale :</strong> Cabinet IFS SARL</p>
                    <p><strong class="font-semibold text-ink">Direction :</strong> Orpheric Joris TOKPO, Associé-Gérant</p>
                    <p><strong class="font-semibold text-ink">Siège :</strong> République du Bénin</p>
                    <p><strong class="font-semibold text-ink">Téléphone / WhatsApp :</strong> {{ $cabinet['phone'] }} — <strong class="font-semibold text-ink">Email :</strong> {{ $cabinet['email'] }}</p>
                </section>

                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">2. Nature des contenus & Diagnostic Express</h2>
                    <p>
                        Les articles, simulations et résultats issus du « Diagnostic Express de Sécurité Fiscale » ont une portée informative et préparatoire. Ils ne constituent pas un acte juridique ou fiscal opposable sans analyse complète des pièces comptables et déclaratives par un conseiller du Cabinet IFS SARL.
                    </p>
                </section>

                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">3. Propriété intellectuelle</h2>
                    <p>
                        La marque International Fisc Solving, les logos, textes et éléments graphiques présents sur ce site sont la propriété exclusive du Cabinet IFS SARL. Toute reproduction sans autorisation écrite préalable est interdite.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layout.app>
