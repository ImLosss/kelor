<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::query()->firstOrNew([], [
            'brand_name' => 'Kelor Tabur Madina',
            'accent_color' => '#059669',
        ]);

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request, ImageService $images): RedirectResponse
    {
        $settings = SiteSetting::query()->firstOrNew([]);

        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:600'],
            'whatsapp_number' => ['nullable', 'string', 'max:32'],
            'whatsapp_message' => ['nullable', 'string', 'max:600'],
            'phone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:500'],
            'operational_hours' => ['nullable', 'string', 'max:160'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'shopee_url' => ['nullable', 'url', 'max:255'],
            'tokopedia_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'map_embed' => ['nullable', 'string', 'max:3000'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'copyright_text' => ['nullable', 'string', 'max:180'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['logo'], $data['favicon'], $data['og_image']);

        try {
            if ($request->hasFile('logo')) {
                $stored = $images->storeWebp($request->file('logo'), 'branding', 1000, 1000);
                $images->delete($settings->logo_path);
                $data['logo_path'] = $stored['path'];
            }

            if ($request->hasFile('favicon')) {
                $stored = $images->storeFavicon($request->file('favicon'));
                $images->delete($settings->favicon_path);
                $data['favicon_path'] = $stored['path'];
            }

            if ($request->hasFile('og_image')) {
                $stored = $images->storeWebp($request->file('og_image'), 'seo', 1200, 630);
                $images->delete($settings->og_image_path);
                $data['og_image_path'] = $stored['path'];
            }
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['logo' => $exception->getMessage()]);
        }

        $settings->fill($data)->save();

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan website berhasil disimpan.');
    }
}
