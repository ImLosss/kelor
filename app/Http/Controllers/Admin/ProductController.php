<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $products = Product::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(fn ($q) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('variant', 'like', "%{$search}%")
                    ->orWhere('weight', 'like', "%{$search}%"));
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['image_shape' => 'circle', 'is_active' => true]),
            'categories' => Category::query()->ordered()->get(),
            'shapes' => Product::SHAPES,
        ]);
    }

    public function store(ProductRequest $request, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);
        $this->storeImage($request, $data, $images);
        $data['gallery'] = $this->storeGallery($request, [], $images);

        $product = Product::create($data);

        return redirect()->route('admin.products.index')->with('status', "Produk {$product->name} berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->ordered()->get(),
            'shapes' => Product::SHAPES,
        ]);
    }

    public function update(ProductRequest $request, Product $product, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);
        $this->storeImage($request, $data, $images, $product);

        $existingGallery = $product->gallery ?? [];
        $remove = $request->input('remove_gallery', []);

        foreach ($remove as $path) {
            if (in_array($path, $existingGallery, true)) {
                $images->delete($path);
                $existingGallery = array_values(array_diff($existingGallery, [$path]));
            }
        }

        $data['gallery'] = $this->storeGallery($request, $existingGallery, $images);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Product $product, ImageService $images): RedirectResponse
    {
        $images->delete($product->image);

        foreach ($product->gallery ?? [] as $path) {
            $images->delete($path);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', "Produk {$name} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function data(ProductRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['gallery'], $data['remove_gallery']);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['badge'] = filled($data['badge'] ?? null) ? $data['badge'] : null;

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function storeImage(ProductRequest $request, array &$data, ImageService $images, ?Product $product = null): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        try {
            $stored = $images->storeWebp($request->file('image'), 'products', 1400, 1800);
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['image' => $exception->getMessage()]);
        }

        if ($product) {
            $images->delete($product->image);
        }

        $data['image'] = $stored['path'];
        $data['image_width'] = $stored['width'];
        $data['image_height'] = $stored['height'];
    }

    /**
     * @param  array<int, string>  $existing
     * @return array<int, string>|null
     */
    private function storeGallery(ProductRequest $request, array $existing, ImageService $images): ?array
    {
        $gallery = $existing;

        foreach ($request->file('gallery', []) as $file) {
            try {
                $stored = $images->storeWebp($file, 'products/gallery', 1400, 1800);
                $gallery[] = $stored['path'];
            } catch (RuntimeException $exception) {
                throw ValidationException::withMessages(['gallery' => $exception->getMessage()]);
            }
        }

        $gallery = array_values(array_unique($gallery));

        return $gallery === [] ? null : $gallery;
    }
}
