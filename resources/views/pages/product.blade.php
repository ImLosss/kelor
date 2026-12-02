@extends('layouts.app')

@section('title', $product->name.' — '.$settings?->brand_name)
@section('description', $product->short_description ?: $settings?->meta_description)
@section('og_image', media_url($product->image, 'assets/legacy/real-logo.webp'))

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => [media_url($product->image)],
            'description' => strip_tags($product->short_description ?: $product->description),
            'sku' => 'KETAMA-'.$product->id,
            'brand' => ['@type' => 'Brand', 'name' => $settings?->brand_name],
            'category' => $product->category?->name,
            'offers' => [
                '@type' => 'Offer',
                'url' => route('products.show', $product->slug),
                'priceCurrency' => 'IDR',
                'price' => (float) $product->price,
                'availability' => 'https://schema.org/InStock',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@php
    $galleryImages = collect($product->gallery ?? [])
        ->filter()
        ->map(fn ($path) => media_url($path))
        ->prepend(media_url($product->image))
        ->filter()
        ->unique()
        ->values();

    $servingLines = collect(preg_split('/\r\n|\r|\n/', (string) $product->serving_suggestion))->filter()->values();
    $nutritionLines = collect(preg_split('/\r\n|\r|\n/', (string) $product->nutrition_info))->filter()->values();
@endphp

@section('content')
    <section class="border-b border-emerald-900/10 bg-gradient-to-b from-kelor-50/70 to-ivory">
        <div class="container-page py-8">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-emerald-900/55" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
                <span>/</span>
                <a href="{{ route('home') }}#katalog" class="hover:text-emerald-700">Katalog</a>
                <span>/</span>
                <span class="font-medium text-emerald-900">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="container-page py-10 sm:py-14" x-data="{ active: null }">
        <div class="grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">
            <div>
                <div class="relative flex min-h-[24rem] items-center justify-center overflow-hidden rounded-[2.5rem] border border-white bg-gradient-to-br from-kelor-50 via-white to-amber-50 p-6 shadow-[0_30px_80px_-40px_rgba(20,60,35,0.45)] sm:min-h-[30rem]">
                    <div class="pointer-events-none absolute -left-12 -top-12 h-40 w-40 rounded-full bg-kelor-200/40 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -right-10 h-48 w-48 rounded-full bg-amber-200/50 blur-2xl"></div>
                    @include('components.product-media', [
                        'path' => $product->image,
                        'shape' => $product->image_shape,
                        'alt' => 'Foto produk '.$product->name,
                        'width' => $product->image_width,
                        'height' => $product->image_height,
                        'size' => 'large',
                        'lazy' => false,
                    ])
                </div>

                @if ($galleryImages->count() > 1)
                    <div class="mt-4 grid grid-cols-4 gap-3">
                        @foreach ($galleryImages as $image)
                            <button type="button" @click="active = '{{ $image }}'" class="aspect-square overflow-hidden rounded-2xl border border-emerald-900/10 bg-white p-1.5 transition hover:border-emerald-500/50 hover:shadow-md">
                                <img src="{{ $image }}" alt="Galeri {{ $product->name }}" width="200" height="200" loading="lazy" decoding="async" class="h-full w-full rounded-xl object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="fixed inset-0 z-[60] flex items-center justify-center bg-emerald-950/80 p-4 backdrop-blur" x-show="active" x-cloak @click="active = null" @keydown.escape.window="active = null">
                    <button type="button" class="absolute right-5 top-5 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white hover:bg-white/25" @click="active = null" aria-label="Tutup galeri">
                        @include('components.icon', ['name' => 'close', 'class' => 'h-6 w-6'])
                    </button>
                    <img :src="active" alt="Galeri produk" class="max-h-[85vh] max-w-full rounded-2xl object-contain shadow-2xl">
                </div>
            </div>

            <div class="lg:pt-4">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($product->category)
                        <span class="badge-soft">{{ $product->category->name }}</span>
                    @endif
                    @if ($product->badge)
                        <span class="badge-gold">{{ $product->badge }}</span>
                    @endif
                    @if ($product->is_featured)
                        <span class="badge-soft">Produk Unggulan</span>
                    @endif
                </div>

                <h1 class="mt-4 font-display text-4xl leading-tight text-emerald-950 sm:text-5xl">{{ $product->name }}</h1>
                <p class="mt-3 text-base leading-7 text-emerald-900/65">{{ $product->short_description }}</p>

                <div class="mt-6 flex flex-wrap items-end gap-4 rounded-2xl border border-emerald-900/10 bg-white px-5 py-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/60">Harga</p>
                        <p class="font-display text-3xl text-emerald-950">{{ rupiah($product->price) }}</p>
                    </div>
                    @if ($product->weight)
                        <span class="mb-1 rounded-full bg-kelor-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $product->weight }}</span>
                    @endif
                    @if ($product->variant)
                        <span class="mb-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ $product->variant }}</span>
                    @endif
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ product_wa_link($product) }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent flex-1 px-7 py-3.5">
                        @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-5 w-5'])
                        Pesan via WhatsApp
                    </a>
                    <a href="{{ route('home') }}#katalog" class="btn btn-outline px-7 py-3.5">Kembali ke Katalog</a>
                </div>
                <p class="mt-3 text-center text-xs text-emerald-900/45 sm:text-left">Pesan otomatis berisi nama, varian, dan ukuran produk.</p>

                <div class="mt-8 space-y-5">
                    @if ($product->description)
                        <div class="rounded-2xl border border-emerald-900/10 bg-white p-5">
                            <h2 class="flex items-center gap-2 font-display text-xl text-emerald-950">
                                @include('components.icon', ['name' => 'leaf', 'class' => 'h-5 w-5 text-emerald-600'])
                                Deskripsi Produk
                            </h2>
                            <div class="prose-kelor mt-3">{!! nl2br(e($product->description)) !!}</div>
                        </div>
                    @endif

                    @if ($product->composition)
                        <div class="rounded-2xl border border-emerald-900/10 bg-white p-5">
                            <h2 class="flex items-center gap-2 font-display text-xl text-emerald-950">
                                @include('components.icon', ['name' => 'check', 'class' => 'h-5 w-5 text-emerald-600'])
                                Komposisi
                            </h2>
                            <p class="mt-2 text-sm leading-6 text-emerald-900/65">{{ $product->composition }}</p>
                        </div>
                    @endif

                    @if ($servingLines->isNotEmpty())
                        <div class="rounded-2xl border border-emerald-900/10 bg-white p-5">
                            <h2 class="flex items-center gap-2 font-display text-xl text-emerald-950">
                                @include('components.icon', ['name' => 'bowl', 'class' => 'h-5 w-5 text-emerald-600'])
                                Saran Penyajian
                            </h2>
                            <ol class="mt-3 space-y-2.5">
                                @foreach ($servingLines as $line)
                                    <li class="flex gap-3 text-sm leading-6 text-emerald-900/65">
                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-kelor-50 text-xs font-bold text-emerald-700">{{ $loop->iteration }}</span>
                                        <span>{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif

                    @if ($nutritionLines->isNotEmpty())
                        <div class="rounded-2xl border border-emerald-900/10 bg-white p-5">
                            <h2 class="flex items-center gap-2 font-display text-xl text-emerald-950">
                                @include('components.icon', ['name' => 'activity', 'class' => 'h-5 w-5 text-emerald-600'])
                                Informasi Gizi
                            </h2>
                            <ul class="mt-3 divide-y divide-emerald-900/10">
                                @foreach ($nutritionLines as $line)
                                    @php
                                        $parts = explode(':', $line, 2);
                                    @endphp
                                    <li class="flex items-start justify-between gap-4 py-2.5 text-sm">
                                        <span class="font-medium text-emerald-900">{{ trim($parts[0]) }}</span>
                                        <span class="text-right text-emerald-900/60">{{ isset($parts[1]) ? trim($parts[1]) : '—' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="container-page pb-20">
            <div class="border-t border-emerald-900/10 pt-12">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="eyebrow">Pilihan Lain</span>
                        <h2 class="mt-4 font-display text-2xl text-emerald-950 sm:text-3xl">Produk yang Mungkin Anda Suka</h2>
                    </div>
                    <a href="{{ route('home') }}#katalog" class="btn btn-outline">Lihat Semua</a>
                </div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        @include('components.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
