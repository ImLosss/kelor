@extends('layouts.admin')

@section('title', 'FAQ')
@section('subtitle', 'Kelola pertanyaan umum yang tampil sebagai accordion di halaman depan.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar FAQ</h2>
                <p class="text-xs text-slate-400">{{ $faqs->count() }} pertanyaan terdaftar.</p>
            </div>
            <a href="{{ route('admin.faqs.create') }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah FAQ
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[640px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th class="w-16">Urutan</th>
                        <th>Pertanyaan</th>
                        <th>Jawaban</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td class="font-mono text-xs text-slate-400">{{ str_pad($faq->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="max-w-xs"><p class="font-semibold text-slate-800">{{ $faq->question }}</p></td>
                            <td class="max-w-md"><p class="line-clamp-2 text-slate-500">{{ $faq->answer }}</p></td>
                            <td>
                                @if ($faq->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Hapus FAQ ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus FAQ">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-sm text-slate-500">Belum ada FAQ.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
