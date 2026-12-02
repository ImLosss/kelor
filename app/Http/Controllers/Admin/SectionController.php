<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class SectionController extends Controller
{
    public function index(): View
    {
        $sections = Section::query()->ordered()->get();

        return view('admin.sections.index', compact('sections'));
    }

    public function edit(Section $section): View
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section, ImageService $images): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        unset($data['image']);

        try {
            if ($request->hasFile('image')) {
                $stored = $images->storeWebp($request->file('image'), 'sections', 1800, 1800);
                $images->delete($section->image);
                $data['image'] = $stored['path'];
                $data['image_width'] = $stored['width'];
                $data['image_height'] = $stored['height'];
            }
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['image' => $exception->getMessage()]);
        }

        $data['is_active'] = $request->boolean('is_active');
        $section->update($data);

        return redirect()->route('admin.sections.index')->with('status', 'Konten section berhasil diperbarui.');
    }
}
