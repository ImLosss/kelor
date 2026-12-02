@extends('layouts.admin')

@php
    $isEditing = $faq->exists;
    $action = $isEditing ? route('admin.faqs.update', $faq) : route('admin.faqs.store');
@endphp

@section('title', $isEditing ? 'Edit FAQ' : 'Tambah FAQ')
@section('subtitle', 'Tulis pertanyaan dan jawaban yang jelas untuk membantu pengunjung.')

@section('content')
    <form method="POST" action="{{ $action }}" class="max-w-3xl">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="admin-card p-5 sm:p-6">
            <div class="space-y-4">
                <div>
                    <label for="question" class="admin-label">Pertanyaan *</label>
                    <input id="question" name="question" type="text" class="admin-input" value="{{ old('question', $faq->question) }}" required>
                </div>
                <div>
                    <label for="answer" class="admin-label">Jawaban *</label>
                    <textarea id="answer" name="answer" class="admin-textarea" rows="6" required>{{ old('answer', $faq->answer) }}</textarea>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="sort_order" class="admin-label">Urutan</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $faq->sort_order ?? 0) }}">
                    </div>
                    <div class="flex items-end">
                        <label class="flex w-full cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 hover:bg-slate-50">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-700">Tampilkan FAQ</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 flex gap-2">
            <a href="{{ route('admin.faqs.index') }}" class="admin-btn-secondary flex-1">Batal</a>
            <button type="submit" class="admin-btn-primary flex-1">
                @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                Simpan
            </button>
        </div>
    </form>
@endsection
