@extends('layouts.admin')

@php
    $isEditing = $item->exists;
    $action = $isEditing ? route('admin.content.update', $item) : route('admin.content.store', $group);
    $label = $groups[$group] ?? 'Konten';
@endphp

@section('title', ($isEditing ? 'Edit' : 'Tambah').' '.$label)
@section('subtitle', 'Lengkapi data item konten di bawah ini.')

@section('content')
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-900">Detail Item</h2>
                    <span class="badge-soft">{{ $label }}</span>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="admin-label">{{ $group === 'nutrition' ? 'Nama Nutrisi *' : 'Judul *' }}</label>
                        <input id="title" name="title" type="text" class="admin-input" value="{{ old('title', $item->title) }}" placeholder="{{ $group === 'gallery' ? 'Contoh: Telur Dadar Kelor' : 'Judul item' }}">
                    </div>

                    @if ($group === 'nutrition')
                        <div class="sm:col-span-2">
                            <label for="value" class="admin-label">Nilai Perbandingan</label>
                            <input id="value" name="value" type="text" class="admin-input" value="{{ old('value', $item->value) }}" placeholder="Contoh: 10x lebih banyak dari wortel">
                        </div>
                    @endif

                    @if (in_array($group, ['advantages', 'steps'], true))
                        <div>
                            <label for="icon" class="admin-label">Ikon</label>
                            <select id="icon" name="icon" class="admin-select">
                                @foreach ([
                                    'leaf' => 'Daun', 'sprout' => 'Tunas', 'plant' => 'Tanaman', 'shield' => 'Perisai',
                                    'heart' => 'Hati', 'sparkles' => 'Kilau', 'sun' => 'Matahari', 'clock' => 'Jam',
                                    'activity' => 'Aktivitas', 'droplet' => 'Tetesan', 'wind' => 'Angin', 'moon' => 'Bulan',
                                    'cup' => 'Cangkir', 'bowl' => 'Mangkuk', 'check' => 'Centang', 'award' => 'Penghargaan',
                                ] as $value => $iconLabel)
                                    <option value="{{ $value }}" @selected(old('icon', $item->icon) === $value)>{{ $iconLabel }} ({{ $value }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="{{ in_array($group, ['advantages', 'steps'], true) ? '' : 'sm:col-span-2' }}">
                        <label for="subtitle" class="admin-label">Subjudul (opsional)</label>
                        <input id="subtitle" name="subtitle" type="text" class="admin-input" value="{{ old('subtitle', $item->subtitle) }}">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="admin-label">{{ $group === 'steps' ? 'Langkah / Penjelasan' : 'Deskripsi' }}</label>
                        <textarea id="description" name="description" class="admin-textarea" rows="5">{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div>
                        <label for="sort_order" class="admin-label">Urutan Tampil</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Status</h2>
                <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Tampilkan item ini</span>
                        <span class="block text-xs text-slate-400">Item nonaktif tidak akan tampil di website.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="space-y-6">
            @if ($group === 'gallery')
                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Gambar Galeri</h2>
                    <p class="mt-1 text-xs text-slate-400">Wajib untuk item galeri baru. Otomatis dikonversi ke WebP.</p>
                    @if ($item->image)
                        <img src="{{ media_url($item->image) }}" alt="{{ $item->title }}" class="mt-4 max-h-60 w-full rounded-2xl border border-slate-100 object-cover">
                    @else
                        <div class="mt-4 flex h-40 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 text-slate-300">
                            @include('components.icon', ['name' => 'image', 'class' => 'h-10 w-10'])
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="admin-input mt-4 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                </div>
            @endif

            <div class="sticky bottom-4 flex gap-2">
                <a href="{{ route('admin.content.index', $group) }}" class="admin-btn-secondary flex-1">Batal</a>
                <button type="submit" class="admin-btn-primary flex-1">
                    @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                    Simpan
                </button>
            </div>
        </div>
    </form>
@endsection
