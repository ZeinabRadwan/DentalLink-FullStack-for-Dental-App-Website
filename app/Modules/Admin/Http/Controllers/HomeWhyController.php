<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HomeWhyItem;
use App\Models\HomeWhySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeWhyController extends BaseAdminController
{
    protected function iconPath(): string
    {
        return public_path('images/home-why');
    }

    public function edit(): View
    {
        $why = HomeWhySetting::current();
        $items = HomeWhyItem::ordered()->get();

        return $this->view('home-why.edit', compact('why', 'items'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $why = HomeWhySetting::current();

        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'side_image' => ['nullable', 'image', 'max:5120'],
            'remove_side_image' => ['nullable', 'boolean'],
            'mission_title' => ['nullable', 'string', 'max:255'],
            'mission_body' => ['nullable', 'string', 'max:5000'],
            'vision_title' => ['nullable', 'string', 'max:255'],
            'vision_body' => ['nullable', 'string', 'max:5000'],
            'impact_stat1_value' => ['nullable', 'string', 'max:40'],
            'impact_stat1_label' => ['nullable', 'string', 'max:80'],
            'impact_stat2_value' => ['nullable', 'string', 'max:40'],
            'impact_stat2_label' => ['nullable', 'string', 'max:80'],
            'impact_stat3_value' => ['nullable', 'string', 'max:40'],
            'impact_stat3_label' => ['nullable', 'string', 'max:80'],
            'impact_stat4_value' => ['nullable', 'string', 'max:40'],
            'impact_stat4_label' => ['nullable', 'string', 'max:80'],
            'impact_stat5_value' => ['nullable', 'string', 'max:40'],
            'impact_stat5_label' => ['nullable', 'string', 'max:80'],
            'impact_stat6_value' => ['nullable', 'string', 'max:40'],
            'impact_stat6_label' => ['nullable', 'string', 'max:80'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_side_image') && $why->side_image) {
            $path = public_path($why->side_image);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['side_image'] = null;
        } elseif ($request->hasFile('side_image')) {
            $dir = $this->iconPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($why->side_image) {
                $old = public_path($why->side_image);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_side_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('side_image')->getClientOriginalName());
            $request->file('side_image')->move($dir, $filename);
            $validated['side_image'] = 'images/home-why/'.$filename;
        } else {
            unset($validated['side_image']);
        }

        unset($validated['remove_side_image']);
        $why->update($validated);

        return redirect()->route('admin.home-why.edit')->with('status', 'Why Dental Link section saved.');
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($request->hasFile('icon')) {
            $dir = $this->iconPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('icon')->getClientOriginalName());
            $request->file('icon')->move($dir, $filename);
            $validated['icon'] = 'images/home-why/'.$filename;
        } else {
            unset($validated['icon']);
        }

        $validated['sort_order'] = (int) HomeWhyItem::max('sort_order') + 1;
        HomeWhyItem::create($validated);

        return redirect()->route('admin.home-why.edit')->with('status', 'Feature item added.');
    }

    public function updateItem(Request $request, HomeWhyItem $homeWhyItem): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
            'remove_icon' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_icon') && $homeWhyItem->icon) {
            $path = public_path($homeWhyItem->icon);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['icon'] = null;
        } elseif ($request->hasFile('icon')) {
            $dir = $this->iconPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($homeWhyItem->icon) {
                $old = public_path($homeWhyItem->icon);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('icon')->getClientOriginalName());
            $request->file('icon')->move($dir, $filename);
            $validated['icon'] = 'images/home-why/'.$filename;
        } else {
            unset($validated['icon']);
        }

        unset($validated['remove_icon']);
        $homeWhyItem->update($validated);

        return redirect()->route('admin.home-why.edit')->with('status', 'Feature item updated.');
    }

    public function destroyItem(HomeWhyItem $homeWhyItem): RedirectResponse
    {
        $homeWhyItem->delete();

        return redirect()->route('admin.home-why.edit')->with('status', 'Feature item deleted.');
    }

    public function toggleItem(HomeWhyItem $homeWhyItem): RedirectResponse
    {
        $homeWhyItem->update([
            'status' => $homeWhyItem->status === HomeWhyItem::STATUS_ACTIVE
                ? HomeWhyItem::STATUS_INACTIVE
                : HomeWhyItem::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Feature item status updated.');
    }

    public function reorderItems(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:home_why_items,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            HomeWhyItem::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Order saved.');
    }
}
