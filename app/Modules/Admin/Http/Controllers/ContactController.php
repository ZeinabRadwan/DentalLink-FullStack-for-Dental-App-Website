<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ContactController extends BaseAdminController
{
    protected function contactIconPath(): string
    {
        return public_path('images/contact-icons');
    }

    public function index(): View
    {
        $contacts = Contact::ordered()->get();
        return $this->view('contacts.index', compact('contacts'));
    }

    public function create(): View
    {
        return $this->view('contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:whatsapp,call,email,exam,support'],
            'label' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'image', 'max:512'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        if ($request->hasFile('icon')) {
            $dir = $this->contactIconPath();
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('icon')->getClientOriginalName());
            $request->file('icon')->move($dir, $name);
            $validated['icon'] = 'images/contact-icons/' . $name;
        }
        $validated['sort_order'] = (int) Contact::max('sort_order') + 1;
        Contact::create($validated);
        return redirect()->route('admin.contacts.index')->with('status', 'Contact created.');
    }

    public function edit(Contact $contact): View
    {
        return $this->view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:whatsapp,call,email,exam,support'],
            'label' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'image', 'max:512'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        if ($request->hasFile('icon')) {
            $dir = $this->contactIconPath();
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('icon')->getClientOriginalName());
            $request->file('icon')->move($dir, $name);
            $validated['icon'] = 'images/contact-icons/' . $name;
        } else {
            unset($validated['icon']);
        }
        $contact->update($validated);
        return redirect()->route('admin.contacts.index')->with('status', 'Contact updated.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('status', 'Contact deleted.');
    }

    public function toggle(Contact $contact): RedirectResponse
    {
        $contact->update([
            'status' => $contact->status === Contact::STATUS_ACTIVE ? Contact::STATUS_INACTIVE : Contact::STATUS_ACTIVE,
        ]);
        return back()->with('status', 'Contact status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate(['order' => ['required', 'array'], 'order.*' => ['integer', 'exists:contacts,id']]);
        foreach ($validated['order'] as $i => $id) {
            Contact::where('id', $id)->update(['sort_order' => $i]);
        }
        return back()->with('status', 'Order saved.');
    }
}
