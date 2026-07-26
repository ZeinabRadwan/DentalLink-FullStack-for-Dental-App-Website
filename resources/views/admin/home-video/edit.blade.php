@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Home video section</h1>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Preview store</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.home-video.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-3xl space-y-5">
        @csrf
        @method('PUT')

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $video->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
            Show video section on home page
        </label>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2">Content</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Eyebrow</label>
            <input type="text" name="eyebrow" value="{{ old('eyebrow', $video->eyebrow) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('eyebrow')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $video->title) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $video->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Video</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Video URL</label>
            <input type="text" name="video_url" value="{{ old('video_url', $video->video_url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="https://www.youtube.com/watch?v=...">
            <p class="text-xs text-slate-500 mt-1">YouTube or Vimeo links are supported.</p>
            @error('video_url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        @if($video->thumbnail)
            <div class="flex items-start gap-4">
                <img src="{{ asset($video->thumbnail) }}" alt="Video thumbnail" class="h-24 w-auto rounded border border-slate-200 object-cover">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-slate-300">
                    Remove custom thumbnail
                </label>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Custom thumbnail</label>
            <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm text-slate-600">
            @error('thumbnail')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save video section</button>
    </form>
@endsection
