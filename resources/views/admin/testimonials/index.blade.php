@extends('layouts.admin')

@section('title', 'Testimoni')
@section('subtitle', 'Tampilkan ulasan pelanggan dan mitra untuk membangun kepercayaan.')

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar Testimoni</h2>
                <p class="text-xs text-slate-400">{{ $testimonials->count() }} testimoni terdaftar.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah Testimoni
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[720px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Ulasan</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($testimonial->avatar)
                                        <img src="{{ media_url($testimonial->avatar) }}" alt="{{ $testimonial->name }}" class="h-10 w-10 rounded-full object-cover">
                                    @else
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 font-semibold text-emerald-700">{{ Str::substr($testimonial->name, 0, 1) }}</span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $testimonial->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $testimonial->role }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-md"><p class="line-clamp-2 text-slate-500">{{ $testimonial->content }}</p></td>
                            <td>
                                <div class="flex text-amber-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @include('components.icon', ['name' => 'star', 'class' => $i <= $testimonial->rating ? 'h-4 w-4' : 'h-4 w-4 text-slate-200'])
                                    @endfor
                                </div>
                            </td>
                            <td>
                                @if ($testimonial->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus testimoni">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-sm text-slate-500">Belum ada testimoni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
