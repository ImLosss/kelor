@php
    $settings = $settings ?? \App\Models\SiteSetting::current();
    $brand = $settings?->brand_name ?: 'Kelor Tabur Madina';
    $navItems = [
        ['label' => 'Beranda', 'href' => '#beranda'],
        ['label' => 'Tentang', 'href' => '#tentang'],
        ['label' => 'Keunggulan', 'href' => '#keunggulan'],
        ['label' => 'Katalog', 'href' => '#katalog'],
        ['label' => 'Cara Saji', 'href' => '#cara-saji'],
        ['label' => 'FAQ', 'href' => '#faq'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-emerald-900/10 bg-ivory/85 backdrop-blur-xl">
    <div class="container-page flex h-20 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="{{ $brand }}">
            <img src="{{ site_logo() }}" alt="Logo {{ $brand }}" width="160" height="113"
                 class="h-11 w-auto max-w-[150px] object-contain sm:h-12 sm:max-w-[180px]" fetchpriority="high">
            <span class="hidden min-w-0 sm:block">
                <span class="block truncate font-display text-lg leading-tight text-emerald-950">{{ $brand }}</span>
                <span class="block truncate text-[11px] font-medium tracking-wide text-emerald-700/70">KeTaMa · Kelor Tabur Madina</span>
            </span>
        </a>

        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="nav-link">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold hidden sm:inline-flex">
                @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-4 w-4'])
                Pesan Sekarang
            </a>
            <button type="button" @click="open = !open" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-emerald-900/10 bg-white/70 text-emerald-900 lg:hidden" :aria-expanded="open" aria-label="Buka menu">
                <span x-show="!open">@include('components.icon', ['name' => 'menu', 'class' => 'h-5 w-5'])</span>
                <span x-show="open" x-cloak>@include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])</span>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.origin.top class="border-t border-emerald-900/10 bg-ivory px-4 pb-5 pt-2 lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1" aria-label="Navigasi mobile">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" @click="open = false" class="rounded-2xl px-4 py-3 text-sm font-medium text-emerald-900/80 hover:bg-white">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold mt-2 w-full">
                @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-4 w-4'])
                Pesan via WhatsApp
            </a>
        </nav>
    </div>
</header>
