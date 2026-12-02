<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(DatabaseTransactions::class);

function adminUser(): User
{
    return User::query()->where('email', 'admin@kelortabur.com')->firstOrFail();
}

test('guests are redirected from the admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('admin can log in with seeded credentials', function () {
    $this->seed();

    $this->post(route('admin.login.store'), [
        'email' => 'admin@kelortabur.com',
        'password' => 'KelorTabur2025!',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs(adminUser());
});

test('login is rate limited after too many failed attempts', function () {
    $this->seed();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.login.store'), [
            'email' => 'admin@kelortabur.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $this->post(route('admin.login.store'), [
        'email' => 'admin@kelortabur.com',
        'password' => 'KelorTabur2025!',
    ])->assertSessionHasErrors('email');
});

test('non admin users cannot access the admin panel', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
});

test('admin pages render correctly', function () {
    $this->seed();
    $admin = adminUser();

    $routes = [
        route('admin.dashboard'),
        route('admin.settings.edit'),
        route('admin.sections.index'),
        route('admin.content.index', 'advantages'),
        route('admin.products.index'),
        route('admin.products.create'),
        route('admin.categories.index'),
        route('admin.testimonials.index'),
        route('admin.certifications.index'),
        route('admin.faqs.index'),
        route('admin.profile.edit'),
    ];

    foreach ($routes as $route) {
        $this->actingAs($admin)->get($route)->assertOk();
    }
});

test('admin can create a product and image is converted to webp', function () {
    Storage::fake('public');
    $this->seed();
    $admin = adminUser();
    $category = Category::query()->firstOrFail();

    $response = $this->actingAs($admin)->post(route('admin.products.store'), [
        'name' => 'Produk Uji Coba',
        'category_id' => $category->id,
        'short_description' => 'Deskripsi singkat produk uji coba.',
        'price' => 15000,
        'weight' => '30 gr',
        'variant' => 'Original',
        'image_shape' => 'circle',
        'image' => UploadedFile::fake()->image('produk.jpg', 900, 900),
        'is_active' => '1',
        'is_featured' => '1',
        'sort_order' => 9,
    ]);

    $response->assertRedirect(route('admin.products.index'));

    $product = Product::query()->where('name', 'Produk Uji Coba')->firstOrFail();

    expect($product->image)->toEndWith('.webp')
        ->and($product->image_shape)->toBe('circle')
        ->and($product->image_width)->toBe(900);

    Storage::disk('public')->assertExists($product->image);
});

test('product validation rejects unsupported image shapes', function () {
    $this->seed();

    $this->actingAs(adminUser())->post(route('admin.products.store'), [
        'name' => 'Produk Salah Bentuk',
        'image_shape' => 'bulat',
        'is_active' => '1',
    ])->assertSessionHasErrors('image_shape');
});

test('admin can update site settings', function () {
    $this->seed();

    $this->actingAs(adminUser())->put(route('admin.settings.update'), [
        'brand_name' => 'Kelor Tabur Madina Baru',
        'whatsapp_number' => '6281234567890',
        'accent_color' => '#0f766e',
        'meta_title' => 'Judul SEO Baru',
    ])->assertRedirect(route('admin.settings.edit'));

    $this->assertDatabaseHas('site_settings', [
        'brand_name' => 'Kelor Tabur Madina Baru',
        'accent_color' => '#0f766e',
    ]);
});
