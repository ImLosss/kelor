<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->seed();
});

test('homepage renders seeded company profile content', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kelor Tabur Madina')
        ->assertSee('Nutrisi Super dalam Kemasan Praktis')
        ->assertSee('Katalog Produk')
        ->assertSee('Kelor Tabur Madina 25 gr')
        ->assertSee('Keunggulan yang Bisa Anda Rasakan')
        ->assertSee('Pertanyaan yang Sering Diajukan');
});

test('product detail page renders and shows its shape media', function () {
    $product = Product::query()->where('slug', 'kelor-tabur-madina-25-gr')->firstOrFail();

    $this->get(route('products.show', $product->slug))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee('Saran Penyajian')
        ->assertSee('Informasi Gizi')
        ->assertSee('rounded-full');
});

test('sitemap is valid xml containing seeded products', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('urlset')
        ->assertSee('kelor-tabur-madina-25-gr');
});

test('inactive products are not publicly accessible', function () {
    $product = Product::query()->firstOrFail();
    $product->update(['is_active' => false]);

    $this->get(route('products.show', $product->slug))->assertNotFound();
});
