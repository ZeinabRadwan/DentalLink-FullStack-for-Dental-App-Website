<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\HomeEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeEventController extends BaseAdminController
{
    protected function imagePath(): string
    {
        return public_path('images/home-events');
    }

    public function index(): View
    {
        $events = HomeEvent::ordered()->get();

        return $this->view('home-events.index', compact('events'));
    }

    public function create(): View
    {
        return $this->view('home-events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request, true);
        $validated['sort_order'] = (int) HomeEvent::max('sort_order') + 1;
        HomeEvent::create($validated);

        return redirect()->route('admin.home-events.index')->with('status', 'Event created.');
    }

    public function edit(HomeEvent $homeEvent): View
    {
        return $this->view('home-events.edit', ['event' => $homeEvent]);
    }

    public function update(Request $request, HomeEvent $homeEvent): RedirectResponse
    {
        $validated = $this->validated($request, false, $homeEvent);
        $homeEvent->update($validated);

        return redirect()->route('admin.home-events.index')->with('status', 'Event updated.');
    }

    public function destroy(HomeEvent $homeEvent): RedirectResponse
    {
        $homeEvent->delete();

        return redirect()->route('admin.home-events.index')->with('status', 'Event deleted.');
    }

    public function toggle(HomeEvent $homeEvent): RedirectResponse
    {
        $homeEvent->update([
            'status' => $homeEvent->status === HomeEvent::STATUS_ACTIVE
                ? HomeEvent::STATUS_INACTIVE
                : HomeEvent::STATUS_ACTIVE,
        ]);

        return back()->with('status', 'Event status updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:home_events,id'],
        ]);

        foreach ($validated['order'] as $i => $id) {
            HomeEvent::where('id', $id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Order saved.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, bool $creating, ?HomeEvent $event = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:500'],
            'image' => [$creating ? 'nullable' : 'nullable', 'image', 'max:5120'],
            'status' => ['required', 'in:active,inactive'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_image') && $event?->image) {
            $path = public_path($event->image);
            if (File::isFile($path)) {
                File::delete($path);
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            $dir = $this->imagePath();
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($event?->image) {
                $old = public_path($event->image);
                if (File::isFile($old)) {
                    File::delete($old);
                }
            }
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $request->file('image')->getClientOriginalName());
            $request->file('image')->move($dir, $filename);
            $validated['image'] = 'images/home-events/'.$filename;
        } else {
            unset($validated['image']);
        }

        unset($validated['remove_image']);

        return $validated;
    }
}
