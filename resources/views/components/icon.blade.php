{{--
    Line icon that takes the size of the text (1em) and its colour (currentColor).
    Used in place of emoji so every page has the same icon style.

    Usage: <x-icon name="clock" /> or <x-icon name="building" stroke-width="1.5" />
--}}
@props(['name'])

@php
    $iconPaths = [
        'pin' => 'M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11zM12 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
        'clock' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3 2',
        'calendar' => 'M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM8 2v4M16 2v4M4 10h16',
        'calendar-check' => 'M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zM8 2v4M16 2v4M4 10h16M9 15.5l2 2 4-4',
        'users' => 'M16 20v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 20v-1a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8',
        'user' => 'M20 21v-1a5 5 0 0 0-5-5H9a5 5 0 0 0-5 5v1M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
        'note' => 'M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zM14 3v6h6M8 13h8M8 17h5',
        'alert' => 'M10.3 4.3 2.6 18a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01',
        'check' => 'M5 12.5l4.5 4.5L19 7.5',
        'check-circle' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM8 12.5l2.8 2.8L16.5 9.5',
        'mail' => 'M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM3.5 6.5 12 13l8.5-6.5',
        'key' => 'M15.5 13a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zM12.3 11.7 4 20M6.5 17.5l2.5 2.5M9 15l2.5 2.5',
        'lock' => 'M6 11h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8a1 1 0 0 1 1-1zM8 11V8a4 4 0 0 1 8 0v3M12 15v2',
        'cap' => 'M2 9l10-5 10 5-10 5zM6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5M22 9v6',
        'university' => 'M2 10l10-6 10 6M4 10v10M20 10v10M8 13v7M12 13v7M16 13v7M2 21h20',
        'building' => 'M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M16 9h3a2 2 0 0 1 2 2v10M2 21h20M8 7h4M8 11h4M8 15h4',
        'home' => 'M3 11l9-7 9 7M5 9.5V20h14V9.5M10 20v-5h4v5',
        'tree' => 'M12 21v-6M12 15c-4 0-7-2.6-7-6a7 7 0 0 1 14 0c0 3.4-3 6-7 6zM9.5 12.5 12 15l2.5-2.5',
        'printer' => 'M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1h-2M7 14h10v7H7z',
        'shuttlecock' => 'M9.5 17.5h5l-1 3.5h-3zM9.5 17.5 5 4M14.5 17.5 19 4M5 4c3-1.3 11-1.3 14 0M11 17.5 9.5 3.5M13 17.5l1.5-14M6.5 9.5h11',
        'racket' => 'M14.5 2.5a6 6 0 1 1 0 12 6 6 0 0 1 0-12zM10.2 12.8 3 20l1 1 7.2-7.2M11 6.5l7 7M14 4l5.5 5.5M10.5 10l3.5 3.5',
        'ball' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7.5l4.3 3.1-1.6 5h-5.4l-1.6-5zM12 3v4.5M16.3 10.6l4.4-1.4M14.7 15.6l2.7 3.6M9.3 15.6l-2.7 3.6M7.7 10.6 3.3 9.2',
        'basketball' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 3v18M3 12h18M5.6 5.6c3 3.2 3 9.6 0 12.8M18.4 5.6c-3 3.2-3 9.6 0 12.8',
        'volleyball' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 12c0-4 2-7 5-8.2M12 12c-3.5 2-7 2.2-9 1M12 12c3.5 2 5.5 5 5.8 7.6',
        'goal' => 'M3 19V6h18v13M3 6l3 4h12l3-4M6 10v9M18 10v9M10 10v9M14 10v9M6 14.5h12',
        'chat' => 'M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-5.1A8 8 0 1 1 21 12zM8.5 12h.01M12 12h.01M15.5 12h.01',
        'flask' => 'M9 3h6M10 3v6l-5.5 9.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3M7.5 15h9',
        'book' => 'M4 5a2 2 0 0 1 2-2h13v15H6a2 2 0 0 0-2 2zM4 19a2 2 0 0 0 2 2h13v-3M8 7h7M8 11h5',
        'sofa' => 'M5 11V8a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v3M3 13a2 2 0 0 1 4 0v2h10v-2a2 2 0 0 1 4 0v4a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1zM6 18v2M18 18v2',
    ];
@endphp

<svg {{ $attributes->merge([
    'class' => 'ico',
    'width' => '1em',
    'height' => '1em',
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '2',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
    'focusable' => 'false',
    'style' => 'vertical-align: -.14em; flex: none',
]) }}><path d="{{ $iconPaths[$name] ?? $iconPaths['building'] }}"/></svg>
