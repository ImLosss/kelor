@php
    $brand = $settings?->brand_name ?: 'Kelor Tabur Madina';
    $pageTitle = trim($__env->yieldContent('title')) ?: ($settings?->meta_title ?: $brand.' — Nutrisi Super dalam Kemasan Praktis');
    $pageDescription = trim($__env->yieldContent('description')) ?: ($settings?->meta_description ?: 'Bubuk daun kelor alami yang praktis ditaburkan pada makanan dan minuman sehari-hari.');
    $shareImage = trim($__env->yieldContent('og_image')) ?: media_url($settings?->og_image_path, 'assets/legacy/real-logo.webp');
    $accent = $settings?->accent_color ?: '#059669';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $accent }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ Str::limit($pageDescription, 300) }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ site_favicon() }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ site_favicon() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ Str::limit($pageDescription, 300) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ Str::limit($pageDescription, 300) }}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $brand,
            'url' => url('/'),
            'logo' => site_logo(),
            'description' => $settings?->short_description,
            'telephone' => $settings?->phone,
            'email' => $settings?->email,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
</head>
<body class="min-h-screen bg-ivory" style="--accent: {{ $accent }}">
    @include('partials.navbar')

    <main id="beranda">
        @yield('content')
    </main>

    @include('partials.footer')

    <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-5 right-5 z-50 inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl shadow-emerald-900/25 transition hover:-translate-y-1 hover:bg-[#1ebe5b] focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-500/30 sm:bottom-7 sm:right-7"
       aria-label="Hubungi kami via WhatsApp">
        @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-7 w-7'])
    </a>
</body>
</html>
