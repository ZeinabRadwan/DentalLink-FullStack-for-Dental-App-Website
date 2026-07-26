@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit branch</h1>

    <form action="{{ route('admin.branches.update', $branch) }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $branch->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address', $branch->address) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('address')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">City</label>
            <input type="text" name="city" value="{{ old('city', $branch->city) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('city')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $branch->phone) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">WhatsApp</label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp', $branch->whatsapp) }}" placeholder="+961..." class="w-full rounded border border-slate-300 px-3 py-2">
            @error('whatsapp')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $branch->email) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Hours</label>
            <input type="text" name="hours" value="{{ old('hours', $branch->hours) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('hours')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Map URL</label>
            <input type="text" name="map_url" value="{{ old('map_url', $branch->map_url) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('map_url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        @if($branch->image)
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current image</label>
                <img src="{{ asset($branch->image) }}" alt="" class="h-24 object-cover rounded border">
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
                <option value="active" {{ old('status', $branch->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $branch->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
            <a href="{{ route('admin.branches.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
