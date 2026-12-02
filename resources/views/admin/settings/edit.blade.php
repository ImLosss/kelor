@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('subtitle', 'Identitas brand, kontak, sosial media, warna aksen, dan SEO.')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Identitas Brand</h2>
                    <p class="mt-1 text-xs text-slate-400">Nama brand, tagline, dan deskripsi singkat.</p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="brand_name" class="admin-label">Nama Brand *</label>
                            <input id="brand_name" name="brand_name" type="text" class="admin-input" value="{{ old('brand_name', $settings->brand_name) }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="tagline" class="admin-label">Tagline</label>
                            <input id="tagline" name="tagline" type="text" class="admin-input" value="{{ old('tagline', $settings->tagline) }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="short_description" class="admin-label">Deskripsi Singkat</label>
                            <textarea id="short_description" name="short_description" class="admin-textarea" rows="3">{{ old('short_description', $settings->short_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Kontak &amp; Operasional</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="whatsapp_number" class="admin-label">Nomor WhatsApp</label>
                            <input id="whatsapp_number" name="whatsapp_number" type="text" class="admin-input" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" placeholder="628xxxxxxxxxx">
                            <p class="mt-1 text-[11px] text-slate-400">Format: 628xxx (tanpa + atau spasi).</p>
                        </div>
                        <div>
                            <label for="phone" class="admin-label">Nomor Telepon</label>
                            <input id="phone" name="phone" type="text" class="admin-input" value="{{ old('phone', $settings->phone) }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="whatsapp_message" class="admin-label">Pesan Default WhatsApp</label>
                            <textarea id="whatsapp_message" name="whatsapp_message" class="admin-textarea" rows="3">{{ old('whatsapp_message', $settings->whatsapp_message) }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="email" class="admin-label">Email</label>
                            <input id="email" name="email" type="email" class="admin-input" value="{{ old('email', $settings->email) }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="admin-label">Alamat</label>
                            <textarea id="address" name="address" class="admin-textarea" rows="2">{{ old('address', $settings->address) }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="operational_hours" class="admin-label">Jam Operasional</label>
                            <input id="operational_hours" name="operational_hours" type="text" class="admin-input" value="{{ old('operational_hours', $settings->operational_hours) }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="map_embed" class="admin-label">Embed Peta (opsional)</label>
                            <textarea id="map_embed" name="map_embed" class="admin-textarea" rows="4" placeholder="Tempel kode iframe Google Maps di sini">{{ old('map_embed', $settings->map_embed) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Sosial Media &amp; Marketplace</h2>
                    <p class="mt-1 text-xs text-slate-400">Kosongkan tautan yang belum tersedia. Tautan kosong otomatis disembunyikan.</p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach ([
                            ['instagram_url', 'Instagram', 'https://instagram.com/...'],
                            ['facebook_url', 'Facebook', 'https://facebook.com/...'],
                            ['shopee_url', 'Shopee', 'https://shopee.co.id/...'],
                            ['tokopedia_url', 'Tokopedia', 'https://tokopedia.com/...'],
                            ['tiktok_url', 'TikTok', 'https://tiktok.com/@...'],
                        ] as [$field, $label, $placeholder])
                            <div>
                                <label for="{{ $field }}" class="admin-label">{{ $label }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="url" class="admin-input" value="{{ old($field, $settings->{$field}) }}" placeholder="{{ $placeholder }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">SEO &amp; Footer</h2>
                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="meta_title" class="admin-label">Meta Title</label>
                            <input id="meta_title" name="meta_title" type="text" class="admin-input" value="{{ old('meta_title', $settings->meta_title) }}" maxlength="180">
                        </div>
                        <div>
                            <label for="meta_description" class="admin-label">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" class="admin-textarea" rows="3" maxlength="300">{{ old('meta_description', $settings->meta_description) }}</textarea>
                        </div>
                        <div>
                            <label for="copyright_text" class="admin-label">Teks Hak Cipta Footer</label>
                            <input id="copyright_text" name="copyright_text" type="text" class="admin-input" value="{{ old('copyright_text', $settings->copyright_text) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Logo &amp; Favicon</h2>
                    <p class="mt-1 text-xs text-slate-400">Kosongkan jika tidak ingin mengganti. Logo fallback menggunakan file asli.</p>

                    <div class="mt-5 space-y-5">
                        <div>
                            <span class="admin-label">Logo Utama</span>
                            <div class="flex min-h-24 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 p-3">
                                <img src="{{ site_logo() }}" alt="Logo saat ini" class="max-h-16 w-auto max-w-full object-contain">
                            </div>
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="admin-input mt-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                            <p class="mt-1 text-[11px] text-slate-400">PNG transparan direkomendasikan. Otomatis dikonversi ke WebP.</p>
                        </div>

                        <div>
                            <span class="admin-label">Favicon</span>
                            <div class="flex min-h-20 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 p-3">
                                <img src="{{ site_favicon() }}" alt="Favicon saat ini" class="h-12 w-12 rounded-lg object-contain">
                            </div>
                            <input type="file" name="favicon" accept="image/png,image/jpeg,image/webp" class="admin-input mt-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                            <p class="mt-1 text-[11px] text-slate-400">Akan dipotong persegi dan dikonversi ke PNG 256px.</p>
                        </div>

                        <div>
                            <span class="admin-label">Gambar Open Graph</span>
                            @if ($settings->og_image_path)
                                <img src="{{ media_url($settings->og_image_path) }}" alt="OG image" class="mb-2 max-h-28 w-full rounded-xl object-cover">
                            @endif
                            <input type="file" name="og_image" accept="image/png,image/jpeg,image/webp" class="admin-input file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                            <p class="mt-1 text-[11px] text-slate-400">Rasio ideal 1200 × 630 px.</p>
                        </div>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Warna Aksen</h2>
                    <p class="mt-1 text-xs text-slate-400">Digunakan untuk tombol dan aksen highlight.</p>
                    <div class="mt-4 flex items-center gap-3">
                        <input id="accent_color" name="accent_color" type="color" value="{{ old('accent_color', $settings->accent_color ?: '#059669') }}" class="h-12 w-16 cursor-pointer rounded-xl border border-slate-200 bg-white p-1">
                        <input type="text" value="{{ old('accent_color', $settings->accent_color ?: '#059669') }}" class="admin-input font-mono text-xs" readonly>
                    </div>
                </div>

                <div class="sticky bottom-4">
                    <button type="submit" class="admin-btn-primary w-full py-3 shadow-lg">
                        @include('components.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
