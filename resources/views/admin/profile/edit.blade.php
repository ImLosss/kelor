@extends('layouts.admin')

@section('title', 'Profil & Password')
@section('subtitle', 'Perbarui data akun admin dan ganti password secara berkala.')

@section('content')
    <div class="grid gap-6 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="admin-card p-5 sm:p-6">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    @include('components.icon', ['name' => 'user', 'class' => 'h-6 w-6'])
                </span>
                <div>
                    <h2 class="font-semibold text-slate-900">Profil Admin</h2>
                    <p class="text-xs text-slate-400">Nama dan email untuk login.</p>
                </div>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="name" class="admin-label">Nama *</label>
                    <input id="name" name="name" type="text" class="admin-input" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label for="email" class="admin-label">Email *</label>
                    <input id="email" name="email" type="email" class="admin-input" value="{{ old('email', $user->email) }}" required>
                </div>
                <button type="submit" class="admin-btn-primary w-full">Simpan Profil</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.profile.password') }}" class="admin-card p-5 sm:p-6">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                    @include('components.icon', ['name' => 'lock', 'class' => 'h-6 w-6'])
                </span>
                <div>
                    <h2 class="font-semibold text-slate-900">Ganti Password</h2>
                    <p class="text-xs text-slate-400">Minimal 8 karakter dan harus dikonfirmasi.</p>
                </div>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="current_password" class="admin-label">Password Saat Ini *</label>
                    <input id="current_password" name="current_password" type="password" class="admin-input" required autocomplete="current-password">
                </div>
                <div>
                    <label for="password" class="admin-label">Password Baru *</label>
                    <input id="password" name="password" type="password" class="admin-input" required autocomplete="new-password">
                </div>
                <div>
                    <label for="password_confirmation" class="admin-label">Konfirmasi Password Baru *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="admin-input" required autocomplete="new-password">
                </div>
                <button type="submit" class="admin-btn-secondary w-full">Perbarui Password</button>
            </div>
        </form>
    </div>
@endsection
