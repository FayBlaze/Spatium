@props(['name'])
@php
    $path = match ($name) {
        'home' => 'M3 10 12 3l9 7v11h-6v-7H9v7H3Z',
        'room' => 'M3 21h18M5 21V3h14v18M14 12h1',
        'people' => 'M15 21v-2a5 5 0 0 0-5-5H8a5 5 0 0 0-5 5v2M13 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M17 4a4 4 0 0 1 0 7m0 4q5 0 5 6',
        'calendar' => 'M3 5h18v16H3ZM7 3v4m10-4v4M3 10h18M8 15l3 3 5-5',
        'building' => 'M3 21h18M5 21V3h14v18M9 7h1m4 0h1m-6 4h1m4 0h1m-5 10v-6h4v6',
        'shield' => 'M12 2 3 6v5q0 7 9 11 9-4 9-11V6ZM8 12l3 3 5-6',
        'logout' => 'M10 3H3v18h7m-1-9h12m-5-5 5 5-5 5',
        'plus' => 'M12 4v16M4 12h16',
        'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'edit' => 'M4 16 17 3l4 4L8 20l-5 1ZM14 6l4 4',
        'delete' => 'M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7',
        'check' => 'M4 12l5 5 11-11',
        'external' => 'M14 3h7v7M21 3 10 14M10 5H4v15h15v-6',
        'menu' => 'M3 6h18M3 12h18M3 18h18',
    };
@endphp
<svg aria-hidden="true" class="sp-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
