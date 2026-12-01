@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'placeholder' => '',
    'hint' => null,
    'error' => null,
    'required' => false,
    'rows' => 4,
    'options' => [],
    'tone' => 'light',
])

@php
    $fieldId = $id ?? 'field-' . str_replace(['[', ']', '.'], '-', $name);
    $resolvedError = $error ?? ($errors->has($name) ? $errors->first($name) : null);
    $hintId = $hint ? $fieldId . '-hint' : null;
    $errorId = $resolvedError ? $fieldId . '-error' : null;
    $describedBy = collect([$hintId, $errorId])->filter()->implode(' ');

    $labelClass = $tone === 'dark' ? 'text-white' : 'text-ink';
    $hintClass = $tone === 'dark' ? 'text-line' : 'text-muted';
    $inputBase = 'block w-full rounded-[var(--radius-control)] border bg-bg px-3.5 py-2.5 text-base text-ink placeholder:text-muted transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary';
    $borderClass = $resolvedError ? 'border-danger ring-1 ring-danger' : 'border-line hover:border-ink/40';
    $minHeightClass = $type === 'textarea' ? 'min-h-28' : 'min-h-11';
@endphp

<div class="space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-sm font-medium {{ $labelClass }}">
        {{ $label }}
        @if ($required)
            <span class="text-accent font-sans" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => "{$inputBase} {$borderClass} {$minHeightClass}"]) }}
        >{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => "{$inputBase} {$borderClass} {$minHeightClass}"]) }}
        >
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optValue => $optLabel)
                @if (is_array($optLabel))
                    <optgroup label="{{ $optValue }}">
                        @foreach ($optLabel as $subValue => $subLabel)
                            <option value="{{ $subValue }}" @selected((string) old($name, $value) === (string) $subValue)>{{ $subLabel }}</option>
                        @endforeach
                    </optgroup>
                    @continue
                @endif
                <option value="{{ $optValue }}" @selected((string) old($name, $value) === (string) $optValue)>
                    {{ $optLabel }}
                </option>
            @endforeach
            {{ $slot }}
        </select>
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($resolvedError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => "{$inputBase} {$borderClass} {$minHeightClass}"]) }}
        />
    @endif

    @if ($hint && ! $resolvedError)
        <p id="{{ $hintId }}" class="text-xs {{ $hintClass }}">
            {{ $hint }}
        </p>
    @endif

    @if ($resolvedError)
        <p id="{{ $errorId }}" class="flex items-start gap-1.5 text-sm font-medium text-danger" role="alert">
            <x-ui.icon name="alert-circle" class="w-4 h-4 mt-0.5 shrink-0" />
            <span>{{ $resolvedError }}</span>
        </p>
    @endif
</div>
