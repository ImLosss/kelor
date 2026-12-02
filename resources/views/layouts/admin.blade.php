@php
    $site = \App\Models\SiteSetting::current();
    $brand = $site?->brand_name ?: 'Kelor Tabur Madina';
    $admin = auth()->user();
    $navGroups = [
        'Utama' => [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ],
        'Konten Beranda' => [
            ['label' => 'Section Landing', 'icon' => 'list', 'route' => 'admin.sections.index', 'active' => 'admin.sections.*'],
            ['label' => 'Keunggulan', 'icon' => 'sparkles', 'route' => ['admin.content.index', 'advantages'], 'active' => 'admin.content.*', 'match' => 'advantages'],
            ['label' => 'Fakta Nutrisi', 'icon' => 'activity', 'route' => ['admin.content.index', 'nutrition'], 'active' => 'admin.content.*', 'match' => 'nutrition'],
            ['label' => 'Cara Penyajian', 'icon' => 'bowl', 'route' => ['admin.content.index', 'steps'], 'active' => 'admin.content.*', 'match' => 'steps'],
            ['label' => 'Galeri Menu', 'icon' => 'image', 'route' => ['admin.content.index', 'gallery'], 'active' => 'admin.content.*', 'match' => 'gallery'],
        ],
        'Katalog' => [
            ['label' => 'Produk', 'icon' => 'leaf', 'route' => 'admin.products.index', 'active' => 'admin.products.*'],
            ['label' => 'Kategori', 'icon' => 'grid', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*'],
        ],
        'Sosial & Legalitas' => [
            ['label' => 'Testimoni', 'icon' => 'chat', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*'],
            ['label' => 'Sertifikasi', 'icon' => 'award', 'route' => 'admin.certifications.index', 'active' => 'admin.certifications.*'],
            ['label' => 'FAQ', 'icon' => 'question', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*'],
        ],
        'Pengaturan' => [
            ['label' => 'Pengaturan Website', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
            ['label' => 'Profil & Password', 'icon' => 'user', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ trim($__env->yieldContent('title')) ?: 'Admin Panel' }} — {{ $brand }}</title>
    <link rel="icon" href="{{ site_favicon() }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900" x-data="{ sidebar: false }">
    <div x-show="sidebar" x-cloak class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm lg:hidden" @click="sidebar = false"></div>

    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition duration-300 lg:translate-x-0"
           :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ site_logo() }}" alt="{{ $brand }}" class="h-10 w-auto max-w-[96px] object-contain">
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold text-slate-900">{{ $brand }}</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-600">Admin Panel</span>
                </span>
            </a>
            <button type="button" class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 lg:hidden" @click="sidebar = false" aria-label="Tutup menu">
                @include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])
            </button>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
            @foreach ($navGroups as $group => $items)
                <div>
                    <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ $group }}</p>
                    <div class="space-y-1">
                        @foreach ($items as $item)
                            @php
                                $isActive = request()->routeIs($item['active'])
                                    && (! isset($item['match']) || request()->route('group') === $item['match']);
                            @endphp
                            <a href="{{ route(...(is_array($item['route']) ? $item['route'] : [$item['route']])) }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/10' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <span class="{{ $isActive ? 'text-emerald-600' : 'text-slate-400' }}">
                                    @include('components.icon', ['name' => $item['icon'], 'class' => 'h-5 w-5'])
                                </span>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-3">
            <div class="mb-2 flex items-center gap-3 rounded-xl bg-slate-50 px-3 py-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">{{ Str::substr($admin?->name ?? 'A', 0, 1) }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800">{{ $admin?->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ $admin?->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                    @include('components.icon', ['name' => 'logout', 'class' => 'h-5 w-5'])
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 lg:hidden" @click="sidebar = true" aria-label="Buka menu">
                    @include('components.icon', ['name' => 'menu', 'class' => 'h-5 w-5'])
                </button>
                <div class="min-w-0">
                    <h1 class="truncate text-base font-semibold text-slate-900">@yield('title', 'Dashboard')</h1>
                    <p class="hidden text-xs text-slate-400 sm:block">@yield('subtitle', 'Kelola seluruh konten website dari satu tempat.')</p>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-btn-secondary">
                        @include('components.icon', ['name' => 'external', 'class' => 'h-4 w-4'])
                        <span class="hidden sm:inline">Lihat Website</span>
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="admin-btn-primary">
                        @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                        <span class="hidden sm:inline">Produk Baru</span>
                    </a>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if (session('status'))
                <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    @include('components.icon', ['name' => 'check', 'class' => 'mt-0.5 h-5 w-5 shrink-0'])
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <div class="flex items-start gap-3">
                        @include('components.icon', ['name' => 'close', 'class' => 'mt-0.5 h-5 w-5 shrink-0'])
                        <div>
                            <p class="font-semibold">Periksa kembali data berikut:</p>
                            <ul class="mt-1 list-inside list-disc space-y-0.5 text-rose-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
