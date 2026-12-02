@php
    $site = \App\Models\SiteSetting::current();
    $brand = $site?->brand_name ?: 'Kelor Tabur Madina';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — {{ $brand }}</title>
    <link rel="icon" href="{{ site_favicon() }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-emerald-950 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 leaf-pattern opacity-10"></div>
            <div class="absolute -left-20 top-20 h-72 w-72 rounded-full bg-kelor-500/20 blur-3xl"></div>
            <div class="absolute -right-20 bottom-20 h-80 w-80 rounded-full bg-amber-400/10 blur-3xl"></div>

            <div class="relative p-10">
                <div class="inline-flex rounded-2xl bg-white p-3 shadow-xl">
                    <img src="{{ site_logo() }}" alt="{{ $brand }}" class="h-14 w-auto max-w-[220px] object-contain">
                </div>
            </div>

            <div class="relative p-10">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">Admin Panel</p>
                <h1 class="mt-4 max-w-md font-display text-4xl leading-tight text-white">Kelola website Kelor Tabur Madina dengan mudah.</h1>
                <p class="mt-4 max-w-md text-sm leading-7 text-emerald-100/65">Perbarui produk, konten beranda, testimoni, legalitas, dan pengaturan website tanpa menyentuh kode.</p>
            </div>

            <div class="relative p-10">
                <p class="text-xs text-emerald-100/40">&copy; {{ now()->year }} {{ $brand }}</p>
            </div>
        </div>

        <div class="flex items-center justify-center px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <img src="{{ site_logo() }}" alt="{{ $brand }}" class="h-11 w-auto max-w-[160px] object-contain">
                    <span class="font-display text-lg text-emerald-950">{{ $brand }}</span>
                </div>

                <div class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-[0_25px_70px_-35px_rgba(20,60,35,0.4)] sm:p-8">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        @include('components.icon', ['name' => 'lock', 'class' => 'h-6 w-6'])
                    </span>
                    <h2 class="mt-5 font-display text-3xl text-emerald-950">Masuk ke Admin</h2>
                    <p class="mt-2 text-sm text-slate-500">Gunakan akun admin untuk mengelola konten website.</p>

                    @if ($errors->any())
                        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="admin-label">Email Admin</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="admin-input" placeholder="admin@kelortabur.com">
                        </div>
                        <div>
                            <label for="password" class="admin-label">Password</label>
                            <input id="password" name="password" type="password" required autocomplete="current-password" class="admin-input" placeholder="••••••••">
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            Ingat saya
                        </label>
                        <button type="submit" class="admin-btn-primary w-full py-3">
                            Masuk
                            @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                        </button>
                    </form>
                </div>

                <p class="mt-5 text-center text-xs text-slate-400">Dilindungi dengan rate limiting dan CSRF protection.</p>
                <a href="{{ route('home') }}" class="mt-3 flex items-center justify-center gap-1.5 text-xs font-medium text-emerald-700 hover:text-emerald-800">
                    &larr; Kembali ke website
                </a>
            </div>
        </div>
    </div>
</body>
</html>
