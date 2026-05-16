<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class BannerController extends BaseAdminController
{
    protected function bannerImagePath(): string
    {
        return public_path('images/banners');
    }

    public function index(): View
    {
        $banners = Banner::ordered()->get();
        return $this->view('banners.index', compact('banners'));
    }

    public function create(): View
    {
        return $this->view('banners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:2048'],
            'link' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        $dir = $this->bannerImagePath();
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $name = $request->file('image')->getClientOriginalName();
        $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
        $request->file('image')->move($dir, $name);
        $validated['image'] = 'images/banners/' . $name;
        $validated['sort_order'] = (int) Banner::max('sort_order') + 1;
        Banner::create($validated);
        return redirect()->route('admin.banners.index')->with('status', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return $this->view('banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'link' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        if ($request->hasFile('image')) {
            $dir = $this->bannerImagePath();
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $name = $request->file('image')->getClientOriginalName();
            $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
            $request->file('image')->move($dir, $name);
            $validated['image'] = 'images/banners/' . $name;
        } else {
            unset($validated['image']);
        }
        $banner->update($validated);
        return redirect()->route('admin.banners.index')->with('status', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('status', 'Banner deleted.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner->update([
            'status' => $banner->status === Banner::STATUS_ACTIVE ? Banner::STATUS_INACTIVE : Banner::STATUS_ACTIVE,
        ]);
        return back()->with('status', 'Banner status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate(['order' => ['required', 'array'], 'order.*' => ['integer', 'exists:banners,id']]);
        foreach ($validated['order'] as $i => $id) {
            Banner::where('id', $id)->update(['sort_order' => $i]);
        }
        return back()->with('status', 'Order saved.');
    }
}
