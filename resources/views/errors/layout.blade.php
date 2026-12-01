@props([
    'code',
    'title',
    'message',
])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · {{ $title }} — IFS Cabinet Conseil</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-bg p-2 text-ink antialiased sm:p-3">
    <main class="relative isolate flex flex-1 flex-col overflow-hidden rounded-[var(--radius-panel)] bg-primary text-white">
        <svg class="pointer-events-none absolute -right-40 -top-24 -z-10 h-[36rem] w-[36rem] text-white/15" viewBox="0 0 400 400" fill="none" aria-hidden="true">
            <circle cx="200" cy="200" r="198" stroke="currentColor" />
            <circle cx="200" cy="200" r="150" stroke="currentColor" />
            <circle cx="200" cy="200" r="102" stroke="currentColor" />
            <circle cx="200" cy="200" r="54" stroke="currentColor" />
        </svg>

        <header class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 pt-5 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center" aria-label="International Fisc Solving — Accueil">
                <img src="{{ asset('images/logo-ifs-white.svg') }}" alt="International Fisc Solving" width="180" height="36" class="h-8 w-auto">
            </a>
        </header>

        <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col justify-center px-4 py-16 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-2 self-start rounded-[var(--radius-pill)] border border-white/25 bg-secondary/25 px-3.5 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                <span class="h-1.5 w-1.5 rounded-full bg-white" aria-hidden="true"></span>
                Erreur {{ $code }}
            </p>

            <h1 class="mt-6 max-w-[18ch] text-[clamp(2.4rem,5vw,4.25rem)] font-bold leading-[1.04] tracking-[-0.04em] text-white">
                {{ $title }}
            </h1>

            <p class="mt-6 max-w-xl text-base leading-relaxed text-white sm:text-lg">
                {{ $message }}
            </p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <a href="{{ url('/') }}" class="group/cta inline-flex min-h-12 items-center justify-between gap-4 rounded-[var(--radius-pill)] bg-accent py-1.5 pl-6 pr-1.5 text-sm font-semibold text-on-accent transition-colors duration-200 hover:bg-accent-hover sm:justify-start">
                    <span>Retour à l'accueil</span>
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-white">
                        <x-ui.icon name="arrow-left" class="w-4 h-4" />
                    </span>
                </a>
                <a href="{{ url('/diagnostic') }}" class="inline-flex min-h-12 items-center justify-center rounded-[var(--radius-pill)] border border-white/30 bg-secondary/20 px-6 text-sm font-medium text-white backdrop-blur-md transition-colors duration-200 hover:bg-secondary/35">
                    Diagnostic fiscal
                </a>
            </div>
        </div>

        <p class="pointer-events-none -mb-[0.12em] select-none whitespace-nowrap px-4 text-[28vw] font-bold leading-[0.8] tracking-[-0.06em] text-white/15 sm:px-6 lg:px-8 lg:text-[20vw]" aria-hidden="true">{{ $code }}</p>
    </main>
</body>
</html>
