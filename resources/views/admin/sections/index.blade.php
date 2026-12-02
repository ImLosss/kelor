@extends('layouts.admin')

@section('title', 'Section Landing Page')
@section('subtitle', 'Atur teks dan gambar Hero, Tentang Kami, Keunggulan, Nutrisi, Cara Penyajian, dan CTA.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Urutan Section Beranda</h2>
                <p class="text-xs text-slate-400">Section aktif akan tampil di halaman utama sesuai urutan.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-btn-secondary">
                @include('components.icon', ['name' => 'external', 'class' => 'h-4 w-4'])
                Pratinjau Website
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[720px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Urutan</th>
                        <th>Section</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sections as $section)
                        <tr>
                            <td class="w-16 text-center font-mono text-xs text-slate-400">{{ str_pad($section->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-slate-50">
                                        @if ($section->image)
                                            <img src="{{ media_url($section->image, 'assets/legacy/real-logo.webp') }}" alt="{{ $section->key }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="text-emerald-600">@include('components.icon', ['name' => 'list', 'class' => 'h-5 w-5'])</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold capitalize text-slate-800">{{ str_replace('_', ' ', $section->key) }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $section->eyebrow ?: '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-sm"><p class="truncate">{{ $section->title ?: '—' }}</p></td>
                            <td>
                                @if ($section->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.sections.edit', $section) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                    @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Keunggulan & Cara Saji', 'Kelola kartu keunggulan, fakta nutrisi, langkah penyajian, dan galeri menu.', route('admin.content.index', 'advantages'), 'sparkles'],
            ['Katalog Produk', 'Atur produk, harga, varian, badge, dan bentuk gambar.', route('admin.products.index'), 'leaf'],
            ['Testimoni', 'Tampilkan ulasan pelanggan dan mitra.', route('admin.testimonials.index'), 'chat'],
            ['Pengaturan Website', 'Logo, favicon, kontak, sosial media, dan SEO.', route('admin.settings.edit'), 'settings'],
        ] as [$title, $description, $url, $icon])
            <a href="{{ $url }}" class="admin-card p-5 transition hover:border-emerald-200 hover:shadow-md">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">@include('components.icon', ['name' => $icon, 'class' => 'h-5 w-5'])</span>
                <h3 class="mt-3 font-semibold text-slate-900">{{ $title }}</h3>
                <p class="mt-1 text-xs leading-5 text-slate-400">{{ $description }}</p>
            </a>
        @endforeach
    </div>
@endsection
