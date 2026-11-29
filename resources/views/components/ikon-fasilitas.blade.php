@props(['ikon' => 'umum'])
{{-- Ikon fasilitas yang dipilih admin; nilai yang tidak dikenal memakai ikon umum --}}
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => 'w-5 h-5']) }}>
    @switch($ikon)
        @case('toilet')
            <path d="M4 12V4a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v8"/><path d="M9 8h10a2 2 0 0 1 0 4H3.5"/><path d="M4.5 12c0 3 3 3.5 3 6.5L7 21h9.5l-.5-2.5c0-3 3.5-3.5 4-6.5"/>
            @break
        @case('mushola')
            <path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/>
            @break
        @case('parkir')
            <rect x="3" y="3" width="18" height="18" rx="4"/><path d="M9 16V8h3.5a2.5 2.5 0 0 1 0 5H9"/>
            @break
        @case('warung')
            <path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Z"/><path d="M17 9h2a2 2 0 0 1 0 4h-2"/><path d="M8 2v2M12 2v2"/>
            @break
        @case('restoran')
            <path d="M7 3v8a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3"/><path d="M9 3v18"/><path d="M17 21V3c-2 0-3 2-3 5v5h3"/>
            @break
        @case('foto')
            <path d="M4 8h3l2-2h6l2 2h3v11H4V8Z"/><circle cx="12" cy="13" r="3.5"/>
            @break
        @case('wifi')
            <path d="M2 8.5a16 16 0 0 1 20 0"/><path d="M5.5 12.5a11 11 0 0 1 13 0"/><path d="M9 16.5a6 6 0 0 1 6 0"/><circle cx="12" cy="20" r="1"/>
            @break
        @case('toko')
            <path d="M5 8h14l-1 13H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>
            @break
        @case('p3k')
            <rect x="3" y="6" width="18" height="14" rx="2"/><path d="M9 6V4h6v2"/><path d="M12 10v6M9 13h6"/>
            @break
        @case('aksesibilitas')
            <circle cx="12" cy="4.5" r="1.5"/><path d="M12 7v6h5l2 6"/><path d="M8.5 10.5a5 5 0 1 0 6.5 6.5"/>
            @break
        @case('loker')
            <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
            @break
        @default
            <circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/>
    @endswitch
</svg>
