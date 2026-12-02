@extends('layouts.admin')

@section('title', $groups[$group] ?? 'Konten')
@section('subtitle', 'Kelola item konten untuk bagian ini. Urutan dan status dapat diatur per item.')

@section('content')
    <div class="mb-5 flex flex-wrap items-center gap-2">
        @foreach ($groups as $key => $label)
            <a href="{{ route('admin.content.index', $key) }}"
               class="rounded-full px-3.5 py-2 text-xs font-semibold transition {{ $key === $group ? 'bg-emerald-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-emerald-200 hover:text-emerald-700' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">{{ $groups[$group] }}</h2>
                <p class="text-xs text-slate-400">{{ $items->count() }} item terdaftar.</p>
            </div>
            <a href="{{ route('admin.content.create', $group) }}" class="admin-btn-primary">
                @include('components.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                Tambah Item
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[720px]">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th>Urutan</th>
                        <th>{{ $group === 'nutrition' ? 'Nutrisi' : 'Judul' }}</th>
                        <th>{{ $group === 'nutrition' ? 'Perbandingan' : 'Deskripsi' }}</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="w-16 text-center font-mono text-xs text-slate-400">{{ str_pad($item->sort_order, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($item->image)
                                        <img src="{{ media_url($item->image) }}" alt="{{ $item->title }}" class="h-11 w-11 rounded-xl object-cover">
                                    @elseif ($item->icon)
                                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                            @include('components.icon', ['name' => $item->icon, 'class' => 'h-5 w-5'])
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $item->title ?: '—' }}</p>
                                        @if ($item->subtitle)
                                            <p class="text-[11px] text-slate-400">{{ $item->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-md">
                                <p class="line-clamp-2 text-slate-500">{{ $group === 'nutrition' ? $item->value : $item->description }}</p>
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.content.edit', $item) }}" class="admin-btn-secondary px-3 py-1.5 text-xs">
                                        @include('components.icon', ['name' => 'edit', 'class' => 'h-3.5 w-3.5'])
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.content.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-2.5 py-1.5" aria-label="Hapus {{ $item->title }}">
                                            @include('components.icon', ['name' => 'trash', 'class' => 'h-4 w-4'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <p class="text-sm font-medium text-slate-500">Belum ada item untuk bagian ini.</p>
                                <a href="{{ route('admin.content.create', $group) }}" class="mt-2 inline-flex text-xs font-semibold text-emerald-700">Tambah item pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
