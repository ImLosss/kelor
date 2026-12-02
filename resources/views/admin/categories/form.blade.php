@extends('layouts.admin')

@php
    $isEditing = $category->exists;
    $action = $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store');
@endphp

@section('title', $isEditing ? 'Edit Kategori' : 'Tambah Kategori')
@section('subtitle', 'Atur nama, deskripsi, urutan, dan status kategori.')

@section('content')
    <form method="POST" action="{{ $action }}" class="max-w-2xl">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="admin-card p-5 sm:p-6">
            <div class="space-y-4">
                <div>
                    <label for="name" class="admin-label">Nama Kategori *</label>
                    <input id="name" name="name" type="text" class="admin-input" value="{{ old('name', $category->name) }}" required>
                </div>
                <div>
                    <label for="slug" class="admin-label">Slug</label>
                    <input id="slug" name="slug" type="text" class="admin-input" value="{{ old('slug', $category->slug) }}" placeholder="otomatis dari nama">
                </div>
                <div>
                    <label for="description" class="admin-label">Deskripsi</label>
                    <textarea id="description" name="description" class="admin-textarea" rows="4">{{ old('description', $category->description) }}</textarea>
                </div>
                <div>
                    <label for="sort_order" class="admin-label">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Kategori aktif</span>
                        <span class="block text-xs text-slate-400">Tampil pada filter katalog di halaman depan.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="mt-5 flex gap-2">
            <a href="{{ route('admin.categories.index') }}" class="admin-btn-secondary flex-1">Batal</a>
            <button type="submit" class="admin-btn-primary flex-1">
                @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                Simpan
            </button>
        </div>
    </form>
@endsection
