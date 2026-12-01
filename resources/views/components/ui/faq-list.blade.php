{{--
    Liste FAQ (style de l'accueil) : lignes claires, icône + / −, une réponse ouverte à la fois.
    Usage : <x-ui.faq-list :items="[['q' => '…', 'a' => '…'], …]" />
--}}
@props([
    'items' => [],
    'open' => 0,
])

@php
    $uid = 'faq-' . substr(md5(json_encode($items)), 0, 6);
@endphp

<div x-data="{ open: @js($open) }" {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @foreach ($items as $index => $item)
        <div class="rounded-[var(--radius-control)] bg-surface transition-colors duration-200" :class="open === {{ $index }} && 'bg-tint-blue'">
            <h3>
                <button
                    type="button"
                    id="{{ $uid }}-q-{{ $index }}"
                    aria-controls="{{ $uid }}-a-{{ $index }}"
                    :aria-expanded="(open === {{ $index }}).toString()"
                    @click="open = open === {{ $index }} ? null : {{ $index }}"
                    class="flex min-h-14 w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left text-sm font-medium text-ink sm:text-[15px]"
                >
                    <span>{{ $item['q'] }}</span>
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full transition-colors duration-200" :class="open === {{ $index }} ? 'bg-primary text-white' : 'bg-bg text-ink'">
                        <x-ui.icon name="plus" class="w-3.5 h-3.5" x-show="open !== {{ $index }}" />
                        <x-ui.icon name="minus" class="w-3.5 h-3.5" x-show="open === {{ $index }}" x-cloak />
                    </span>
                </button>
            </h3>
            <div
                id="{{ $uid }}-a-{{ $index }}"
                role="region"
                aria-labelledby="{{ $uid }}-q-{{ $index }}"
                x-show="open === {{ $index }}"
                x-collapse
                @if ($index !== $open) x-cloak @endif
            >
                <p class="px-5 pb-5 pr-14 text-sm leading-relaxed text-ink-soft">{{ $item['a'] }}</p>
            </div>
        </div>
    @endforeach
</div>
