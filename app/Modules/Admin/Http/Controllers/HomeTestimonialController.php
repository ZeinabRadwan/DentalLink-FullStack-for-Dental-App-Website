<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HomeTestimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeTestimonialController extends BaseAdminController
{
    protected function avatarPath(): string
    {
        return public_path('images/home-testimonials');
    }

    public function index(): View
    {
        $testimonials = HomeTestimonial::ordered()->get();

        return $this->view('home-testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return $this->view('home-testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['sort_order'] = (int) HomeTestimonial::max('sort_order') + 1;
        HomeTestimonial::create($validated);

        return redirect()->route('admin.home-testimonials.index')->with('status', 'Review created.');
    }

    public function edit(HomeTestimonial $homeTestimonial): View
    {
        return $this->view('home-testimonials.edit', ['testimonial' => $homeTestimonial]);
    }

    public function update(Request $request, HomeTestimonial $homeTestimonial): RedirectResponse
    {
        $validated = $this->validated($request, $homeTestimonial);
        $homeTestimonial->update($validated);

        return redirect()->route('admin.home-testimonials.index')->with('status', 'Review updated.');
    }

    public function destroy(HomeTestimonial $homeTestimonial): RedirectResponse
    {
        $homeTestimonial->delete();

        return redirect()->route('admin.home-testimonials.index')->with('status', 'Review deleted.');
    }

    public function toggle(HomeTestimonial $homeTestimonial): RedirectResponse
    {
        $homeTestimonial->update([
            'status' => $homeTestimonial->status === HomeTestimonial::STATUS_ACTIVE
                ? HomeTestimonial::STATUS_INACTIVE
                : HomeTestimonial::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Review status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:home_testimonials,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            HomeTestimonial::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Order saved.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?HomeTestimonial $testimonial = null): array
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'company_logo' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
            'remove_avatar' => ['nullable', 'boolean'],
            'remove_company_logo' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_avatar') && $testimonial?->avatar) {
            $path = public_path($testimonial->avatar);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['avatar'] = null;
        } elseif ($request->hasFile('avatar')) {
            $dir = $this->avatarPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($testimonial?->avatar) {
                $old = public_path($testimonial->avatar);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('avatar')->getClientOriginalName());
            $request->file('avatar')->move($dir, $filename);
            $validated['avatar'] = 'images/home-testimonials/'.$filename;
        } else {
            unset($validated['avatar']);
        }

        if ($request->boolean('remove_company_logo') && $testimonial?->company_logo) {
            $path = public_path($testimonial->company_logo);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['company_logo'] = null;
        } elseif ($request->hasFile('company_logo')) {
            $dir = $this->avatarPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($testimonial?->company_logo) {
                $old = public_path($testimonial->company_logo);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_logo_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('company_logo')->getClientOriginalName());
            $request->file('company_logo')->move($dir, $filename);
            $validated['company_logo'] = 'images/home-testimonials/'.$filename;
        } else {
            unset($validated['company_logo']);
        }

        unset($validated['remove_avatar'], $validated['remove_company_logo']);

        return $validated;
    }
}
