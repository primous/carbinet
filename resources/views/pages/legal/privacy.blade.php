<x-layout.app
    :overlayNav="true"
    title="Politique de Confidentialité — IFS Cabinet Conseil"
    description="Protection des données personnelles et secret professionnel chez International Fisc Solving (Cabinet IFS SARL), Bénin."
>
    <x-layout.page-hero
        eyebrow="PROTECTION DES DONNÉES"
        title="Politique de confidentialité"
        subtitle="Traitement strictement confidentiel des bilans fiscaux, demandes de rendez-vous et messages transmis au Cabinet IFS SARL."
    />

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-[44rem] divide-y divide-line text-[15px] leading-[1.75] text-ink-soft">
                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">1. Données collectées</h2>
                    <p>
                        Nous collectons uniquement les données strictement nécessaires à votre diagnostic fiscal, à la planification de vos rendez-vous et au traitement de vos messages : nom, téléphone/WhatsApp, adresse email, profil juridique et réponses au questionnaire.
                    </p>
                </section>

                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">2. Finalité & Secret professionnel</h2>
                    <p>
                        Vos informations sont exploitées exclusivement par les équipes habilitées du Cabinet IFS SARL pour préparer votre accompagnement fiscal, comptable ou juridique. Elles ne sont ni vendues ni cédées à des tiers.
                    </p>
                </section>

                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">3. Carte Google Maps</h2>
                    <p>
                        Les pages Accueil, Contact et Rendez-vous proposent une carte Google Maps indiquant l'emplacement du cabinet. Cette carte n'est chargée que si vous cliquez sur « Afficher la carte » : tant que vous ne cliquez pas, aucune donnée n'est transmise à Google.
                    </p>
                    <p>
                        Une fois la carte affichée, ou si vous suivez un lien « Ouvrir dans Google Maps », Google peut collecter certaines données techniques (par exemple votre adresse IP) et déposer des cookies, selon sa propre <a href="https://policies.google.com/privacy?hl=fr" target="_blank" rel="noopener noreferrer" class="font-medium text-primary-hover underline decoration-primary/30 underline-offset-4">politique de confidentialité</a>. Aucune des informations que vous saisissez dans nos formulaires n'est transmise à Google.
                    </p>
                </section>

                <section class="space-y-3 py-10 first:pt-0 last:pb-0">
                    <h2 class="mb-4 text-[1.35rem] font-medium tracking-[-0.02em] text-ink">4. Vos droits</h2>
                    <p>
                        Vous pouvez demander l'accès, la rectification ou la suppression de vos données à tout moment en écrivant à <a href="mailto:{{ $cabinet['email'] }}" class="font-medium text-primary-hover underline decoration-primary/30 underline-offset-4">{{ $cabinet['email'] }}</a> ou par téléphone au {{ $cabinet['phone'] }}.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layout.app>
