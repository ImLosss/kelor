<?php

namespace App\Models;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'group', 'title', 'subtitle', 'value', 'description', 'icon', 'image', 'image_width',
    'image_height', 'is_active', 'sort_order',
])]
class ContentItem extends Model
{
    public const GROUPS = [
        'advantages' => 'Keunggulan Produk',
        'nutrition' => 'Fakta Nutrisi',
        'steps' => 'Cara Penyajian',
        'gallery' => 'Galeri Inspirasi Menu',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return Collection<int, self>
     */
    public static function cached(string $group): Collection
    {
        return Cache::rememberForever(
            SiteCache::content($group),
            fn () => static::query()->group($group)->active()->ordered()->get(),
        );
    }
}
