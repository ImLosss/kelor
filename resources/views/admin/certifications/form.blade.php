@extends('layouts.admin')

@php
    $isEditing = $certification->exists;
    $action = $isEditing ? route('admin.certifications.update', $certification) : route('admin.certifications.store');
@endphp

@section('title', $isEditing ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')
@section('subtitle', 'Isi data legalitas yang ingin ditampilkan di halaman depan.')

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
                        <label for="name" class="admin-label">Nama Sertifikasi *</label>
                        <input id="name" name="name" type="text" class="admin-input" value="{{ old('name', $certification->name) }}" required placeholder="P-IRT / Halal">
                    </div>
                    <div>
                        <label for="number" class="admin-label">Nomor / Kode</label>
                        <input id="number" name="number" type="text" class="admin-input" value="{{ old('number', $certification->number) }}">
                    </div>
                </div>
                <div>
                    <label for="description" class="admin-label">Keterangan</label>
                    <textarea id="description" name="description" class="admin-textarea" rows="4">{{ old('description', $certification->description) }}</textarea>
                </div>
                <div>
                    <label for="sort_order" class="admin-label">Urutan</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $certification->sort_order ?? 0) }}">
                </div>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $certification->is_active ?? true)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Tampilkan di website</span>
                        <span class="block text-xs text-slate-400">Aktifkan hanya jika data legalitas sudah valid.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="space-y-4">
            <div class="admin-card p-5">
                <span class="admin-label">Logo / Gambar Sertifikat</span>
                <div class="flex h-32 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50">
                    @if ($certification->image)
                        <img src="{{ media_url($certification->image) }}" alt="{{ $certification->name }}" class="max-h-24 max-w-full object-contain">
                    @else
                        <span class="text-slate-300">@include('components.icon', ['name' => 'award', 'class' => 'h-10 w-10'])</span>
                    @endif
                </div>
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="admin-input mt-3 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.certifications.index') }}" class="admin-btn-secondary flex-1">Batal</a>
                <button type="submit" class="admin-btn-primary flex-1">Simpan</button>
            </div>
        </div>
    </form>
@endsection
