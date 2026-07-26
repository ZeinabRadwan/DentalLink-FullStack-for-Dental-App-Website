@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Add review</h1>

    <form action="{{ route('admin.home-testimonials.store') }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Author name</label>
            <input type="text" name="author_name" value="{{ old('author_name') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('author_name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Author title (optional)</label>
            <input type="text" name="author_title" value="{{ old('author_title') }}" placeholder="Dental surgeon" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('author_title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Review</label>
            <textarea name="body" rows="4" required class="w-full rounded border border-slate-300 px-3 py-2">{{ old('body') }}</textarea>
            @error('body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Rating</label>
            <select name="rating" required class="w-full rounded border border-slate-300 px-3 py-2">
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ (int) old('rating', 5) === $i ? 'selected' : '' }}>{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
            @error('rating')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Avatar (optional)</label>
            <input type="file" name="avatar" accept="image/*" class="w-full">
            @error('avatar')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Company logo (optional)</label>
            <input type="file" name="company_logo" accept="image/*" class="w-full">
            @error('company_logo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Create</button>
            <a href="{{ route('admin.home-testimonials.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
