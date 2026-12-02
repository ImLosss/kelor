@extends('layouts.admin')

@php
    $isEditing = $product->exists;
    $action = $isEditing ? route('admin.products.update', $product) : route('admin.products.store');
    $shapeLabels = $shapes;
    $existingGallery = collect($product->gallery ?? [])->filter();
    $currentImage = $product->image ? media_url($product->image) : null;
    $previewUrl = $product->image ? media_url($product->image) : asset('assets/legacy/real-logo.webp');
@endphp

@section('title', $isEditing ? 'Edit Produk' : 'Tambah Produk')
@section('subtitle', 'Lengkapi informasi produk, unggah gambar, dan pilih bentuk tampilan gambar.')

@section('content')
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3"
          x-data="{
              shape: '{{ old('image_shape', $product->image_shape ?: 'circle') }}',
              preview: @js($previewUrl),
              pick(event) {
                  const file = event.target.files[0];
                  if (file) this.preview = URL.createObjectURL(file);
              }
          }">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Informasi Produk</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="admin-label">Nama Produk *</label>
                        <input id="name" name="name" type="text" class="admin-input" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div>
                        <label for="slug" class="admin-label">Slug URL</label>
                        <input id="slug" name="slug" type="text" class="admin-input" value="{{ old('slug', $product->slug) }}" placeholder="otomatis dari nama">
                        <p class="mt-1 text-[11px] text-slate-400">Kosongkan untuk membuat otomatis.</p>
                    </div>
                    <div>
                        <label for="category_id" class="admin-label">Kategori</label>
                        <select id="category_id" name="category_id" class="admin-select">
                            <option value="">— Tanpa kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="price" class="admin-label">Harga (Rp)</label>
                        <input id="price" name="price" type="number" min="0" step="100" class="admin-input" value="{{ old('price', $product->price) }}" placeholder="10000">
                    </div>
                    <div>
                        <label for="weight" class="admin-label">Berat / Ukuran</label>
                        <input id="weight" name="weight" type="text" class="admin-input" value="{{ old('weight', $product->weight) }}" placeholder="25 gr">
                    </div>
                    <div>
                        <label for="variant" class="admin-label">Varian</label>
                        <input id="variant" name="variant" type="text" class="admin-input" value="{{ old('variant', $product->variant) }}" placeholder="Original">
                    </div>
                    <div>
                        <label for="badge" class="admin-label">Badge</label>
                        <select id="badge" name="badge" class="admin-select">
                            <option value="">— Tanpa badge —</option>
                            @foreach (['Terlaris', 'Baru', 'Favorit Keluarga', 'Hemat', 'Promo'] as $badge)
                                <option value="{{ $badge }}" @selected(old('badge', $product->badge) === $badge)>{{ $badge }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="short_description" class="admin-label">Deskripsi Singkat</label>
                        <textarea id="short_description" name="short_description" class="admin-textarea" rows="2" maxlength="255">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="description" class="admin-label">Deskripsi Lengkap</label>
                        <textarea id="description" name="description" class="admin-textarea" rows="5">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="composition" class="admin-label">Komposisi</label>
                        <textarea id="composition" name="composition" class="admin-textarea" rows="3">{{ old('composition', $product->composition) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="serving_suggestion" class="admin-label">Saran Penyajian</label>
                        <textarea id="serving_suggestion" name="serving_suggestion" class="admin-textarea" rows="4">{{ old('serving_suggestion', $product->serving_suggestion) }}</textarea>
                        <p class="mt-1 text-[11px] text-slate-400">Satu baris = satu langkah.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nutrition_info" class="admin-label">Informasi Gizi</label>
                        <textarea id="nutrition_info" name="nutrition_info" class="admin-textarea" rows="4">{{ old('nutrition_info', $product->nutrition_info) }}</textarea>
                        <p class="mt-1 text-[11px] text-slate-400">Format per baris: <code class="rounded bg-slate-100 px-1">Vitamin A: 10x lebih banyak dari wortel</code></p>
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Galeri Foto Tambahan</h2>
                <p class="mt-1 text-xs text-slate-400">Maksimal 8 foto baru per penyimpanan. Foto lama dapat dihapus dengan mencentangnya.</p>

                @if ($existingGallery->isNotEmpty())
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($existingGallery as $path)
                            <label class="group relative block cursor-pointer overflow-hidden rounded-xl border border-slate-200">
                                <img src="{{ media_url($path) }}" alt="Galeri produk" class="aspect-square w-full object-cover">
                                <span class="absolute inset-x-0 bottom-0 flex items-center gap-2 bg-slate-900/70 px-2 py-1.5 text-[10px] font-medium text-white">
                                    <input type="checkbox" name="remove_gallery[]" value="{{ $path }}" class="h-3.5 w-3.5 rounded border-white/40 text-rose-600 focus:ring-rose-500">
                                    Hapus
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <input type="file" name="gallery[]" accept="image/png,image/jpeg,image/webp" multiple class="admin-input mt-4 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                <p class="mt-1 text-[11px] text-slate-400">Otomatis dikonversi ke WebP.</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Gambar Utama &amp; Bentuk</h2>
                <div class="mt-4 flex min-h-72 items-center justify-center overflow-hidden rounded-2xl border border-dashed border-slate-200 bg-gradient-to-br from-slate-50 to-emerald-50/40 p-5">
                    <div class="relative overflow-hidden bg-white transition-all duration-300"
                         :class="{
                             'h-44 w-44 rounded-full ring-8 ring-white shadow-xl': shape === 'circle',
                             'h-44 w-44 rounded-2xl shadow-lg': shape === 'square',
                             'h-52 w-40 rounded-2xl shadow-lg': shape === 'portrait',
                             'h-40 w-52 rounded-2xl shadow-lg': shape === 'landscape',
                             'h-44 w-52 rounded-2xl shadow-lg': shape === 'auto'
                         }">
                        <img :src="preview" alt="Pratinjau gambar produk" class="h-full w-full" :class="shape === 'auto' ? 'object-contain p-2' : 'object-cover'">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="image_shape" class="admin-label">Bentuk Gambar *</label>
                    <select id="image_shape" name="image_shape" class="admin-select" x-model="shape" required>
                        @foreach ($shapeLabels as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[11px] text-slate-400">Pratinjau di atas mengikuti bentuk yang dipilih.</p>
                </div>

                <div class="mt-4">
                    <label for="image" class="admin-label">Upload Gambar Utama</label>
                    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" @change="pick($event)" class="admin-input file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                    <p class="mt-1 text-[11px] text-slate-400">Maks. 4 MB. Otomatis dikonversi ke WebP.</p>
                    @if ($currentImage)
                        <p class="mt-2 truncate text-[11px] text-slate-400">Gambar saat ini: {{ $product->image }}</p>
                    @endif
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <h2 class="font-semibold text-slate-900">Status &amp; Urutan</h2>
                <div class="mt-4 space-y-2.5">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 hover:bg-slate-50">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-sm font-medium text-slate-700">Produk aktif</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 hover:bg-slate-50">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                        <span class="text-sm font-medium text-slate-700">Produk unggulan</span>
                    </label>
                    <div>
                        <label for="sort_order" class="admin-label mt-3">Urutan Tampil</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $product->sort_order ?? 0) }}">
                    </div>
                </div>
            </div>

            <div class="sticky bottom-4 flex gap-2">
                <a href="{{ route('admin.products.index') }}" class="admin-btn-secondary flex-1">Batal</a>
                <button type="submit" class="admin-btn-primary flex-1">
                    @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                    Simpan
                </button>
            </div>
        </div>
    </form>
@endsection
