@props(['product'])

<article class="surface-card group flex h-full flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_60px_-24px_rgba(20,60,35,0.35)]">
    <div class="relative flex h-64 items-center justify-center overflow-hidden bg-gradient-to-br from-kelor-50 via-white to-amber-50/70 p-5">
        <div class="pointer-events-none absolute -left-10 -top-10 h-28 w-28 rounded-full bg-kelor-200/40 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-12 -right-8 h-32 w-32 rounded-full bg-amber-200/40 blur-2xl"></div>

        <div class="absolute left-4 top-4 z-10 flex flex-col items-start gap-2">
            @if ($product->badge)
                <span class="{{ in_array($product->badge, ['Terlaris', 'Favorit Keluarga', 'Hemat'], true) ? 'badge-gold' : 'badge-soft' }}">
                    {{ $product->badge }}
                </span>
            @endif
            @if ($product->is_featured)
                <span class="badge-soft bg-white/90">Unggulan</span>
            @endif
        </div>

        @if ($product->category)
            <span class="absolute right-4 top-4 z-10 rounded-full bg-white/85 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-emerald-700 backdrop-blur">
                {{ $product->category->name }}
            </span>
        @endif

        <div class="relative z-[1] transition duration-500 group-hover:scale-[1.04] group-hover:-rotate-1">
            @include('components.product-media', [
                'path' => $product->image,
                'shape' => $product->image_shape,
                'alt' => 'Foto produk '.$product->name,
                'width' => $product->image_width,
                'height' => $product->image_height,
            ])
        </div>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold text-emerald-700/80">
            @if ($product->weight)
                <span>{{ $product->weight }}</span>
            @endif
            @if ($product->weight && $product->variant)
                <span class="text-emerald-900/20">•</span>
            @endif
            @if ($product->variant)
                <span>{{ $product->variant }}</span>
            @endif
        </div>

        <h3 class="mt-2 font-display text-xl leading-snug text-emerald-950">
            <a href="{{ route('products.show', $product->slug) }}" class="transition hover:text-accent">{{ $product->name }}</a>
        </h3>
        <p class="mt-2 line-clamp-2 text-sm leading-6 text-emerald-900/60">{{ $product->short_description }}</p>

        <div class="mt-auto pt-5">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <p class="font-display text-2xl text-emerald-950">{{ rupiah($product->price) }}</p>
                    @if ($product->weight)
                        <p class="text-xs text-emerald-900/50">per {{ $product->weight }}</p>
                    @endif
                </div>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Siap pesan
                </span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2">
                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline px-3 py-2.5 text-xs">
                    Detail Produk
                </a>
                <a href="{{ product_wa_link($product) }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent px-3 py-2.5 text-xs">
                    @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-4 w-4'])
                    Pesan
                </a>
            </div>
        </div>
    </div>
</article>
