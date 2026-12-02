@props(['name' => 'leaf', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
    @switch($name)
        @case('leaf')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19c8.5 0 14-5.5 14-14-8.5 0-14 5.5-14 14Zm0 0c0-3.5 2.5-7.5 7-10" />
            @break
        @case('sprout')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8m0 0c0-3.5-2.5-6-6-6 0 3.5 2.5 6 6 6Zm0-2c0-3.5 2.5-6 6-6 0 3.5-2.5 6-6 6Z" />
            @break
        @case('plant')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-7m0 0c0-4 3-7 7-7 0 4-3 7-7 7Zm0 0C12 10 9 7 5 7c0 4 3 7 7 7Z" />
            @break
        @case('shield')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 4.5 2.9 8.2 7 10 4.1-1.8 7-5.5 7-10V6l-7-3Zm-3 9 2 2 4-4" />
            @break
        @case('heart')
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 22l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z" />
            @break
        @case('sparkles')
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Zm7 11 .8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14ZM5 15l.6 1.4L7 17l-1.4.6L5 19l-.6-1.4L3 17l1.4-.6L5 15Z" />
            @break
        @case('sun')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4V2.5M12 21.5V20m8-8h1.5M2.5 12H4m13.7-5.7 1-1M5.3 18.7l1-1m11.4 0 1 1M5.3 5.3l1 1M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
            @break
        @case('clock')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2.5 1.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            @break
        @case('activity')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2.5-6 5 12L17 12h4" />
            @break
        @case('droplet')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" />
            @break
        @case('wind')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h10a3 3 0 1 0-3-3M3 12h15a3 3 0 1 1-3 3M3 16h7a2 2 0 1 1-2 2" />
            @break
        @case('moon')
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z" />
            @break
        @case('cup')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h12v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Zm12 1h2a3 3 0 0 1 0 6h-2M5 3.5c.5.7.5 1.3 0 2m4-2c.5.7.5 1.3 0 2m4-2c.5.7.5 1.3 0 2" />
            @break
        @case('bowl')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 11h18a9 9 0 0 1-18 0Zm5-4c0-1.7 1.3-3 3-3m5 5c0-1.7 1.3-3 3-3" />
            @break
        @case('grid')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z" />
            @break
        @case('chat')
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8.5 8.5 0 0 1-12.6 7.4L4 21l1.6-4.4A8.5 8.5 0 1 1 21 12Z" />
            @break
        @case('question')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.5-3 4.5M12 18h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            @break
        @case('whatsapp')
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.5L3.5 20.5l1.3-4.3A8.5 8.5 0 1 1 20.5 11.7Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.5c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.6 1.5c.1.2 0 .4-.1.6l-.4.5c-.1.1-.1.3 0 .5.4.7 1 1.3 1.8 1.7.2.1.4.1.5-.1l.5-.5c.1-.2.4-.2.6-.1l1.5.7c.2.1.3.3.3.5 0 .3-.1 1.3-1 1.7-.8.4-2 .4-3.4-.4-1.4-.8-2.6-2-3.2-3.4-.6-1.4-.4-2.3 0-3.1Z" />
            @break
        @case('instagram')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Zm5 5.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7ZM17.5 6.5h.01" />
            @break
        @case('facebook')
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8Z" />
            @break
        @case('bag')
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l1 12H5L6 8Zm3 0V6a3 3 0 1 1 6 0v2" />
            @break
        @case('tiktok')
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v9.5a4.5 4.5 0 1 1-4-4.5V13a1.5 1.5 0 1 0 1 1.4V4h3Zm0 0c.5 2.4 2 4 4.5 4.3V12C16.2 11.7 14.7 10.7 14 9" />
            @break
        @case('menu')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('close')
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            @break
        @case('arrow-right')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5 5 5-5 5" />
            @break
        @case('check')
            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4.5 4.5L19 7" />
            @break
        @case('star')
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" />
            @break
        @case('phone')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l1.5 5-2 1.5a13 13 0 0 0 5 5l1.5-2 5 1.5v4a2 2 0 0 1-2 2A17 17 0 0 1 3 6a2 2 0 0 1 2-2Z" />
            @break
        @case('mail')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4V6Zm0 0 8 7 8-7" />
            @break
        @case('map-pin')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
            @break
        @case('search')
            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4.5-4.5m2.5-5.5a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />
            @break
        @case('chevron-down')
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
            @break
        @case('plus')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            @break
        @case('minus')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
            @break
        @case('trash')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" />
            @break
        @case('edit')
            <path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4.5-1L20 7.5a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z" />
            @break
        @case('settings')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3.5c0-.5 0-1-.1-1.5l2-1.6-2-3.4-2.4 1a8 8 0 0 0-2.6-1.5L14.5 2h-5l-.4 2.5A8 8 0 0 0 6.5 6L4 5 2 8.4l2 1.6a8.5 8.5 0 0 0 0 3L2 14.6 4 18l2.5-1a8 8 0 0 0 2.6 1.5L9.5 21h5l.4-2.5a8 8 0 0 0 2.6-1.5l2.5 1 2-3.4-2-1.6c0-.5.1-1 .1-1.5Z" />
            @break
        @case('list')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
            @break
        @case('dashboard')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 13h7V4H4v9Zm0 7h7v-4H4v4Zm9 0h7v-9h-7v9Zm0-16v5h7V4h-7Z" />
            @break
        @case('logout')
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h10" />
            @break
        @case('user')
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
            @break
        @case('upload')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" />
            @break
        @case('image')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4V5Zm0 10 4-4 4 4 3-3 5 5M15.5 8.5h.01" />
            @break
        @case('external')
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6m0-6-9 9M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5" />
            @break
        @case('award')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-3-.8L8 22l4-2 4 2-1-7.8" />
            @break
        @case('eye')
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Zm9.5 2.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
            @break
        @case('lock')
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10h12v10H6V10Zm3 0V7a3 3 0 1 1 6 0v3" />
            @break
        @case('box')
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 0v9m8-4.5-8 4.5-8-4.5" />
            @break
        @default
            <circle cx="12" cy="12" r="8" />
    @endswitch
</svg>
