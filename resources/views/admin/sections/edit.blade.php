@extends('layouts.admin')

@section('title', 'Edit Section: '.str_replace('_', ' ', ucfirst($section->key)))
@section('subtitle', 'Perbarui teks, gambar, tombol, dan status tampil section ini.')

@section('content')
    <form method="POST" action="{{ route('admin.sections.update', $section) }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @method('PUT')

        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-900">Konten Section</h2>
                        <p class="mt-1 text-xs text-slate-400">Key: <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">{{ $section->key }}</code></p>
                    </div>
                    <span class="badge-soft capitalize">{{ str_replace('_', ' ', $section->key) }}</span>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="eyebrow" class="admin-label">Label Kecil / Eyebrow</label>
                        <input id="eyebrow" name="eyebrow" type="text" class="admin-input" value="{{ old('eyebrow', $section->eyebrow) }}">
                    </div>
                    <div>
                        <label for="sort_order" class="admin-label">Urutan Tampil</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $section->sort_order) }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="title" class="admin-label">Judul Utama</label>
                        <input id="title" name="title" type="text" class="admin-input" value="{{ old('title', $section->title) }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="subtitle" class="admin-label">Subjudul / Deskripsi Singkat</label>
                        <textarea id="subtitle" name="subtitle" class="admin-textarea" rows="3">{{ old('subtitle', $section->subtitle) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="body" class="admin-label">Body / Teks Tambahan</label>
                        <textarea id="body" name="body" class="admin-textarea" rows="8">{{ old('body', $section->body) }}</textarea>
                        <p class="mt-1 text-[11px] text-slate-400">Gunakan baris baru untuk memisahkan paragraf. Teks ditampilkan apa adanya (plain text).</p>
                    </div>
                    <div>
                        <label for="button_text" class="admin-label">Teks Tombol</label>
                        <input id="button_text" name="button_text" type="text" class="admin-input" value="{{ old('button_text', $section->button_text) }}">
                    </div>
                    <div>
                        <label for="button_url" class="admin-label">URL Tombol</label>
                        <input id="button_url" name="button_url" type="text" class="admin-input" value="{{ old('button_url', $section->button_url) }}" placeholder="#katalog atau https://...">
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Status</h2>
                <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Tampilkan section ini</span>
                        <span class="block text-xs text-slate-400">Jika dimatikan, section tidak akan muncul di halaman depan.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="space-y-6">
            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Gambar Section</h2>
                <p class="mt-1 text-xs text-slate-400">Kosongkan jika tidak ingin mengganti gambar.</p>
                @if ($section->image)
                    <img src="{{ media_url($section->image, 'assets/legacy/real-logo.webp') }}" alt="{{ $section->title }}" class="mt-4 max-h-64 w-full rounded-2xl border border-slate-100 object-cover">
                @else
                    <div class="mt-4 flex h-40 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 text-slate-300">
                        @include('components.icon', ['name' => 'image', 'class' => 'h-10 w-10'])
                    </div>
                @endif
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="admin-input mt-4 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                <p class="mt-1 text-[11px] text-slate-400">Otomatis dikonversi ke WebP dan dioptimalkan.</p>
            </div>

            <div class="sticky bottom-4 flex gap-2">
                <a href="{{ route('admin.sections.index') }}" class="admin-btn-secondary flex-1">Batal</a>
                <button type="submit" class="admin-btn-primary flex-1">
                    @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                    Simpan
                </button>
            </div>
        </div>
    </form>
@endsection
