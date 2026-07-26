@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Home hero section</h1>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Preview store</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.home-hero.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-3xl space-y-5">
        @csrf
        @method('PUT')

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $hero->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
            Show hero section on home page
        </label>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2">Content</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Eyebrow</label>
            <input type="text" name="eyebrow" value="{{ old('eyebrow', $hero->eyebrow) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Precision dentistry, delivered">
            @error('eyebrow')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $hero->title) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Welcome to @{{app_name}}">
            <p class="text-xs text-slate-500 mt-1">Use <code class="bg-slate-100 px-1 rounded">@{{app_name}}</code> for the store name ({{ config('app.name') }}).</p>
            @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $hero->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Call to action buttons</h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Primary button text</label>
                <input type="text" name="primary_cta_text" value="{{ old('primary_cta_text', $hero->primary_cta_text) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Primary button URL</label>
                <input type="text" name="primary_cta_url" value="{{ old('primary_cta_url', $hero->primary_cta_url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="/products">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Secondary button text</label>
                <input type="text" name="secondary_cta_text" value="{{ old('secondary_cta_text', $hero->secondary_cta_text) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Secondary button URL</label>
                <input type="text" name="secondary_cta_url" value="{{ old('secondary_cta_url', $hero->secondary_cta_url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="/offers">
            </div>
        </div>
        <p class="text-xs text-slate-500">URLs can be relative (<code class="bg-slate-100 px-1 rounded">/products</code>) or full links.</p>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Background</h2>

        @if($hero->background_image)
            <div class="flex items-start gap-4">
                <img src="{{ asset($hero->background_image) }}" alt="Hero background" class="h-24 w-auto rounded border border-slate-200 object-cover">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remove_background_image" value="1" class="rounded border-slate-300">
                    Remove custom background
                </label>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Custom background image</label>
            <input type="file" name="background_image" accept="image/*" class="w-full text-sm text-slate-600">
            @error('background_image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="use_banner_as_background" value="1" {{ old('use_banner_as_background', $hero->use_banner_as_background) ? 'checked' : '' }} class="rounded border-slate-300">
            Use first active banner as background when no custom image is set
        </label>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Side image</h2>

        @if($hero->side_image)
            <div class="flex items-start gap-4">
                <img src="{{ asset($hero->side_image) }}" alt="Hero side" class="h-24 w-auto rounded border border-slate-200 object-cover">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remove_side_image" value="1" class="rounded border-slate-300">
                    Remove side image
                </label>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Side image (optional)</label>
            <input type="file" name="side_image" accept="image/*" class="w-full text-sm text-slate-600">
            @error('side_image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Stats row</h2>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700 mb-2">
            <input type="checkbox" name="show_stats" value="1" {{ old('show_stats', $hero->show_stats) ? 'checked' : '' }} class="rounded border-slate-300">
            Show stats row (display values are edited below)
        </label>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 1 value</label>
                <input type="text" name="stat1_value" value="{{ old('stat1_value', $hero->stat1_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="5+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 1 label</label>
                <input type="text" name="stat1_label" value="{{ old('stat1_label', $hero->stat1_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Official Brands">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 2 value</label>
                <input type="text" name="stat2_value" value="{{ old('stat2_value', $hero->stat2_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="5000+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 2 label</label>
                <input type="text" name="stat2_label" value="{{ old('stat2_label', $hero->stat2_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Happy Dentists">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 3 value</label>
                <input type="text" name="stat3_value" value="{{ old('stat3_value', $hero->stat3_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="10000+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 3 label</label>
                <input type="text" name="stat3_label" value="{{ old('stat3_label', $hero->stat3_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Orders Delivered">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 4 value</label>
                <input type="text" name="stat4_value" value="{{ old('stat4_value', $hero->stat4_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="24h">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stat 4 label</label>
                <input type="text" name="stat4_label" value="{{ old('stat4_label', $hero->stat4_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Fast Delivery">
            </div>
        </div>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save hero section</button>
    </form>
@endsection
