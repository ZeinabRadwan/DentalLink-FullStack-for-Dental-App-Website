<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HeaderNavLink;
use App\Models\HeaderSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HeaderController extends BaseAdminController
{
    protected function logoPath(): string
    {
        return public_path('images/header');
    }

    /**
     * Default storefront nav links for an empty header.
     *
     * @return list<array{label: string, url: string, route_is: ?string, sort_order: int}>
     */
    public static function defaultLinks(): array
    {
        return [
            ['label' => 'Home', 'url' => '/', 'route_is' => 'home', 'sort_order' => 0],
            ['label' => 'Products', 'url' => '/products', 'route_is' => 'products.*', 'sort_order' => 1],
            ['label' => 'Brands', 'url' => '/partners', 'route_is' => 'partners.*', 'sort_order' => 2],
            ['label' => 'Offers', 'url' => '/offers', 'route_is' => 'offers.*', 'sort_order' => 3],
            ['label' => 'Events', 'url' => '/#events', 'route_is' => null, 'sort_order' => 4],
            ['label' => 'Reviews', 'url' => '/#reviews', 'route_is' => null, 'sort_order' => 5],
            ['label' => 'About Us', 'url' => '/#why-dental-link', 'route_is' => null, 'sort_order' => 6],
        ];
    }

    public function edit(): View
    {
        $header = HeaderSetting::current();
        $links = HeaderNavLink::ordered()->get();

        // Only seed when empty — do not auto-wipe or replace an existing short set
        // (e.g. previous Home/Products/Offers seed with count < 5).
        if ($links->isEmpty()) {
            $this->seedDefaultLinks();
            $links = HeaderNavLink::ordered()->get();
        }

        return $this->view('header.edit', compact('header', 'links'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $header = HeaderSetting::current();

        $validated = $request->validate([
            'show_search' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $validated['show_search'] = $request->boolean('show_search');

        if ($request->boolean('remove_logo') && $header->logo) {
            $path = public_path($header->logo);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['logo'] = null;
        } elseif ($request->hasFile('logo')) {
            $dir = $this->logoPath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($header->logo) {
                $old = public_path($header->logo);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('logo')->getClientOriginalName());
            $request->file('logo')->move($dir, $filename);
            $validated['logo'] = 'images/header/'.$filename;
        } else {
            unset($validated['logo']);
        }

        unset($validated['remove_logo']);
        $header->update($validated);

        return redirect()->route('admin.header.edit')->with('status', 'Header settings saved.');
    }

    public function storeLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:500'],
            'route_is' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['sort_order'] = (int) HeaderNavLink::max('sort_order') + 1;
        HeaderNavLink::create($validated);

        return redirect()->route('admin.header.edit')->with('status', 'Nav link added.');
    }

    public function updateLink(Request $request, HeaderNavLink $headerNavLink): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:500'],
            'route_is' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $headerNavLink->update($validated);

        return redirect()->route('admin.header.edit')->with('status', 'Nav link updated.');
    }

    public function destroyLink(HeaderNavLink $headerNavLink): RedirectResponse
    {
        $headerNavLink->delete();

        return redirect()->route('admin.header.edit')->with('status', 'Nav link deleted.');
    }

    public function toggleLink(HeaderNavLink $headerNavLink): RedirectResponse
    {
        $headerNavLink->update([
            'status' => $headerNavLink->status === HeaderNavLink::STATUS_ACTIVE
                ? HeaderNavLink::STATUS_INACTIVE
                : HeaderNavLink::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Nav link status updated.');
    }

    public function reorderLinks(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:header_nav_links,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            HeaderNavLink::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Nav link order saved.');
    }

    protected function seedDefaultLinks(): void
    {
        foreach (static::defaultLinks() as $link) {
            HeaderNavLink::create([
                ...$link,
                'status' => HeaderNavLink::STATUS_ACTIVE,
            ]);
        }
    }
}
