<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class BranchController extends BaseAdminController
{
    protected function imagePath(): string
    {
        return public_path('images/branches');
    }

    public function index(): View
    {
        $branches = Branch::ordered()->get();

        return $this->view('branches.index', compact('branches'));
    }

    public function create(): View
    {
        return $this->view('branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['sort_order'] = (int) Branch::max('sort_order') + 1;
        Branch::create($validated);

        return redirect()->route('admin.branches.index')->with('status', 'Branch created.');
    }

    public function edit(Branch $branch): View
    {
        return $this->view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $validated = $this->validated($request, $branch);
        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('status', 'Branch updated.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        $branch->delete();

        return redirect()->route('admin.branches.index')->with('status', 'Branch deleted.');
    }

    public function toggle(Branch $branch): RedirectResponse
    {
        $branch->update([
            'status' => $branch->status === Branch::STATUS_ACTIVE
                ? Branch::STATUS_INACTIVE
                : Branch::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Branch status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:branches,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            Branch::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Order saved.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Branch $branch = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:80'],
            'whatsapp' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255'],
            'hours' => ['nullable', 'string', 'max:255'],
            'map_url' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', 'in:active,inactive'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_image') && $branch?->image) {
            $path = public_path($branch->image);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            $dir = $this->imagePath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($branch?->image) {
                $old = public_path($branch->image);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('image')->getClientOriginalName());
            $request->file('image')->move($dir, $filename);
            $validated['image'] = 'images/branches/'.$filename;
        } else {
            unset($validated['image']);
        }

        unset($validated['remove_image']);

        return $validated;
    }
}
