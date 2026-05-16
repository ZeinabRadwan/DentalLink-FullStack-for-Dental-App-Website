<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class PartnerController extends BaseAdminController
{
    protected function partnerLogoPath(): string
    {
        return public_path('images/partners');
    }

    public function index(): View
    {
        $partners = Partner::ordered()->get();

        return $this->view('partners.index', compact('partners'));
    }

    public function create(): View
    {
        return $this->view('partners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['required', 'image', 'max:2048'],
            'url' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $dir = $this->partnerLogoPath();
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $name = $request->file('logo')->getClientOriginalName();
        $name = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
        $request->file('logo')->move($dir, $name);
        $validated['logo'] = 'images/partners/'.$name;
        $validated['sort_order'] = (int) Partner::max('sort_order') + 1;

        Partner::create($validated);

        return redirect()->route('admin.partners.index')->with('status', 'Partner created.');
    }

    public function edit(Partner $partner): View
    {
        return $this->view('partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'url' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($request->hasFile('logo')) {
            $dir = $this->partnerLogoPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $name = $request->file('logo')->getClientOriginalName();
            $name = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
            $request->file('logo')->move($dir, $name);
            $validated['logo'] = 'images/partners/'.$name;
        } else {
            unset($validated['logo']);
        }

        $partner->update($validated);

        return redirect()->route('admin.partners.index')->with('status', 'Partner updated.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', 'Partner deleted.');
    }

    public function toggle(Partner $partner): RedirectResponse
    {
        $partner->update([
            'status' => $partner->status === Partner::STATUS_ACTIVE
                ? Partner::STATUS_INACTIVE
                : Partner::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Partner status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:partners,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            Partner::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Order saved.');
    }
}
