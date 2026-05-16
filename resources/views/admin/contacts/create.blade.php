@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Add floating contact</h1>

    <form action="{{ route('admin.contacts.store') }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
            <select name="type" required class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="whatsapp" {{ old('type') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                <option value="call" {{ old('type') === 'call' ? 'selected' : '' }}>Call</option>
                <option value="email" {{ old('type') === 'email' ? 'selected' : '' }}>Email</option>
                <option value="exam" {{ old('type') === 'exam' ? 'selected' : '' }}>Exam booking</option>
                <option value="support" {{ old('type') === 'support' ? 'selected' : '' }}>Support chat</option>
            </select>
            @error('type')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Label</label>
            <input type="text" name="label" value="{{ old('label') }}" required class="w-full rounded border border-slate-300 px-3 py-2" placeholder="e.g. Chat on WhatsApp">
            @error('label')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Link (optional)</label>
            <input type="text" name="link" value="{{ old('link') }}" placeholder="https://wa.me/... or tel:... or mailto:..." class="w-full rounded border border-slate-300 px-3 py-2">
            @error('link')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Icon (optional)</label>
            <input type="file" name="icon" accept="image/*" class="w-full">
            @error('icon')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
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
            <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
