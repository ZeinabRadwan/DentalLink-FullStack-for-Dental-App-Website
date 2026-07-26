<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HomeHeroSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeHeroController extends BaseAdminController
{
    protected function heroImagePath(): string
    {
        return public_path('images/home-hero');
    }

    public function edit(): View
    {
        $hero = HomeHeroSetting::current();

        return $this->view('home-hero.edit', [
            'hero' => $hero,
            'title' => 'Home hero',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $hero = HomeHeroSetting::current();

        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'primary_cta_text' => ['nullable', 'string', 'max:100'],
            'primary_cta_url' => ['nullable', 'string', 'max:500'],
            'secondary_cta_text' => ['nullable', 'string', 'max:100'],
            'secondary_cta_url' => ['nullable', 'string', 'max:500'],
            'use_banner_as_background' => ['nullable', 'boolean'],
            'show_stats' => ['nullable', 'boolean'],
            'stat1_value' => ['nullable', 'string', 'max:40'],
            'stat1_label' => ['nullable', 'string', 'max:80'],
            'stat2_value' => ['nullable', 'string', 'max:40'],
            'stat2_label' => ['nullable', 'string', 'max:80'],
            'stat3_value' => ['nullable', 'string', 'max:40'],
            'stat3_label' => ['nullable', 'string', 'max:80'],
            'stat4_value' => ['nullable', 'string', 'max:40'],
            'stat4_label' => ['nullable', 'string', 'max:80'],
            'background_image' => ['nullable', 'image', 'max:5120'],
            'remove_background_image' => ['nullable', 'boolean'],
            'side_image' => ['nullable', 'image', 'max:5120'],
            'remove_side_image' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['use_banner_as_background'] = $request->boolean('use_banner_as_background');
        $validated['show_stats'] = $request->boolean('show_stats');

        if ($request->boolean('remove_background_image') && $hero->background_image) {
            $path = public_path($hero->background_image);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['background_image'] = null;
        } elseif ($request->hasFile('background_image')) {
            $dir = $this->heroImagePath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($hero->background_image) {
                $old = public_path($hero->background_image);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('background_image')->getClientOriginalName());
            $request->file('background_image')->move($dir, $filename);
            $validated['background_image'] = 'images/home-hero/'.$filename;
        } else {
            unset($validated['background_image']);
        }

        if ($request->boolean('remove_side_image') && $hero->side_image) {
            $path = public_path($hero->side_image);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['side_image'] = null;
        } elseif ($request->hasFile('side_image')) {
            $dir = $this->heroImagePath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($hero->side_image) {
                $old = public_path($hero->side_image);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_side_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('side_image')->getClientOriginalName());
            $request->file('side_image')->move($dir, $filename);
            $validated['side_image'] = 'images/home-hero/'.$filename;
        } else {
            unset($validated['side_image']);
        }

        unset($validated['remove_background_image'], $validated['remove_side_image']);

        $hero->update($validated);

        return redirect()->route('admin.home-hero.edit')->with('status', 'Home hero section saved.');
    }
}
