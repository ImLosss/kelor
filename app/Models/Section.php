<?php

namespace App\Models;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'key', 'eyebrow', 'title', 'subtitle', 'body', 'image', 'image_width', 'image_height',
    'button_text', 'button_url', 'is_active', 'sort_order',
])]
class Section extends Model
{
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

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return Collection<string, self>
     */
    public static function cached(): Collection
    {
        return Cache::rememberForever(
            SiteCache::SECTIONS,
            fn () => static::query()->active()->ordered()->get()->keyBy('key'),
        );
    }
}
