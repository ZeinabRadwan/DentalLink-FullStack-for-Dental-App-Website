@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">{{ $link->exists ? 'Edit' : 'Add' }} footer link</h1>

    <form action="{{ $link->exists ? route('admin.footer.links.update', $link) : route('admin.footer.links.store') }}" method="POST" class="max-w-lg space-y-4 bg-white rounded-lg shadow p-6">
        @csrf
        @if($link->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Section</label>
            <select name="section" required class="w-full rounded border border-slate-300 px-3 py-2" {{ $link->exists ? 'disabled' : '' }}>
                @foreach(\App\Models\FooterLink::sectionLabels() as $key => $label)
                    <option value="{{ $key }}" {{ old('section', $section) === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @if($link->exists)
                <input type="hidden" name="section" value="{{ $link->section }}">
            @endif
            @error('section')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        @if(old('section', $section) === 'social' || $section === 'social')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Platform</label>
                <select name="platform" class="w-full rounded border border-slate-300 px-3 py-2">
                    @foreach(\App\Models\FooterLink::platformLabels() as $key => $label)
                        <option value="{{ $key }}" {{ old('platform', $link->platform) === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('platform')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Label</label>
            <input type="text" name="label" value="{{ old('label', $link->label) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('label')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">URL</label>
            <input type="text" name="url" value="{{ old('url', $link->url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="/products, https://..., or #">
            @error('url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        @if(old('section', $section) === 'support' || $section === 'support')
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_highlight" value="1" {{ old('is_highlight', $link->is_highlight) ? 'checked' : '' }} class="rounded border-slate-300">
                Highlight link (brand red)
            </label>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', $link->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $link->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">{{ $link->exists ? 'Update' : 'Create' }}</button>
            <a href="{{ route('admin.footer.edit') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
