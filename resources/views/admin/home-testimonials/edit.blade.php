@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit review</h1>

    <form action="{{ route('admin.home-testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Author name</label>
            <input type="text" name="author_name" value="{{ old('author_name', $testimonial->author_name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('author_name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Author title (optional)</label>
            <input type="text" name="author_title" value="{{ old('author_title', $testimonial->author_title) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('author_title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Review</label>
            <textarea name="body" rows="4" required class="w-full rounded border border-slate-300 px-3 py-2">{{ old('body', $testimonial->body) }}</textarea>
            @error('body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Rating</label>
            <select name="rating" required class="w-full rounded border border-slate-300 px-3 py-2">
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ (int) old('rating', $testimonial->rating) === $i ? 'selected' : '' }}>{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
            @error('rating')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        @if($testimonial->avatar)
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current avatar</label>
                <img src="{{ asset($testimonial->avatar) }}" alt="" class="h-16 w-16 object-cover rounded-full border">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 mt-2">
                    <input type="checkbox" name="remove_avatar" value="1" class="rounded border-slate-300">
                    Remove avatar
                </label>
            </div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Replace avatar (optional)</label>
            <input type="file" name="avatar" accept="image/*" class="w-full">
            @error('avatar')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        @if($testimonial->company_logo)
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current company logo</label>
                <img src="{{ asset($testimonial->company_logo) }}" alt="" class="h-12 w-auto object-contain rounded border bg-white p-1">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 mt-2">
                    <input type="checkbox" name="remove_company_logo" value="1" class="rounded border-slate-300">
                    Remove company logo
                </label>
            </div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Replace company logo (optional)</label>
            <input type="file" name="company_logo" accept="image/*" class="w-full">
            @error('company_logo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', $testimonial->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $testimonial->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
            <a href="{{ route('admin.home-testimonials.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
