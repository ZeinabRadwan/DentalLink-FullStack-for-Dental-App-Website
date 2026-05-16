@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit partner</h1>

    <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Company name</label>
            <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Current logo</label>
            <img src="{{ asset($partner->logo) }}" alt="" class="h-16 object-contain rounded border bg-slate-50 p-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Replace logo (optional)</label>
            <input type="file" name="logo" accept="image/*" class="w-full">
            @error('logo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Website URL (optional)</label>
            <input type="url" name="url" value="{{ old('url', $partner->url) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', $partner->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $partner->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
            <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
