<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()->ordered()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['rating' => 5, 'is_active' => true]),
        ]);
    }

    public function store(Request $request, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeAvatar($request, $images);
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeAvatar($request, $images);
            $images->delete($testimonial->avatar);
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial, ImageService $images): RedirectResponse
    {
        $images->delete($testimonial->avatar);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'content' => ['required', 'string', 'max:1500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        unset($data['avatar']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function storeAvatar(Request $request, ImageService $images): string
    {
        try {
            return $images->storeWebp($request->file('avatar'), 'testimonials', 400, 400)['path'];
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['avatar' => $exception->getMessage()]);
        }
    }
}
