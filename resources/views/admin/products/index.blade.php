@extends('layouts.admin')

@section('title', 'Produk')
@section('subtitle', 'Kelola katalog produk, harga, varian, badge, dan bentuk gambar.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex w-full max-w-md items-center gap-2">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                        @include('components.icon', ['name' => 'search', 'class' => 'h-4 w-4'])
                    </span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, varian, atau ukuran..." class="admin-input pl-9">
                </div>
                <button type="submit" class="admin-btn-secondary">Cari</button>
            </form>
            <a href="{{ route('admin.products.create') }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah Produk
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[860px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Bentuk Gambar</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ media_url($product->image, 'assets/legacy/real-logo.webp') }}" alt="{{ $product->name }}"
                                         class="h-12 w-12 shrink-0 object-cover {{ $product->image_shape === 'circle' ? 'rounded-full ring-2 ring-emerald-100' : 'rounded-xl' }}">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-800">{{ $product->name }}</p>
                                        <p class="text-[11px] text-slate-400">
                                            {{ $product->weight ?: '—' }}
                                            @if ($product->variant) · {{ $product->variant }} @endif
                                            @if ($product->badge) · <span class="font-semibold text-amber-600">{{ $product->badge }}</span> @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?: '—' }}</td>
                            <td class="font-medium text-slate-800">{{ rupiah($product->price) }}</td>
                            <td>
                                @php
                                    $shapeLabels = ['circle' => 'Bundar', 'square' => 'Kotak', 'portrait' => 'Portrait', 'landscape' => 'Landscape', 'auto' => 'Rasio Asli'];
                                @endphp
                                <span class="inline-flex rounded-lg bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-600">{{ $shapeLabels[$product->image_shape] ?? $product->image_shape }}</span>
                            </td>
                            <td>
                                <div class="flex flex-col gap-1">
                                    @if ($product->is_active)
                                        <span class="inline-flex w-fit rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex w-fit rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                    @endif
                                    @if ($product->is_featured)
                                        <span class="inline-flex w-fit rounded-full bg-amber-50 px-2 py-1 text-[11px] font-semibold text-amber-700">Unggulan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="font-mono text-xs text-slate-400">{{ str_pad($product->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Lihat produk">
                                        @include('components.icon', ['name' => 'external', 'class' => 'h-4 w-4'])
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}? Gambar produk juga akan dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus {{ $product->name }}">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <p class="text-sm font-medium text-slate-500">{{ $search ? 'Produk tidak ditemukan.' : 'Belum ada produk.' }}</p>
                                <a href="{{ route('admin.products.create') }}" class="mt-2 inline-flex text-xs font-semibold text-emerald-700">Tambah produk pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
