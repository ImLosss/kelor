<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CertificationController extends Controller
{
    public function index(): View
    {
        $certifications = Certification::query()->ordered()->get();

        return view('admin.certifications.index', compact('certifications'));
    }

    public function create(): View
    {
        return view('admin.certifications.form', [
            'certification' => new Certification(['is_active' => true]),
        ]);
    }

    public function store(Request $request, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request, $images);
        }

        Certification::create($data);

        return redirect()->route('admin.certifications.index')->with('status', 'Sertifikasi berhasil ditambahkan.');
    }

    public function edit(Certification $certification): View
    {
        return view('admin.certifications.form', compact('certification'));
    }

    public function update(Request $request, Certification $certification, ImageService $images): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request, $images);
            $images->delete($certification->image);
        }

        $certification->update($data);

        return redirect()->route('admin.certifications.index')->with('status', 'Sertifikasi berhasil diperbarui.');
    }

    public function destroy(Certification $certification, ImageService $images): RedirectResponse
    {
        $images->delete($certification->image);
        $certification->delete();

        return redirect()->route('admin.certifications.index')->with('status', 'Sertifikasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'number' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function storeImage(Request $request, ImageService $images): string
    {
        try {
            return $images->storeWebp($request->file('image'), 'certifications', 800, 800)['path'];
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['image' => $exception->getMessage()]);
        }
    }
}
