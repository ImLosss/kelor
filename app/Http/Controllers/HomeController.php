<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certification;
use App\Models\ContentItem;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Section;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'settings' => $this->settings(),
            'sections' => Section::cached(),
            'categories' => Category::cached(),
            'products' => Product::cached(),
            'testimonials' => Testimonial::cached(),
            'certifications' => Certification::cached(),
            'faqs' => Faq::cached(),
            'advantages' => ContentItem::cached('advantages'),
            'nutritionFacts' => ContentItem::cached('nutrition'),
            'steps' => ContentItem::cached('steps'),
            'gallery' => ContentItem::cached('gallery'),
        ]);
    }

    public function product(string $slug): View
    {
        $product = Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('pages.product', [
            'settings' => $this->settings(),
            'product' => $product,
            'related' => Product::cached()
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->when($product->category_id, fn ($items) => $items->where('category_id', $product->category_id))
                ->take(3),
        ]);
    }

    private function settings(): SiteSetting
    {
        return SiteSetting::current() ?? new SiteSetting([
            'brand_name' => 'Kelor Tabur Madina',
            'tagline' => 'Nutrisi Super dalam Kemasan Praktis',
            'whatsapp_number' => '6282189981423',
            'accent_color' => '#059669',
        ]);
    }
}
