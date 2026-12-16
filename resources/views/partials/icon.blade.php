@php
    // Простые stroke-иконки в стиле heroicons (24x24, viewBox)
    $icons = [
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'arrow-left' => '<path d="M19 12H5m0 0 6-6m-6 6 6 6"/>',
        'moon' => '<path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5 5l1.4 1.4M17.6 17.6 19 19M19 5l-1.4 1.4M6.4 17.6 5 19"/>',
        'inbox' => '<path d="M5.5 4h13L21 13v5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18v-5L5.5 4Z"/><path d="M3 13h5l1.5 2.5h5L16 13h5"/>',
        'today' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/><circle cx="12" cy="14.5" r="1.4" fill="currentColor" stroke="none"/>',
        'upcoming' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/><path d="M9.5 14.5h5.5m0 0-2-2m2 2-2 2"/>',
        'someday' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l2.8 1.8"/>',
        'chart' => '<path d="M4 20h16"/><path d="M7.5 20v-5.5M12 20V7M16.5 20v-9"/>',
        'tag' => '<path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l9 9-7 7-9-9V5.5Z"/><circle cx="8.5" cy="8.5" r="1.2" fill="currentColor" stroke="none"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        'flag' => '<path d="M5.5 21V4.5"/><path d="M5.5 5h11l-2.3 3.5 2.3 3.5h-11"/>',
        'repeat' => '<path d="m17 3 3.5 3.5L17 10"/><path d="M20.5 6.5H8A3.5 3.5 0 0 0 4.5 10v1.5"/><path d="m7 21-3.5-3.5L7 14"/><path d="M3.5 17.5H16a3.5 3.5 0 0 0 3.5-3.5v-1.5"/>',
        'trash' => '<path d="M4.5 6.5h15"/><path d="M9.5 6.5V5A1.5 1.5 0 0 1 11 3.5h2A1.5 1.5 0 0 1 14.5 5v1.5"/><path d="m6.5 6.5.9 13.2a1.5 1.5 0 0 0 1.5 1.3h6.2a1.5 1.5 0 0 0 1.5-1.3l.9-13.2"/><path d="M10 10.5v6M14 10.5v6"/>',
        'edit' => '<path d="m14.5 6.5 3 3"/><path d="m4.5 20 1.2-4.2L16.2 5.3a2 2 0 0 1 2.8 0l.7.7a2 2 0 0 1 0 2.8L9.2 19.3 4.5 20Z"/>',
        'dots' => '<circle cx="5.5" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="12" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="18.5" cy="12" r="1.3" fill="currentColor" stroke="none"/>',
        'kanban' => '<rect x="3.5" y="4" width="4.8" height="16" rx="1.2"/><rect x="9.6" y="4" width="4.8" height="11" rx="1.2"/><rect x="15.7" y="4" width="4.8" height="7.5" rx="1.2"/>',
        'folder' => '<path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h3.9l2.1 2.5h5A2.5 2.5 0 0 1 20 10v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17Z"/>',
        'list' => '<path d="M8.5 6h12M8.5 12h12M8.5 18h12"/><circle cx="4.2" cy="6" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.2" cy="12" r="1.2" fill="currentColor" stroke="none"/><circle cx="4.2" cy="18" r="1.2" fill="currentColor" stroke="none"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'logout' => '<path d="M14 4H7.5A1.5 1.5 0 0 0 6 5.5v13A1.5 1.5 0 0 0 7.5 20H14"/><path d="M10.5 12H21m0 0-3.5-3.5M21 12l-3.5 3.5"/>',
        'download' => '<path d="M12 3.5v11m0 0-4-4m4 4 4-4"/><path d="M4.5 16.5v2A1.5 1.5 0 0 0 6 20h12a1.5 1.5 0 0 0 1.5-1.5v-2"/>',
        'upload' => '<path d="M12 14.5v-11m0 0-4 4m4-4 4 4"/><path d="M4.5 16.5v2A1.5 1.5 0 0 0 6 20h12a1.5 1.5 0 0 0 1.5-1.5v-2"/>',
        'settings' => '<path d="M4 7h10M18 7h2M4 12h2M10 12h10M4 17h7M15 17h5"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="12" r="2"/><circle cx="13" cy="17" r="2"/>',
        'user' => '<circle cx="12" cy="8" r="3.8"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>',
    ];
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true"
     class="{{ $class ?? 'w-[18px] h-[18px]' }}">{!! $icons[$name] ?? '' !!}</svg>
