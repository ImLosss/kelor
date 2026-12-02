@extends('layouts.admin')

@section('title', 'Sertifikasi & Legalitas')
@section('subtitle', 'Tampilkan P-IRT, Halal, atau izin usaha lain yang dimiliki.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar Sertifikasi</h2>
                <p class="text-xs text-slate-400">{{ $certifications->count() }} data terdaftar.</p>
            </div>
            <a href="{{ route('admin.certifications.create') }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah Sertifikasi
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[640px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Nama</th>
                        <th>Nomor</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($certifications as $certification)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($certification->image)
                                        <img src="{{ media_url($certification->image) }}" alt="{{ $certification->name }}" class="h-10 w-10 rounded-xl object-contain">
                                    @else
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">@include('components.icon', ['name' => 'award', 'class' => 'h-5 w-5'])</span>
                                    @endif
                                    <p class="font-semibold text-slate-800">{{ $certification->name }}</p>
                                </div>
                            </td>
                            <td>{{ $certification->number ?: '—' }}</td>
                            <td class="max-w-sm"><p class="line-clamp-2 text-slate-500">{{ $certification->description }}</p></td>
                            <td>
                                @if ($certification->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Tampil</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.certifications.edit', $certification) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.certifications.destroy', $certification) }}" onsubmit="return confirm('Hapus sertifikasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus {{ $certification->name }}">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-sm text-slate-500">Belum ada data sertifikasi. Bagian ini otomatis tersembunyi di website.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
