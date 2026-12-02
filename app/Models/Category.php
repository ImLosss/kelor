<?php

namespace App\Models;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug', 'description', 'sort_order', 'is_active'])]
class Category extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            $base = Str::slug($category->slug ?: $category->name);
            $slug = $base;
            $counter = 2;

            while (static::query()->where('slug', $slug)->whereKeyNot($category->getKey())->exists()) {
                $slug = $base.'-'.$counter++;
            }

            $category->slug = $slug;
        });
    }

    /**
     * @return Collection<int, self>
     */
    public static function cached(): Collection
    {
        return Cache::rememberForever(
            SiteCache::CATEGORIES,
            fn () => static::query()->active()->ordered()->get(),
        );
    }
}
