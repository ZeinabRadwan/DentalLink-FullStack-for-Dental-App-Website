@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit event</h1>

    <form action="{{ route('admin.home-events.update', $event) }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $event->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Event date</label>
            <input type="datetime-local" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('event_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Location</label>
            <input type="text" name="location" value="{{ old('location', $event->location) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('location')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">URL (optional)</label>
            <input type="text" name="url" value="{{ old('url', $event->url) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        @if($event->image)
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current image</label>
                <img src="{{ asset($event->image) }}" alt="" class="h-24 object-cover rounded border">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 mt-2">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                    Remove image
                </label>
            </div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Replace image (optional)</label>
            <input type="file" name="image" accept="image/*" class="w-full">
            @error('image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', $event->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $event->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
            <a href="{{ route('admin.home-events.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
