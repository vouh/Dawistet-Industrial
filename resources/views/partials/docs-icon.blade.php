@php($icon = $icon ?? 'file')
<svg class="{{ $class ?? 'w-5 h-5' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
@switch($icon)
    @case('key')
        <path d="M21 12a5 5 0 01-5 5H8l-4 4v-4H6a5 5 0 115-9"/><circle cx="16.5" cy="10.5" r="1"/>
        @break
    @case('login')
        <path d="M10 17l5-5-5-5M15 12H3"/><path d="M21 3v18"/>
        @break
    @case('box')
        <path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>
        @break
    @case('inbox')
        <path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/>
        @break
    @case('wrench')
        <path d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>
        @break
    @case('gear')
        <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>
        @break
    @case('layers')
        <path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 12l9 5 9-5M3 16l9 5 9-5"/>
        @break
    @case('palette')
        <path d="M12 3a9 9 0 100 18h.5a2.5 2.5 0 002.5-2.5 2 2 0 012-2h1A5 5 0 0012 3z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7.5" r="1"/><circle cx="14" cy="7.5" r="1"/><circle cx="16.5" cy="11" r="1"/>
        @break
    @case('rocket')
        <path d="M5 15l-2 5 5-2 9-9a3 3 0 10-4.2-4.2L5 15z"/><path d="M13 7l4 4"/>
        @break
    @case('db')
        <ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>
        @break
    @case('book')
        <path d="M4 5a2 2 0 012-2h12v16H6a2 2 0 00-2 2V5z"/><path d="M6 3v16"/>
        @break
    @default
        <path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/>
@endswitch
</svg>
