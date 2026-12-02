<?php

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): string
    {
        if (blank($path)) {
            return $fallback ? asset($fallback) : '';
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        if (Str::startsWith($path, 'assets/')) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('site_logo')) {
    function site_logo(): string
    {
        return media_url(SiteSetting::current()?->logo_path, 'assets/legacy/real-logo.webp');
    }
}

if (! function_exists('site_favicon')) {
    function site_favicon(): string
    {
        return media_url(SiteSetting::current()?->favicon_path, 'assets/legacy/favicon.png');
    }
}

if (! function_exists('normalize_wa_number')) {
    function normalize_wa_number(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $message = null): string
    {
        $settings = SiteSetting::current();
        $number = normalize_wa_number($settings?->whatsapp_number);

        if ($number === '') {
            return '#';
        }

        $message = $message ?: ($settings?->whatsapp_message ?: 'Halo, saya ingin bertanya tentang produk Kelor Tabur Madina.');

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}

if (! function_exists('product_wa_link')) {
    function product_wa_link(Product $product): string
    {
        $variant = $product->variant ? ' - '.$product->variant : '';
        $weight = $product->weight ? ' ('.$product->weight.')' : '';
        $message = 'Halo Kelor Tabur Madina, saya ingin memesan '.$product->name.$variant.$weight.'. Apakah stoknya tersedia?';

        return wa_link($message);
    }
}

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return 'Hubungi kami';
        }

        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
