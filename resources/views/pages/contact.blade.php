@php
    $mapsUrl = $cabinet['maps_url'];
@endphp

<x-layout.app
    title="Contact & Localisation — IFS Cabinet Conseil"
    description="Contactez International Fisc Solving (Cabinet IFS SARL) au Bénin : téléphone {{ $cabinet['phone'] }}, WhatsApp, email, horaires et itinéraire Google Maps."
    :overlayNav="true"
>
    <x-layout.page-hero
        eyebrow="CONTACT DIRECT & ITINÉRAIRE"
        title="Échangez en toute confidentialité avec le cabinet."
        subtitle="Une question urgente, une demande de devis comptable ou une convocation DGI ? Joignez-nous directement par formulaire, téléphone ou WhatsApp."
    />

    <section class="bg-bg py-20 md:py-28">
        <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        <p class="flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-primary-hover">
                            <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                            Cabinet IFS SARL
                        </p>
                        <h2 class="mt-4 text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.15] tracking-[-0.025em] text-ink">Coordonnées du Cabinet IFS SARL</h2>

                        <dl class="mt-8 divide-y divide-line border-y border-line">
                            <div class="flex items-start gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-tint-blue text-primary-hover">
                                    <x-ui.icon name="phone" class="w-[1.1rem] h-[1.1rem]" />
                                </span>
                                <div>
                                    <dt class="text-xs font-medium text-muted">Téléphone / WhatsApp</dt>
                                    <dd class="mt-1"><a href="{{ $cabinet['phone_href'] }}" class="whitespace-nowrap text-base font-semibold text-ink hover:text-primary-hover">{{ $cabinet['phone'] }}</a></dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-tint-blue text-primary-hover">
                                    <x-ui.icon name="mail" class="w-[1.1rem] h-[1.1rem]" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-xs font-medium text-muted">Email</dt>
                                    <dd class="mt-1"><a href="mailto:{{ $cabinet['email'] }}" class="break-all text-[15px] font-medium text-ink hover:text-primary-hover">{{ $cabinet['email'] }}</a></dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-tint-blue text-primary-hover">
                                    <x-ui.icon name="clock" class="w-[1.1rem] h-[1.1rem]" />
                                </span>
                                <div>
                                    <dt class="text-xs font-medium text-muted">Horaires</dt>
                                    <dd class="mt-1 space-y-0.5 text-[15px] text-ink">
                                        @foreach (\App\Support\CabinetSettings::hoursLines() as $line)
                                            <p>{{ $line }}</p>
                                        @endforeach
                                        <p class="text-sm text-muted">(RDV recommandés)</p>
                                    </dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[var(--radius-control)] bg-tint-blue text-primary-hover">
                                    <x-ui.icon name="map-pin" class="w-[1.1rem] h-[1.1rem]" />
                                </span>
                                <div>
                                    <dt class="text-xs font-medium text-muted">Adresse & Google Maps</dt>
                                    <dd class="mt-1 text-[15px] text-ink">
                                        <p>IFS Cabinet Conseil, Bénin</p>
                                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-primary-hover underline decoration-primary/30 underline-offset-4 hover:decoration-primary-hover">
                                            Voir sur Google Maps
                                            <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                                        </a>
                                    </dd>
                                </div>
                            </div>
                        </dl>

                        <a href="{{ $cabinet['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-[var(--radius-pill)] bg-secondary px-6 text-sm font-semibold text-white transition-colors duration-200 hover:bg-secondary-hover sm:w-auto">
                            <x-ui.icon name="message-square" class="w-4 h-4" />
                            Écrire sur WhatsApp
                        </a>
                    </div>
                </aside>

                <div class="lg:col-span-7">
                    <livewire:contact-form />
                </div>
            </div>

            <x-ui.map class="mt-16 h-80 sm:h-[26rem]" />
        </div>
    </section>
</x-layout.app>
