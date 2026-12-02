@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('subtitle', 'Kelompokkan produk agar katalog mudah difilter oleh pengunjung.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar Kategori</h2>
                <p class="text-xs text-slate-400">{{ $categories->count() }} kategori terdaftar.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah Kategori
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[640px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Urutan</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="font-mono text-xs text-slate-400">{{ str_pad($category->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <p class="font-semibold text-slate-800">{{ $category->name }}</p>
                                <p class="max-w-sm truncate text-[11px] text-slate-400">{{ $category->description }}</p>
                            </td>
                            <td><code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] text-slate-500">{{ $category->slug }}</code></td>
                            <td><span class="badge-soft">{{ $category->products_count }} produk</span></td>
                            <td>
                                @if ($category->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus {{ $category->name }}">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-12 text-center text-sm text-slate-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
