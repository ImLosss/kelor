@extends('layouts.admin')

@php
    $isEditing = $testimonial->exists;
    $action = $isEditing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store');
@endphp

@section('title', $isEditing ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('subtitle', 'Lengkapi nama, peran, isi ulasan, rating, dan foto opsional.')

@section('content')
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid max-w-4xl gap-6 lg:grid-cols-3">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="admin-card p-5 sm:p-6 lg:col-span-2">
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="admin-label">Nama *</label>
                        <input id="name" name="name" type="text" class="admin-input" value="{{ old('name', $testimonial->name) }}" required>
                    </div>
                    <div>
                        <label for="role" class="admin-label">Peran / Keterangan</label>
                        <input id="role" name="role" type="text" class="admin-input" value="{{ old('role', $testimonial->role) }}" placeholder="Ibu Rumah Tangga">
                    </div>
                </div>
                <div>
                    <label for="content" class="admin-label">Isi Testimoni *</label>
                    <textarea id="content" name="content" class="admin-textarea" rows="5" required>{{ old('content', $testimonial->content) }}</textarea>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="rating" class="admin-label">Rating *</label>
                        <select id="rating" name="rating" class="admin-select">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected((string) old('rating', $testimonial->rating ?? 5) === (string) $i)>{{ $i }} bintang</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="sort_order" class="admin-label">Urutan</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                    </div>
                </div>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active ?? true)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Tampilkan testimoni</span>
                        <span class="block text-xs text-slate-400">Testimoni nonaktif disembunyikan dari website.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="space-y-4">
            <div class="admin-card p-5">
                <span class="admin-label">Foto / Avatar</span>
                <div class="flex h-32 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50">
                    @if ($testimonial->avatar)
                        <img src="{{ media_url($testimonial->avatar) }}" alt="{{ $testimonial->name }}" class="h-24 w-24 rounded-full object-cover">
                    @else
                        <span class="text-slate-300">@include('components.icon', ['name' => 'user', 'class' => 'h-10 w-10'])</span>
                    @endif
                </div>
                <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" class="admin-input mt-3 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-secondary flex-1">Batal</a>
                <button type="submit" class="admin-btn-primary flex-1">Simpan</button>
            </div>
        </div>
    </form>
@endsection
