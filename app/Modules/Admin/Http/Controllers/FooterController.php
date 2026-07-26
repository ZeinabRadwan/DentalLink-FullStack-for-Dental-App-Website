<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\FooterLink;
use App\Models\FooterSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FooterController extends BaseAdminController
{
    public function edit(): View
    {
        $settings = FooterSetting::current();
        $supportLinks = FooterLink::section(FooterLink::SECTION_SUPPORT)->ordered()->get();
        $exploreLinks = FooterLink::section(FooterLink::SECTION_EXPLORE)->ordered()->get();
        $socialLinks = FooterLink::section(FooterLink::SECTION_SOCIAL)->ordered()->get();

        return $this->view('footer.edit', compact(
            'settings',
            'supportLinks',
            'exploreLinks',
            'socialLinks',
        ));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tagline' => ['nullable', 'string', 'max:255'],
            'quote' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'newsletter_enabled' => ['nullable', 'boolean'],
            'newsletter_placeholder' => ['nullable', 'string', 'max:100'],
            'subscribe_button_text' => ['nullable', 'string', 'max:50'],
            'terms_url' => ['nullable', 'string', 'max:500'],
            'privacy_url' => ['nullable', 'string', 'max:500'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['newsletter_enabled'] = $request->boolean('newsletter_enabled');

        FooterSetting::current()->update($validated);

        return redirect()->route('admin.footer.edit')->with('status', 'Footer settings saved.');
    }

    public function createLink(Request $request): View
    {
        $section = $request->query('section', FooterLink::SECTION_SUPPORT);
        if (! array_key_exists($section, FooterLink::sectionLabels())) {
            $section = FooterLink::SECTION_SUPPORT;
        }

        return $this->view('footer.link-form', [
            'link' => new FooterLink(['section' => $section, 'status' => FooterLink::STATUS_ACTIVE]),
            'section' => $section,
        ]);
    }

    public function storeLink(Request $request): RedirectResponse
    {
        $validated = $this->validateLink($request);
        $validated['sort_order'] = (int) FooterLink::section($validated['section'])->max('sort_order') + 1;
        $validated['is_highlight'] = $request->boolean('is_highlight');

        FooterLink::create($validated);

        return redirect()->route('admin.footer.edit')->with('status', 'Footer link added.');
    }

    public function editLink(FooterLink $footerLink): View
    {
        return $this->view('footer.link-form', [
            'link' => $footerLink,
            'section' => $footerLink->section,
        ]);
    }

    public function updateLink(Request $request, FooterLink $footerLink): RedirectResponse
    {
        $validated = $this->validateLink($request, $footerLink);
        $validated['is_highlight'] = $request->boolean('is_highlight');

        $footerLink->update($validated);

        return redirect()->route('admin.footer.edit')->with('status', 'Footer link updated.');
    }

    public function destroyLink(FooterLink $footerLink): RedirectResponse
    {
        $footerLink->delete();

        return redirect()->route('admin.footer.edit')->with('status', 'Footer link deleted.');
    }

    public function toggleLink(FooterLink $footerLink): RedirectResponse
    {
        $footerLink->update([
            'status' => $footerLink->status === FooterLink::STATUS_ACTIVE
                ? FooterLink::STATUS_INACTIVE
                : FooterLink::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Link status updated.');
    }

    public function reorderLinks(Request $request): RedirectResponse
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:footer_links,id'],
        ]);

        foreach ($request->input('order') as $i => $id) {
            FooterLink::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Link order saved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLink(Request $request, ?FooterLink $link = null): array
    {
        $section = $request->input('section', $link?->section);

        $rules = [
            'section' => ['required', 'string', 'in:support,explore,social'],
            'label' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ];

        if ($section === FooterLink::SECTION_SOCIAL) {
            $rules['platform'] = ['required', 'string', 'in:linkedin,instagram,facebook,x'];
        } else {
            $rules['platform'] = ['nullable', 'string', 'max:30'];
        }

        return $request->validate($rules);
    }
}
