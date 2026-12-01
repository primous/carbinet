<x-layout.app
    title="Prendre Rendez-vous — IFS Cabinet Conseil"
    description="Réservez une consultation confidentielle au cabinet ou en ligne avec International Fisc Solving au Bénin ({{ $cabinet['phone'] }})."
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="AGENDA CONFIDENTIEL"
        title="Réserver une consultation fiscale ou juridique"
        subtitle="Choisissez le créneau qui vous convient. Lundi à vendredi de 08h00 à 18h00, et samedi de 08h00 à 14h00."
    />

    <div class="pt-20 md:pt-28">
        <x-home.appointment />
    </div>
</x-layout.app>
