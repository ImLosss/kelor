<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certification;
use App\Models\ContentItem;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Produk', 'value' => Product::count(), 'icon' => 'leaf', 'route' => route('admin.products.index')],
                ['label' => 'Kategori', 'value' => Category::count(), 'icon' => 'grid', 'route' => route('admin.categories.index')],
                ['label' => 'Testimoni', 'value' => Testimonial::count(), 'icon' => 'chat', 'route' => route('admin.testimonials.index')],
                ['label' => 'FAQ', 'value' => Faq::count(), 'icon' => 'question', 'route' => route('admin.faqs.index')],
                ['label' => 'Sertifikasi', 'value' => Certification::count(), 'icon' => 'shield', 'route' => route('admin.certifications.index')],
                ['label' => 'Konten Beranda', 'value' => ContentItem::count(), 'icon' => 'sparkles', 'route' => route('admin.content.index', 'advantages')],
            ],
            'latestProducts' => Product::with('category')->latest()->take(5)->get(),
        ]);
    }
}
