@props([
    'name',
    'class' => 'w-4 h-4 shrink-0',
])

@php
    $paths = [
        'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>',
        'arrow-left' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/>',
        'arrow-up-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/>',
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4.5 4.5L19 7"/>',
        'shield-check' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 6.5v5.5c0 4.6 3.4 8.7 8 9.9 4.6-1.2 8-5.3 8-9.9V6.5L12 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>',
        'alert-triangle' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.3 3.9 2.5 17.5A1.7 1.7 0 0 0 4 20h16a1.7 1.7 0 0 0 1.5-2.5L13.7 3.9a1.9 1.9 0 0 0-3.4 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 3.5h.01"/>',
        'alert-circle' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="17" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18"/>',
        'phone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>',
        'map-pin' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.7-6-11a6 6 0 1 1 12 0c0 5.3-6 11-6 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'menu' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>',
        'x' => '<path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>',
        'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>',
        'chevron-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/>',
        'file-text' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4"/>',
        'scale' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-7-4h14M6 7h12M6 7l-3 6h6l-3-6Zm12 0-3 6h6l-3-6Z"/>',
        'calculator' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 12h2m4 0h2M8 16h2m4 0h2"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18"/>',
        'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v16M9 8h2m2 0h2M9 12h2m2 0h2m-5 9v-4h4v4"/>',
        'lock' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'message-square' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z"/>',
        'download' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
        'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 11v5m0-8v.01M12 16v-5m0 2a2.5 2.5 0 0 1 5 0v3"/>',
        'facebook' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 3h-3a4 4 0 0 0-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2V3Z"/>',
        'store' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 9.5 5.5 4h13L20 9.5M4 9.5h16M4 9.5a2.5 2.5 0 0 0 5 0m0 0a2.5 2.5 0 0 0 5 0m0 0a2.5 2.5 0 0 0 5 0M5 11.5V20h14v-8.5M10 20v-5h4v5"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/>',
        'refresh' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 11a8 8 0 0 0-14.9-3M4 4v4h4M4 13a8 8 0 0 0 14.9 3M20 20v-4h-4"/>',
        'plus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>',
        'minus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>',
        'quote' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.5 7H6a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1.5A2.5 2.5 0 0 1 6.5 17M19 7h-3.5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1.5A2.5 2.5 0 0 1 16 17"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.5 6.5h.01"/>',
    ];
    $svgContent = $paths[$name] ?? $paths['info'];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
    {!! $svgContent !!}
</svg>
