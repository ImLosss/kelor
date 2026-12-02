<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class SiteCache
{
    public const SETTINGS = 'ketama.settings';

    public const SECTIONS = 'ketama.sections';

    public const CATEGORIES = 'ketama.categories';

    public const PRODUCTS = 'ketama.products';

    public const TESTIMONIALS = 'ketama.testimonials';

    public const CERTIFICATIONS = 'ketama.certifications';

    public const FAQS = 'ketama.faqs';

    public const CONTENT_GROUPS = ['advantages', 'nutrition', 'steps', 'gallery'];

    public static function content(string $group): string
    {
        return 'ketama.content.'.$group;
    }

    public static function forgetAll(): void
    {
        $keys = [
            self::SETTINGS,
            self::SECTIONS,
            self::CATEGORIES,
            self::PRODUCTS,
            self::TESTIMONIALS,
            self::CERTIFICATIONS,
            self::FAQS,
        ];

        foreach (self::CONTENT_GROUPS as $group) {
            $keys[] = self::content($group);
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}
