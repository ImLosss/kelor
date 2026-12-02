@extends('layouts.app')

@php
    $hero = $sections->get('hero');
    $about = $sections->get('about');
    $advantagesSection = $sections->get('advantages');
    $nutritionSection = $sections->get('nutrition');
    $howTo = $sections->get('how_to_use');
    $cta = $sections->get('cta');
    $featured = $products->firstWhere('is_featured', true) ?? $products->first();
@endphp

@section('title', $settings?->meta_title ?: ($settings?->brand_name.' — '.$settings?->tagline))
@section('description', $settings?->meta_description ?: $settings?->short_description)

@section('content')
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-kelor-100/80 via-ivory to-ivory"></div>
        <div class="absolute inset-0 -z-10 leaf-pattern opacity-60"></div>
        <div class="pointer-events-none absolute -left-24 top-24 -z-10 h-72 w-72 rounded-full bg-kelor-300/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-10 -z-10 h-80 w-80 rounded-full bg-amber-200/40 blur-3xl"></div>

        <div class="container-page grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-[1.05fr_0.95fr] lg:py-24">
            <div class="max-w-2xl">
                <span class="eyebrow bg-white/80">
                    @include('components.icon', ['name' => 'leaf', 'class' => 'h-3.5 w-3.5'])
                    {{ $hero?->eyebrow ?: '100% Daun Kelor Alami' }}
                </span>
                <h1 class="mt-6 font-display text-4xl leading-[1.08] text-emerald-950 sm:text-5xl lg:text-6xl">
                    {{ $hero?->title ?: 'Nutrisi Super dalam Kemasan Praktis' }}
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-emerald-900/70 sm:text-lg">
                    {{ $hero?->subtitle ?: 'Kelor Tabur Madina menghadirkan kebaikan daun kelor pilihan dalam taburan halus yang siap menemani menu harian keluarga.' }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $hero?->button_url ?: '#katalog' }}" class="btn btn-accent px-7 py-3.5">
                        {{ $hero?->button_text ?: 'Lihat Katalog' }}
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                    <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline px-7 py-3.5">
                        @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-5 w-5 text-emerald-600'])
                        Pesan via WhatsApp
                    </a>
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-3 sm:gap-4">
                    <div class="rounded-2xl border border-emerald-900/10 bg-white/70 p-4 backdrop-blur">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/60">Bahan</dt>
                        <dd class="mt-1 font-display text-xl text-emerald-950">100% Alami</dd>
                    </div>
                    <div class="rounded-2xl border border-emerald-900/10 bg-white/70 p-4 backdrop-blur">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/60">Pengawet</dt>
                        <dd class="mt-1 font-display text-xl text-emerald-950">Tanpa</dd>
                    </div>
                    <div class="rounded-2xl border border-emerald-900/10 bg-white/70 p-4 backdrop-blur">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/60">Pilihan</dt>
                        <dd class="mt-1 font-display text-xl text-emerald-950">{{ max($products->count(), 1) }} Produk</dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-lg">
                <div class="absolute inset-8 rounded-[3rem] bg-gradient-to-br from-kelor-300/50 to-amber-200/40 blur-2xl"></div>
                <div class="relative flex min-h-[22rem] items-center justify-center rounded-[3rem] border border-white/60 bg-white/45 p-8 shadow-[0_30px_80px_-30px_rgba(20,60,35,0.35)] backdrop-blur sm:min-h-[26rem]">
                    @if ($featured)
                        @include('components.product-media', [
                            'path' => $featured->image,
                            'shape' => $featured->image_shape,
                            'alt' => 'Produk unggulan '.$featured->name,
                            'width' => $featured->image_width,
                            'height' => $featured->image_height,
                            'size' => 'large',
                            'lazy' => false,
                        ])
                    @else
                        <img src="{{ site_logo() }}" alt="{{ $settings?->brand_name }}" class="h-auto w-full max-w-sm object-contain" width="500" height="350" fetchpriority="high">
                    @endif

                    <div class="absolute -left-2 top-6 rounded-2xl border border-emerald-900/10 bg-white/95 px-4 py-3 shadow-xl shadow-emerald-900/10 sm:left-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Kaya Nutrisi</p>
                        <p class="mt-0.5 text-sm font-semibold text-emerald-950">Vitamin &amp; Mineral</p>
                    </div>
                    <div class="absolute -right-1 bottom-8 rounded-2xl border border-amber-300/40 bg-amber-50/95 px-4 py-3 shadow-xl shadow-amber-900/10 sm:right-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Mulai dari</p>
                        <p class="mt-0.5 font-display text-xl text-emerald-950">{{ rupiah($products->min('price')) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="container-page py-16 sm:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative order-2 lg:order-1">
                <div class="absolute -left-4 -top-4 h-24 w-24 rounded-3xl bg-kelor-200/70"></div>
                <div class="absolute -bottom-5 -right-4 h-32 w-32 rounded-full bg-amber-200/60"></div>
                <div class="relative overflow-hidden rounded-[2.5rem] border border-white bg-white p-4 shadow-[0_30px_80px_-40px_rgba(20,60,35,0.4)]">
                    <img src="{{ media_url($about?->image, 'assets/legacy/logo3.webp') }}" alt="Tentang {{ $settings?->brand_name }}"
                         width="{{ $about?->image_width ?: 900 }}" height="{{ $about?->image_height ?: 1100 }}"
                         loading="lazy" decoding="async"
                         class="max-h-[30rem] w-full rounded-[2rem] object-cover">
                </div>
                <div class="absolute bottom-8 left-8 right-8 rounded-2xl border border-white/60 bg-emerald-950/85 p-4 text-white backdrop-blur">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300">Komitmen Kami</p>
                    <p class="mt-1 text-sm leading-6 text-emerald-50/85">Bersih, higienis, dan tanpa bahan tambahan yang tidak perlu.</p>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <span class="eyebrow">{{ $about?->eyebrow ?: 'Tentang KeTaMa' }}</span>
                <h2 class="section-title mt-5">{{ $about?->title ?: 'Dari Daun Kelor Pilihan, untuk Keluarga Sehat' }}</h2>
                <p class="mt-4 text-lg leading-8 text-emerald-900/70">{{ $about?->subtitle }}</p>
                <div class="prose-kelor mt-5">
                    {!! nl2br(e($about?->body ?: 'Kelor Tabur Madina adalah produk olahan daun kelor yang praktis dan alami.')) !!}
                </div>
                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-emerald-900/10 bg-white p-4">
                        <div class="flex items-center gap-2 text-emerald-700">
                            @include('components.icon', ['name' => 'eye', 'class' => 'h-5 w-5'])
                            <span class="text-xs font-bold uppercase tracking-wider">Visi</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-emerald-900/65">Sumber gizi alami yang praktis dan terjangkau untuk setiap keluarga.</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-900/10 bg-white p-4">
                        <div class="flex items-center gap-2 text-emerald-700">
                            @include('components.icon', ['name' => 'sprout', 'class' => 'h-5 w-5'])
                            <span class="text-xs font-bold uppercase tracking-wider">Misi</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-emerald-900/65">Menjaga kualitas bahan baku dan mengedukasi manfaat kelor untuk hidup sehat.</p>
                    </div>
                </div>
                <a href="#katalog" class="btn btn-accent mt-8">
                    Kenali Produk Kami
                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="relative overflow-hidden bg-emerald-950 py-16 text-white sm:py-20">
        <div class="absolute inset-0 leaf-pattern opacity-10"></div>
        <div class="container-page relative">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">
                    {{ $advantagesSection?->eyebrow ?: 'Mengapa KeTaMa' }}
                </span>
                <h2 class="mt-5 font-display text-3xl leading-tight text-white sm:text-4xl lg:text-5xl">{{ $advantagesSection?->title ?: 'Keunggulan yang Bisa Anda Rasakan' }}</h2>
                <p class="mt-4 text-base leading-7 text-emerald-100/70">{{ $advantagesSection?->subtitle }}</p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($advantages as $item)
                    <article class="group rounded-3xl border border-white/10 bg-white/[0.055] p-5 transition duration-300 hover:-translate-y-1 hover:border-amber-300/30 hover:bg-white/[0.09]">
                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-400/15 text-amber-300 ring-1 ring-amber-300/20 transition group-hover:bg-amber-400 group-hover:text-emerald-950">
                                @include('components.icon', ['name' => $item->icon ?: 'check', 'class' => 'h-5 w-5'])
                            </span>
                            <div>
                                <h3 class="font-semibold leading-snug text-white">{{ $item->title }}</h3>
                                <p class="mt-1.5 text-sm leading-6 text-emerald-100/65">{{ $item->description }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="nutrisi" class="container-page py-16 sm:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16">
            <div>
                <span class="eyebrow">{{ $nutritionSection?->eyebrow ?: 'Kandungan Nutrisi' }}</span>
                <h2 class="section-title mt-5">{{ $nutritionSection?->title ?: 'Kecil Bentuknya, Padat Nutrisinya' }}</h2>
                <p class="section-copy mt-4">{{ $nutritionSection?->subtitle }}</p>

                <div class="mt-7 grid gap-3 sm:grid-cols-2">
                    @foreach ($nutritionFacts as $fact)
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-900/10 bg-white px-4 py-3.5">
                            <span class="text-sm font-semibold text-emerald-900">{{ $fact->title }}</span>
                            <span class="text-right text-xs font-medium text-emerald-700">{{ $fact->value }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-xs italic leading-5 text-emerald-900/45">{{ $nutritionSection?->body }}</p>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 -z-10 rounded-[2.5rem] bg-gradient-to-br from-kelor-200/50 to-amber-100/60 blur-xl"></div>
                <div class="overflow-hidden rounded-[2rem] border border-white bg-white p-3 shadow-[0_25px_70px_-35px_rgba(20,60,35,0.45)]">
                    <img src="{{ media_url($nutritionSection?->image, 'assets/legacy/kandungan.webp') }}"
                         alt="Perbandingan kandungan nutrisi daun kelor"
                         width="{{ $nutritionSection?->image_width ?: 1115 }}" height="{{ $nutritionSection?->image_height ?: 619 }}"
                         loading="lazy" decoding="async" class="w-full rounded-[1.5rem] object-cover">
                </div>
            </div>
        </div>
    </section>

    <section id="katalog" class="relative py-16 sm:py-20" x-data="{ search: '', category: 'all' }">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-transparent via-kelor-50/50 to-transparent"></div>
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Katalog Produk</span>
                    <h2 class="section-title mt-5">Pilih Ukuran, Sesuaikan dengan Kebutuhan</h2>
                    <p class="section-copy mt-4">Cari produk secara instan atau saring berdasarkan kategori. Setiap produk dapat dipesan langsung melalui WhatsApp dengan pesan otomatis berisi nama dan varian.</p>
                </div>
                <div class="relative w-full max-w-sm">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-emerald-700/50">
                        @include('components.icon', ['name' => 'search', 'class' => 'h-5 w-5'])
                    </span>
                    <input type="search" x-model.debounce.200ms="search" placeholder="Cari produk, varian, atau ukuran..."
                           class="w-full rounded-full border border-emerald-900/10 bg-white py-3.5 pl-11 pr-4 text-sm text-emerald-950 shadow-sm outline-none transition placeholder:text-emerald-900/35 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>
            </div>

            <div class="no-scrollbar mt-8 flex gap-2 overflow-x-auto pb-1">
                <button type="button" @click="category = 'all'"
                        :class="category === 'all' ? 'bg-emerald-900 text-white shadow-lg shadow-emerald-900/20' : 'border border-emerald-900/10 bg-white text-emerald-900/70 hover:border-emerald-900/25'"
                        class="shrink-0 rounded-full px-4 py-2.5 text-xs font-semibold transition">
                    Semua Produk
                </button>
                @foreach ($categories as $category)
                    <button type="button" @click="category = '{{ $category->id }}'"
                            :class="category === '{{ $category->id }}' ? 'bg-emerald-900 text-white shadow-lg shadow-emerald-900/20' : 'border border-emerald-900/10 bg-white text-emerald-900/70 hover:border-emerald-900/25'"
                            class="shrink-0 rounded-full px-4 py-2.5 text-xs font-semibold transition">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($products as $product)
                    <div x-show="(category === 'all' || category == {{ $product->category_id ?? 0 }}) && (search.trim() === '' || $el.dataset.search.includes(search.toLowerCase()))"
                         data-search="{{ Str::lower($product->name.' '.$product->variant.' '.$product->weight.' '.($product->category?->name ?? '')) }}"
                         x-transition.opacity.duration.200ms>
                        @include('components.product-card', ['product' => $product])
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-emerald-900/15 bg-white/60 p-10 text-center">
                        <p class="font-semibold text-emerald-900">Belum ada produk aktif.</p>
                        <p class="mt-1 text-sm text-emerald-900/55">Silakan tambahkan produk melalui admin panel.</p>
                    </div>
                @endforelse
            </div>

            <p class="mt-6 text-center text-xs text-emerald-900/45">Tidak menemukan produk yang dicari? <a href="{{ wa_link() }}" class="font-semibold text-emerald-700 underline decoration-emerald-300 underline-offset-4" target="_blank" rel="noopener noreferrer">Tanyakan via WhatsApp</a>.</p>
        </div>
    </section>

    <section id="cara-saji" class="container-page py-16 sm:py-20">
        <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <div>
                <span class="eyebrow">{{ $howTo?->eyebrow ?: 'Inspirasi Menu' }}</span>
                <h2 class="section-title mt-5">{{ $howTo?->title ?: 'Cara Menikmati Kelor Tabur' }}</h2>
                <p class="section-copy mt-4">{{ $howTo?->subtitle }}</p>

                <div class="mt-6 rounded-2xl border border-amber-300/40 bg-amber-50 p-5">
                    <div class="flex items-center gap-2 text-amber-800">
                        @include('components.icon', ['name' => 'question', 'class' => 'h-5 w-5'])
                        <span class="text-xs font-bold uppercase tracking-wider">Catatan konsumsi</span>
                    </div>
                    <p class="mt-2 text-sm leading-6 text-amber-900/75">{{ $howTo?->body }}</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($steps as $index => $step)
                    <article class="surface-card p-5">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-kelor-50 text-emerald-700">
                                @include('components.icon', ['name' => $step->icon ?: 'check', 'class' => 'h-5 w-5'])
                            </span>
                            <span class="font-display text-3xl text-emerald-900/15">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="mt-4 font-semibold text-emerald-950">{{ $step->title }}</h3>
                        <p class="mt-1.5 text-sm leading-6 text-emerald-900/60">{{ $step->description }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        @if ($gallery->isNotEmpty())
            <div class="mt-14">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="eyebrow">Galeri Menu</span>
                        <h3 class="mt-4 font-display text-2xl text-emerald-950 sm:text-3xl">Kelor dalam Menu Sehari-hari</h3>
                    </div>
                    <a href="{{ wa_link() }}" class="btn btn-outline hidden sm:inline-flex" target="_blank" rel="noopener noreferrer">
                        Bagikan kreasi Anda
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($gallery as $item)
                        <figure class="group overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
                            <div class="aspect-[4/3] overflow-hidden bg-kelor-50">
                                <img src="{{ media_url($item->image, 'assets/legacy/telur.webp') }}" alt="{{ $item->title }}"
                                     width="{{ $item->image_width ?: 600 }}" height="{{ $item->image_height ?: 400 }}"
                                     loading="lazy" decoding="async"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <figcaption class="p-4">
                                <p class="font-semibold text-emerald-950">{{ $item->title }}</p>
                                <p class="mt-1 text-xs leading-5 text-emerald-900/55">{{ $item->description }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="bg-gradient-to-b from-kelor-50/80 to-ivory py-16 sm:py-20">
            <div class="container-page">
                <div class="mx-auto max-w-3xl text-center">
                    <span class="eyebrow">Testimoni</span>
                    <h2 class="section-title mt-5">Cerita dari Pelanggan &amp; Mitra</h2>
                    <p class="section-copy mt-4">Kepercayaan mereka adalah alasan kami terus menjaga kualitas setiap kemasan.</p>
                </div>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($testimonials as $testimonial)
                        <article class="surface-card flex h-full flex-col p-5">
                            <div class="flex gap-0.5 text-amber-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    @include('components.icon', ['name' => 'star', 'class' => $i <= $testimonial->rating ? 'h-4 w-4 text-amber-400' : 'h-4 w-4 text-emerald-900/15'])
                                @endfor
                            </div>
                            <p class="mt-4 flex-1 text-sm leading-6 text-emerald-900/70">“{{ $testimonial->content }}”</p>
                            <div class="mt-5 flex items-center gap-3 border-t border-emerald-900/10 pt-4">
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-kelor-100 font-semibold text-emerald-700">
                                    {{ Str::substr($testimonial->name, 0, 1) }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-950">{{ $testimonial->name }}</p>
                                    <p class="text-[11px] text-emerald-900/50">{{ $testimonial->role }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($certifications->isNotEmpty())
        <section class="container-page py-14">
            <div class="rounded-3xl border border-emerald-900/10 bg-white p-6 sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <span class="eyebrow">Sertifikasi &amp; Legalitas</span>
                        <h2 class="mt-4 font-display text-2xl text-emerald-950 sm:text-3xl">Kualitas yang Bisa Dipertanggungjawabkan</h2>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($certifications as $certification)
                            <div class="flex items-center gap-3 rounded-2xl border border-emerald-900/10 bg-kelor-50/60 p-3">
                                @if ($certification->image)
                                    <img src="{{ media_url($certification->image) }}" alt="{{ $certification->name }}" width="48" height="48" loading="lazy" decoding="async" class="h-12 w-12 rounded-xl object-contain">
                                @else
                                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white text-emerald-700">
                                        @include('components.icon', ['name' => 'award', 'class' => 'h-6 w-6'])
                                    </span>
                                @endif
                                <div>
                                    <p class="text-sm font-semibold text-emerald-950">{{ $certification->name }}</p>
                                    <p class="text-[11px] text-emerald-900/50">{{ $certification->number ?: 'Terdaftar' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section id="faq" class="container-page py-16 sm:py-20">
            <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <div>
                    <span class="eyebrow">FAQ</span>
                    <h2 class="section-title mt-5">Pertanyaan yang Sering Diajukan</h2>
                    <p class="section-copy mt-4">Belum menemukan jawaban? Silakan hubungi kami langsung melalui WhatsApp.</p>
                    <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold mt-6">
                        @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-4 w-4'])
                        Tanya Admin
                    </a>
                </div>

                <div x-data="{ open: 0 }" class="space-y-3">
                    @foreach ($faqs as $index => $faq)
                        <div class="overflow-hidden rounded-2xl border border-emerald-900/10 bg-white">
                            <button type="button" @click="open = open === {{ $index }} ? null : {{ $index }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                                <span class="text-sm font-semibold text-emerald-950">{{ $faq->question }}</span>
                                <span class="text-emerald-600 transition" :class="open === {{ $index }} ? 'rotate-180' : ''">
                                    @include('components.icon', ['name' => 'chevron-down', 'class' => 'h-5 w-5'])
                                </span>
                            </button>
                            <div x-show="open === {{ $index }}" x-transition x-cloak>
                                <p class="border-t border-emerald-900/10 px-5 py-4 text-sm leading-6 text-emerald-900/65">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container-page pb-20">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-emerald-950 px-6 py-10 text-white sm:px-10 sm:py-14">
            <div class="absolute inset-0 leaf-pattern opacity-10"></div>
            <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>
            <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_auto]">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">
                        {{ $cta?->eyebrow ?: 'Pesan Sekarang' }}
                    </span>
                    <h2 class="mt-5 font-display text-3xl leading-tight text-white sm:text-4xl">{{ $cta?->title ?: 'Siap Merasakan Manfaat Kelor Tabur Madina?' }}</h2>
                    <p class="mt-4 text-base leading-7 text-emerald-100/75">{{ $cta?->subtitle ?: 'Mulai dari Rp10.000 untuk nutrisi super dalam kemasan praktis.' }}</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
                    <a href="{{ $cta?->button_url ?: wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold px-7 py-3.5">
                        @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-5 w-5'])
                        {{ $cta?->button_text ?: 'Pesan via WhatsApp' }}
                    </a>
                    <a href="#katalog" class="btn border border-white/20 bg-white/5 px-7 py-3.5 text-white hover:bg-white/10">Lihat Katalog</a>
                </div>
            </div>
        </div>
    </section>
@endsection
