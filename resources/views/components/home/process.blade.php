{{--
    Accueil · Comment se déroule votre accompagnement
    Aplat bleu pleine largeur (rythme blanc / bleu / noir), 4 étapes reliées par un filet.
    Contenu : config/home.php → process.
--}}
@php
    $process = \App\Support\HomeContent::get('process');
@endphp

<section class="bg-primary py-20 text-white md:py-28">
    <div class="mx-auto w-full max-w-[68rem] px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl">
            <span class="inline-flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.06em] text-white"><span class="h-1.5 w-1.5 rounded-full bg-white" aria-hidden="true"></span>{{ $process['eyebrow'] }}</span>
            <h2 class="mt-4 text-[clamp(1.75rem,3vw,2.4rem)] font-medium leading-[1.15] tracking-[-0.025em] text-white">{{ $process['title'] }}</h2>
        </div>

        <ol class="relative mt-14 grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
            <span class="absolute left-0 right-0 top-5 hidden h-px bg-white/30 lg:block" aria-hidden="true"></span>
            @foreach ($process['steps'] as $index => $step)
                <li
                    class="reveal relative"
                    style="--i: {{ $index }}"
                    x-data
                    x-intersect.once="$el.classList.add('is-visible')"
                >
                    <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-bg text-sm font-semibold text-primary-hover">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-5 text-base font-medium text-white">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
