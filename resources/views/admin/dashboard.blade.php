@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan konten dan pintasan cepat pengelolaan website.')

@section('content')
    <div class="relative overflow-hidden rounded-3xl bg-emerald-950 p-6 text-white sm:p-8">
        <div class="absolute inset-0 leaf-pattern opacity-10"></div>
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-amber-400/15 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">Selamat datang kembali</p>
                <h2 class="mt-2 font-display text-3xl text-white">{{ auth()->user()->name }}</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-100/70">Semua perubahan yang Anda simpan di admin panel langsung memperbarui website dan membersihkan cache secara otomatis.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-gold">
                    @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                    Tambah Produk
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="btn border border-white/20 bg-white/10 text-white hover:bg-white/15">
                    @include('components.icon', ['name' => 'settings', 'class' => 'h-4 w-4'])
                    Pengaturan
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <a href="{{ $stat['route'] }}" class="admin-card group p-5 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                <div class="flex items-start justify-between">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        @include('components.icon', ['name' => $stat['icon'], 'class' => 'h-5 w-5'])
                    </span>
                    <span class="text-emerald-600 opacity-0 transition group-hover:opacity-100">
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ number_format($stat['value']) }}</p>
                <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="admin-card xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Produk Terbaru</h2>
                    <p class="text-xs text-slate-400">5 produk yang terakhir diperbarui.</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table w-full min-w-[560px]">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestProducts as $product)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50">
                                            <img src="{{ media_url($product->image, 'assets/legacy/real-logo.webp') }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-800">{{ $product->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $product->weight ?: $product->variant ?: '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category?->name ?: '—' }}</td>
                                <td class="font-medium text-slate-800">{{ rupiah($product->price) }}</td>
                                <td>
                                    @if ($product->is_active)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Edit {{ $product->name }}">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-4 w-4'])
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4">
            <div class="admin-card p-5">
                <h2 class="font-semibold text-slate-900">Pintasan Konten</h2>
                <div class="mt-4 space-y-2">
                    @foreach ([
                        ['label' => 'Edit Hero & Tentang Kami', 'route' => route('admin.sections.index'), 'icon' => 'list'],
                        ['label' => 'Atur Keunggulan Produk', 'route' => route('admin.content.index', 'advantages'), 'icon' => 'sparkles'],
                        ['label' => 'Kelola Testimoni', 'route' => route('admin.testimonials.index'), 'icon' => 'chat'],
                        ['label' => 'Kelola FAQ', 'route' => route('admin.faqs.index'), 'icon' => 'question'],
                    ] as $quick)
                        <a href="{{ $quick['route'] }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2.5 text-sm text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50/40 hover:text-emerald-800">
                            <span class="text-emerald-600">@include('components.icon', ['name' => $quick['icon'], 'class' => 'h-4 w-4'])</span>
                            {{ $quick['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <div class="flex items-center gap-2 text-amber-800">
                    @include('components.icon', ['name' => 'sparkles', 'class' => 'h-5 w-5'])
                    <h2 class="font-semibold">Tips Konten</h2>
                </div>
                <p class="mt-2 text-sm leading-6 text-amber-900/70">Setelah mengubah produk atau konten, cache website dibersihkan otomatis. Perubahan akan langsung terlihat saat halaman dimuat ulang.</p>
            </div>
        </div>
    </div>
@endsection
