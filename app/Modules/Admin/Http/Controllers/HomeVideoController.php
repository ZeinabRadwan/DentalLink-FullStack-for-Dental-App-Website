<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HomeVideoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeVideoController extends BaseAdminController
{
    protected function thumbPath(): string
    {
        return public_path('images/home-video');
    }

    public function edit(): View
    {
        $video = HomeVideoSetting::current();

        return $this->view('home-video.edit', [
            'video' => $video,
            'title' => 'Home video',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $video = HomeVideoSetting::current();

        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'video_url' => ['nullable', 'string', 'max:1000'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'remove_thumbnail' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_thumbnail') && $video->thumbnail) {
            $path = public_path($video->thumbnail);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['thumbnail'] = null;
        } elseif ($request->hasFile('thumbnail')) {
            $dir = $this->thumbPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($video->thumbnail) {
                $old = public_path($video->thumbnail);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('thumbnail')->getClientOriginalName());
            $request->file('thumbnail')->move($dir, $filename);
            $validated['thumbnail'] = 'images/home-video/'.$filename;
        } else {
            unset($validated['thumbnail']);
        }

        unset($validated['remove_thumbnail']);
        $video->update($validated);

        return redirect()->route('admin.home-video.edit')->with('status', 'Home video section saved.');
    }
}
