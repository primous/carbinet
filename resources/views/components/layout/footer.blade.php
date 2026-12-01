{{--
    Pied de page — panneau noir arrondi (inset), en écho au hero.
    Textes : copywriting validé (identité, navigation, contact & réseaux, copyright).
--}}
@php
    $cabinetPhone = $cabinet['phone'];
    $cabinetEmail = $cabinet['email'];
    $cabinetHours = $cabinet['hours'];
    $mapsUrl = $cabinet['maps_url'];

    $navigation = [
        ['label' => 'Le Problème', 'href' => url('/') . '#probleme'],
        ['label' => 'Diagnostic Fiscal', 'href' => url('/diagnostic')],
        ['label' => 'Nos Services', 'href' => url('/services')],
        ['label' => 'Orpheric Joris TOKPO', 'href' => url('/a-propos')],
        ['label' => 'Prendre RDV', 'href' => url('/rendez-vous')],
    ];

    $resources = [
        ['label' => 'Ressources Fiscales', 'href' => url('/blog')],
        ['label' => 'Contact & Localisation', 'href' => url('/contact')],
        ['label' => 'Itinéraire Google Maps', 'href' => $mapsUrl, 'external' => true],
        ['label' => 'Mentions légales', 'href' => url('/mentions-legales')],
        ['label' => 'Confidentialité', 'href' => url('/confidentialite')],
    ];

    $socials = [
        ['label' => "LinkedIn d'Orpheric Joris TOKPO", 'href' => $cabinet['linkedin_url'], 'icon' => 'linkedin'],
        ['label' => 'WhatsApp IFS Cabinet Conseil', 'href' => $cabinet['whatsapp_url'], 'icon' => 'message-square'],
        ['label' => 'Page Facebook IFS Cabinet Conseil', 'href' => $cabinet['facebook_url'], 'icon' => 'facebook'],
        ['label' => 'Instagram IFS Cabinet Conseil', 'href' => $cabinet['instagram_url'], 'icon' => 'instagram'],
    ];
@endphp

<footer class="bg-bg px-2 pb-2 sm:px-3 sm:pb-3">
    <div class="relative isolate overflow-hidden rounded-[var(--radius-panel)] bg-secondary text-white">
        <svg class="pointer-events-none absolute -bottom-48 -right-40 -z-10 h-[36rem] w-[36rem] text-white/[0.06]" viewBox="0 0 400 400" fill="none" aria-hidden="true">
            <circle cx="200" cy="200" r="198" stroke="currentColor" />
            <circle cx="200" cy="200" r="140" stroke="currentColor" />
            <circle cx="200" cy="200" r="82" stroke="currentColor" />
        </svg>

        <x-layout.container class="pb-8 pt-16 md:pt-20">
            <div class="grid grid-cols-2 gap-x-6 gap-y-12 xl:grid-cols-12 xl:gap-8">
                {{-- Identité --}}
                <div class="col-span-2 xl:col-span-4 xl:pr-8">
                    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center" aria-label="International Fisc Solving — Accueil">
                        <img src="{{ asset('images/logo-ifs-white.svg') }}" alt="International Fisc Solving" width="175" height="35" class="h-8 w-auto" />
                    </a>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-line">
                        <span class="font-semibold text-white">IFS Cabinet Conseil</span> — Cabinet IFS SARL. Conseil en stratégie fiscale, comptabilité, analyse financière et droit des affaires au Bénin.
                    </p>
                    <ul class="mt-6 flex items-center gap-2.5">
                        @foreach ($socials as $social)
                            <li>
                                <a
                                    href="{{ $social['href'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }}"
                                    class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 text-white transition-colors duration-200 hover:border-white hover:bg-white hover:text-ink"
                                >
                                    <x-ui.icon :name="$social['icon']" class="w-4 h-4" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Navigation --}}
                <nav aria-label="Navigation du pied de page" class="xl:col-span-2 xl:col-start-6">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.1em] text-line">Navigation</h2>
                    <ul class="mt-5 space-y-1">
                        @foreach ($navigation as $link)
                            <li><a href="{{ $link['href'] }}" class="inline-flex min-h-9 items-center text-sm text-white transition-colors hover:text-line">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                {{-- Accompagnement --}}
                <div class="xl:col-span-2">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.1em] text-line">Accompagnement</h2>
                    <ul class="mt-5 space-y-1">
                        @foreach ($resources as $link)
                            <li>
                                <a
                                    href="{{ $link['href'] }}"
                                    @if (! empty($link['external'])) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex min-h-9 items-center gap-1 text-sm text-white transition-colors hover:text-line"
                                >
                                    {{ $link['label'] }}
                                    @if (! empty($link['external']))
                                        <x-ui.icon name="arrow-up-right" class="w-3 h-3" />
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact & Réseaux --}}
                <div class="col-span-2 xl:col-span-3">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.1em] text-line">Contact & Réseaux</h2>
                    <ul class="mt-5 space-y-3 text-sm">
                        <li>
                            <a href="{{ $cabinet['phone_href'] }}" class="inline-flex items-center gap-3 text-white hover:text-line">
                                <x-ui.icon name="phone" class="w-4 h-4 shrink-0 text-line" />
                                <span class="whitespace-nowrap text-base font-semibold">{{ $cabinetPhone }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:{{ $cabinetEmail }}" class="inline-flex items-center gap-3 break-all text-white hover:text-line">
                                <x-ui.icon name="mail" class="w-4 h-4 shrink-0 text-line" />
                                {{ $cabinetEmail }}
                            </a>
                        </li>
                        <li class="inline-flex items-start gap-3 text-line">
                            <x-ui.icon name="clock" class="mt-0.5 w-4 h-4 shrink-0" />
                            {{ $cabinetHours }}
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-16 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-line sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Cabinet IFS SARL (IFS Cabinet Conseil). Tous droits réservés.</p>
                <p>Optimisation fiscale légale &amp; éthique.</p>
            </div>
        </x-layout.container>
    </div>
</footer>
