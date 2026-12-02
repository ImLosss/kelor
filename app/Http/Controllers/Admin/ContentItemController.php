<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ContentItemController extends Controller
{
    public function index(string $group): View
    {
        $this->ensureGroup($group);

        $items = ContentItem::query()->group($group)->ordered()->get();

        return view('admin.content.index', [
            'group' => $group,
            'groups' => ContentItem::GROUPS,
            'items' => $items,
        ]);
    }

    public function create(string $group): View
    {
        $this->ensureGroup($group);

        return view('admin.content.form', [
            'group' => $group,
            'groups' => ContentItem::GROUPS,
            'item' => new ContentItem(['group' => $group, 'is_active' => true]),
        ]);
    }

    public function store(Request $request, string $group, ImageService $images): RedirectResponse
    {
        $this->ensureGroup($group);

        $item = new ContentItem(['group' => $group]);
        $this->save($request, $item, $group, $images);

        return redirect()->route('admin.content.index', $group)->with('status', 'Konten berhasil ditambahkan.');
    }

    public function edit(ContentItem $contentItem): View
    {
        return view('admin.content.form', [
            'group' => $contentItem->group,
            'groups' => ContentItem::GROUPS,
            'item' => $contentItem,
        ]);
    }

    public function update(Request $request, ContentItem $contentItem, ImageService $images): RedirectResponse
    {
        $this->save($request, $contentItem, $contentItem->group, $images);

        return redirect()->route('admin.content.index', $contentItem->group)->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(ContentItem $contentItem, ImageService $images): RedirectResponse
    {
        $group = $contentItem->group;
        $images->delete($contentItem->image);
        $contentItem->delete();

        return redirect()->route('admin.content.index', $group)->with('status', 'Konten berhasil dihapus.');
    }

    private function save(Request $request, ContentItem $item, string $group, ImageService $images): void
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'value' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => [$group === 'gallery' && ! $item->exists ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        unset($data['image']);

        try {
            if ($request->hasFile('image')) {
                $stored = $images->storeWebp($request->file('image'), 'content', 1400, 1600);
                $images->delete($item->image);
                $data['image'] = $stored['path'];
                $data['image_width'] = $stored['width'];
                $data['image_height'] = $stored['height'];
            }
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['image' => $exception->getMessage()]);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $item->fill($data)->save();
    }

    private function ensureGroup(string $group): void
    {
        abort_unless(array_key_exists($group, ContentItem::GROUPS), 404);
    }
}
