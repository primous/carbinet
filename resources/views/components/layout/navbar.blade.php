@props([
    // true sur l'accueil : barre transparente « en verre » posée sur le hero, qui redevient opaque au défilement.
    'overlay' => false,
])

@php
    $navLinks = [
        ['label' => 'Accueil', 'href' => url('/'), 'active' => request()->is('/')],
        ['label' => 'Services', 'href' => url('/services'), 'active' => request()->is('services*')],
        ['label' => 'Diagnostic', 'href' => url('/diagnostic'), 'active' => request()->is('diagnostic*')],
        ['label' => 'Le Cabinet', 'href' => url('/a-propos'), 'active' => request()->is('a-propos*')],
        ['label' => 'Ressources', 'href' => url('/blog'), 'active' => request()->is('blog*')],
        ['label' => 'Contact', 'href' => url('/contact'), 'active' => request()->is('contact*')],
    ];
@endphp

{{--
    État visuel piloté par data-solid :
    - "true"  → barre blanche opaque (toutes les pages, ou accueil après défilement / menu mobile ouvert)
    - "false" → barre transparente sur le hero de l'accueil (textes blancs, pilule en verre)
--}}
<header
    x-data="{ open: false, scrolled: false, overlay: @js((bool) $overlay), get solid() { return ! this.overlay || this.scrolled || this.open } }"
    x-init="scrolled = window.scrollY > 24"
    @scroll.window.passive="scrolled = window.scrollY > 24"
    @keydown.escape.window="open = false"
    data-solid="{{ $overlay ? 'false' : 'true' }}"
    :data-solid="solid.toString()"
    class="group {{ $overlay ? 'fixed inset-x-0 top-0' : 'sticky top-0' }} z-40 border-b border-transparent transition-[background-color,border-color,padding] duration-300 ease-[var(--ease-out)] data-[solid=true]:border-line data-[solid=true]:bg-bg/95 data-[solid=true]:backdrop-blur-sm"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-[var(--radius-control)] focus:bg-secondary focus:px-4 focus:py-2.5 focus:text-sm focus:font-medium focus:text-white"
    >
        Aller au contenu principal
    </a>

    <div class="transition-[padding] duration-300 group-data-[solid=false]:px-2 group-data-[solid=false]:pt-3 sm:group-data-[solid=false]:px-3 sm:group-data-[solid=false]:pt-5">
        <x-layout.container>
            <div class="flex h-16 items-center justify-between gap-4 sm:h-18">
                <a href="{{ url('/') }}" class="inline-flex min-h-11 shrink-0 items-center focus-visible:outline-primary" aria-label="International Fisc Solving — Accueil">
                    <img
                        src="{{ asset('images/logo-ifs.svg') }}"
                        alt="International Fisc Solving"
                        width="175"
                        height="35"
                        class="h-8 w-auto group-data-[solid=false]:hidden"
                    />
                    @if ($overlay)
                        <img
                            src="{{ asset('images/logo-ifs-white.svg') }}"
                            alt=""
                            width="175"
                            height="35"
                            class="hidden h-8 w-auto group-data-[solid=false]:block"
                        />
                    @endif
                </a>

                <nav aria-label="Navigation principale" class="hidden items-center gap-1 rounded-[var(--radius-pill)] border border-line bg-surface px-1.5 py-1 transition-colors duration-300 lg:flex group-data-[solid=false]:border-white/25 group-data-[solid=false]:bg-secondary/25 group-data-[solid=false]:backdrop-blur-md">
                    @foreach ($navLinks as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="inline-flex min-h-9 items-center whitespace-nowrap rounded-[var(--radius-pill)] px-3 py-1.5 text-sm transition-colors duration-150 xl:px-3.5 {{ $item['active'] ? 'bg-bg font-medium text-ink shadow-[var(--shadow-card)]' : 'text-ink-soft hover:text-ink group-data-[solid=false]:text-white group-data-[solid=false]:hover:bg-white/10 group-data-[solid=false]:hover:text-white' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ url('/contact') }}"
                        class="hidden min-h-11 items-center px-2 text-sm font-medium text-ink-soft hover:text-ink sm:inline-flex lg:hidden xl:inline-flex group-data-[solid=false]:text-white group-data-[solid=false]:hover:text-white"
                    >
                        Contact
                    </a>

                    <a
                        href="{{ url('/rendez-vous') }}"
                        class="hidden min-h-11 items-center gap-2.5 rounded-[var(--radius-pill)] bg-secondary py-1 pl-4 pr-1 text-sm font-medium text-white transition-colors duration-200 hover:bg-secondary-hover sm:inline-flex group-data-[solid=false]:bg-bg group-data-[solid=false]:text-ink group-data-[solid=false]:hover:bg-tint-blue"
                    >
                        <span>Rendez-vous</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-bg text-ink group-data-[solid=false]:bg-secondary group-data-[solid=false]:text-white">
                            <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </span>
                    </a>

                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav-drawer"
                        aria-label="Ouvrir le menu de navigation"
                        class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-line bg-bg text-ink transition-colors duration-150 hover:bg-surface lg:hidden group-data-[solid=false]:border-white/25 group-data-[solid=false]:bg-secondary/25 group-data-[solid=false]:text-white group-data-[solid=false]:backdrop-blur-md"
                    >
                        <x-ui.icon name="menu" class="w-5 h-5" x-show="!open" />
                        <x-ui.icon name="x" class="w-5 h-5" x-show="open" x-cloak />
                    </button>
                </div>
            </div>
        </x-layout.container>
    </div>

    <div
        id="mobile-nav-drawer"
        x-show="open"
        x-trap.inert.noscroll="open"
        x-transition:enter="transition ease-[var(--ease-out)] duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-cloak
        class="border-t border-line bg-bg lg:hidden"
    >
        <x-layout.container class="py-4">
            <nav aria-label="Navigation mobile" class="flex flex-col gap-1">
                @foreach ($navLinks as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @click="open = false"
                        @if ($item['active']) aria-current="page" @endif
                        class="flex min-h-11 items-center justify-between rounded-[var(--radius-control)] px-3 py-2.5 text-base font-medium {{ $item['active'] ? 'bg-tint-blue text-primary-hover font-semibold' : 'text-ink hover:bg-surface' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        <x-ui.icon name="chevron-right" class="w-4 h-4 text-muted" />
                    </a>
                @endforeach
            </nav>

            <div class="mt-4 flex flex-col gap-2.5 border-t border-line pt-4">
                <x-ui.button href="{{ url('/diagnostic') }}" variant="accent" size="md" icon="arrow-right" class="w-full">
                    Faire mon diagnostic fiscal (2 min)
                </x-ui.button>
                <x-ui.button href="{{ url('/rendez-vous') }}" variant="outline" size="md" icon="calendar" class="w-full">
                    Réserver une consultation
                </x-ui.button>
            </div>
        </x-layout.container>
    </div>
</header>
