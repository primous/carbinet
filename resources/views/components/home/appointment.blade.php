{{--
    Accueil · Section 6 — Prise de Rendez-vous & Contact
    Panneau final de la maquette, en noir d'ancrage : texte + informations à gauche, carte d'interface
    (ici le vrai formulaire) à droite, arcs fins en décor.
--}}
@php
    $mapsUrl = $cabinet['maps_url'];
@endphp

<section id="rendez-vous" class="scroll-mt-20 bg-bg pb-20 md:pb-28">
    <div class="mx-auto w-full max-w-[72rem] px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[var(--radius-card)] bg-secondary px-3 py-12 text-white sm:px-10 sm:py-14 lg:px-14 lg:py-16">
            <svg class="pointer-events-none absolute -top-48 left-[38%] h-[30rem] w-[30rem] text-white/10" viewBox="0 0 400 400" fill="none" aria-hidden="true">
                <circle cx="200" cy="200" r="198" stroke="currentColor" />
                <circle cx="200" cy="200" r="140" stroke="currentColor" />
                <circle cx="200" cy="200" r="82" stroke="currentColor" />
            </svg>

            <div class="relative grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-5">
                    <span class="inline-flex items-center gap-2 font-sans text-[11px] font-medium uppercase tracking-[0.06em] text-line"><span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>Passez à l'action</span>
                    <h2 class="mt-4 max-w-[16ch] text-[clamp(1.6rem,2.6vw,2.1rem)] font-medium leading-[1.18] tracking-[-0.025em] text-white">
                        Planifiez votre consultation confidentielle.
                    </h2>
                    <p class="mt-4 max-w-[28rem] text-sm leading-relaxed text-line">
                        Un premier échange structuré pour analyser votre situation fiscale, comptable ou juridique et définir un plan d'action clair. <em>Rendez-vous recommandés.</em>
                    </p>

                    <dl class="mt-8 space-y-4 text-[13px]">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                <x-ui.icon name="phone" class="w-3.5 h-3.5" />
                            </span>
                            <div>
                                <dt class="text-line">Téléphone / WhatsApp</dt>
                                <dd><a href="{{ $cabinet['phone_href'] }}" class="whitespace-nowrap font-sans text-sm font-medium text-white hover:underline">{{ $cabinet['phone'] }}</a></dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                <x-ui.icon name="clock" class="w-3.5 h-3.5" />
                            </span>
                            <div>
                                <dt class="text-line">Horaires d'ouverture</dt>
                                <dd class="text-white">@foreach (\App\Support\CabinetSettings::hoursLines() as $line)<span class="block">{{ $line }}</span>@endforeach</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                <x-ui.icon name="map-pin" class="w-3.5 h-3.5" />
                            </span>
                            <div>
                                <dt class="text-line">Localisation</dt>
                                <dd class="text-white">
                                    Cabinet IFS SARL, Bénin —
                                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium underline decoration-white/40 underline-offset-4 hover:decoration-white">Ouvrir l'itinéraire sur Google Maps</a>
                                </dd>
                            </div>
                        </div>
                    </dl>

                    <x-ui.map class="mt-8 h-72 border-secondary-hover" />
                </div>

                <div class="lg:col-span-7">
                    <livewire:appointment-form />
                </div>
            </div>
        </div>
    </div>
</section>
