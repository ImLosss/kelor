<?php

namespace App\Models;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'brand_name', 'tagline', 'short_description', 'logo_path', 'favicon_path', 'og_image_path',
    'whatsapp_number', 'whatsapp_message', 'phone', 'email', 'address', 'operational_hours',
    'instagram_url', 'facebook_url', 'shopee_url', 'tokopedia_url', 'tiktok_url', 'map_embed',
    'accent_color', 'meta_title', 'meta_description', 'copyright_text',
])]
class SiteSetting extends Model
{
    public static function current(): ?self
    {
        return Cache::rememberForever(SiteCache::SETTINGS, fn () => static::query()->first());
    }

    public function brand(): string
    {
        return $this->brand_name ?: 'Kelor Tabur Madina';
    }
}
