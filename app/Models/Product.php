<?php

namespace App\Models;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

#[Fillable([
    'category_id', 'name', 'slug', 'short_description', 'description', 'composition',
    'serving_suggestion', 'nutrition_info', 'price', 'weight', 'variant', 'image',
    'image_width', 'image_height', 'image_shape', 'badge', 'gallery', 'is_featured',
    'is_active', 'sort_order',
])]
class Product extends Model
{
    public const SHAPES = [
        'circle' => 'Bundar (stiker 1:1)',
        'square' => 'Kotak (1:1)',
        'portrait' => 'Portrait (3:4)',
        'landscape' => 'Landscape (4:3)',
        'auto' => 'Rasio asli gambar',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            $base = Str::slug($product->slug ?: $product->name);
            $slug = $base;
            $counter = 2;

            while (static::query()->where('slug', $slug)->whereKeyNot($product->getKey())->exists()) {
                $slug = $base.'-'.$counter++;
            }

            $product->slug = $slug;
        });
    }

    /**
     * @return Collection<int, self>
     */
    public static function cached(): Collection
    {
        return Cache::rememberForever(
            SiteCache::PRODUCTS,
            fn () => static::query()->active()->with('category')->ordered()->get(),
        );
    }

    public function waMessage(): string
    {
        $variant = $this->variant ? ' - '.$this->variant : '';
        $weight = $this->weight ? ' ('.$this->weight.')' : '';

        return 'Halo Kelor Tabur Madina, saya ingin memesan '.$this->name.$variant.$weight.'. Apakah stoknya tersedia?';
    }
}
