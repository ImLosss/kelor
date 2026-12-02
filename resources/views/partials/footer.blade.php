@php
    $settings = $settings ?? \App\Models\SiteSetting::current();
    $brand = $settings?->brand_name ?: 'Kelor Tabur Madina';
    $socials = collect([
        ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => wa_link()],
        ['name' => 'Instagram', 'icon' => 'instagram', 'url' => $settings?->instagram_url],
        ['name' => 'Facebook', 'icon' => 'facebook', 'url' => $settings?->facebook_url],
        ['name' => 'Shopee', 'icon' => 'bag', 'url' => $settings?->shopee_url],
        ['name' => 'Tokopedia', 'icon' => 'bag', 'url' => $settings?->tokopedia_url],
        ['name' => 'TikTok', 'icon' => 'tiktok', 'url' => $settings?->tiktok_url],
    ])->filter(fn ($social) => filled($social['url']));
@endphp

<footer id="kontak" class="mt-20 border-t border-emerald-900/10 bg-emerald-950 text-emerald-50">
    @if ($settings?->map_embed)
        <div class="border-b border-white/10">
            <div class="container-page py-8">
                <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 [&_iframe]:h-72 [&_iframe]:w-full [&_iframe]:border-0">
                    {!! $settings->map_embed !!}
                </div>
            </div>
        </div>
    @endif

    <div class="container-page grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-4">
            <div class="inline-flex rounded-2xl bg-white/95 p-3 shadow-lg">
                <img src="{{ site_logo() }}" alt="Logo {{ $brand }}" width="190" height="134" class="h-14 w-auto max-w-[190px] object-contain" loading="lazy" decoding="async">
            </div>
            <p class="text-sm leading-6 text-emerald-100/70">{{ $settings?->short_description ?: 'Nutrisi alami dari daun kelor untuk keluarga sehat.' }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($socials as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-emerald-50 transition hover:bg-amber-400 hover:text-emerald-950" aria-label="{{ $social['name'] }}">
                        @include('components.icon', ['name' => $social['icon'], 'class' => 'h-5 w-5'])
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <h3 class="font-display text-xl text-white">Jelajahi</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-emerald-100/70">
                <li><a href="#tentang" class="transition hover:text-amber-300">Tentang KeTaMa</a></li>
                <li><a href="#keunggulan" class="transition hover:text-amber-300">Keunggulan Produk</a></li>
                <li><a href="#katalog" class="transition hover:text-amber-300">Katalog Produk</a></li>
                <li><a href="#cara-saji" class="transition hover:text-amber-300">Cara Penyajian</a></li>
                <li><a href="#faq" class="transition hover:text-amber-300">Pertanyaan Umum</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-xl text-white">Hubungi Kami</h3>
            <ul class="mt-4 space-y-3 text-sm text-emerald-100/70">
                @if ($settings?->address)
                    <li class="flex gap-3"><span class="mt-0.5 text-amber-300">@include('components.icon', ['name' => 'map-pin', 'class' => 'h-4 w-4'])</span><span>{{ $settings->address }}</span></li>
                @endif
                @if ($settings?->phone)
                    <li class="flex gap-3"><span class="mt-0.5 text-amber-300">@include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])</span><a href="tel:{{ preg_replace('/\D+/', '', $settings->phone) }}" class="hover:text-amber-300">{{ $settings->phone }}</a></li>
                @endif
                @if ($settings?->email)
                    <li class="flex gap-3"><span class="mt-0.5 text-amber-300">@include('components.icon', ['name' => 'mail', 'class' => 'h-4 w-4'])</span><a href="mailto:{{ $settings->email }}" class="break-all hover:text-amber-300">{{ $settings->email }}</a></li>
                @endif
                @if ($settings?->operational_hours)
                    <li class="flex gap-3"><span class="mt-0.5 text-amber-300">@include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])</span><span>{{ $settings->operational_hours }}</span></li>
                @endif
            </ul>
        </div>

        <div>
            <h3 class="font-display text-xl text-white">Pesan Langsung</h3>
            <p class="mt-4 text-sm leading-6 text-emerald-100/70">Konsultasikan kebutuhan Anda atau pesan produk langsung melalui WhatsApp. Kami akan membantu memilih ukuran yang paling sesuai.</p>
            <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold mt-5 w-full">
                @include('components.icon', ['name' => 'whatsapp', 'class' => 'h-4 w-4'])
                Chat WhatsApp
            </a>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-3 py-6 text-xs text-emerald-100/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $settings?->copyright_text ?: $brand.'. Semua hak dilindungi.' }}</p>
            <p>Dibuat dengan bahan alami dan hati yang hangat.</p>
        </div>
    </div>
</footer>
