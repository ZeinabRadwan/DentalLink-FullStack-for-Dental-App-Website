@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit floating contact</h1>

    <form action="{{ route('admin.contacts.update', $contact) }}" method="POST" enctype="multipart/form-data" class="max-w-lg space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
            <select name="type" required class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="whatsapp" {{ old('type', $contact->type) === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                <option value="call" {{ old('type', $contact->type) === 'call' ? 'selected' : '' }}>Call</option>
                <option value="email" {{ old('type', $contact->type) === 'email' ? 'selected' : '' }}>Email</option>
                <option value="exam" {{ old('type', $contact->type) === 'exam' ? 'selected' : '' }}>Exam booking</option>
                <option value="support" {{ old('type', $contact->type) === 'support' ? 'selected' : '' }}>Support chat</option>
            </select>
            @error('type')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Label</label>
            <input type="text" name="label" value="{{ old('label', $contact->label) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('label')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Link (optional)</label>
            <input type="text" name="link" value="{{ old('link', $contact->link) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('link')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Current icon</label>
            @if($contact->icon)
                <img src="{{ asset($contact->icon) }}" alt="" class="h-10 object-contain border rounded">
            @else
                <span class="text-slate-500">None</span>
            @endif
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Replace icon (optional)</label>
            <input type="file" name="icon" accept="image/*" class="w-full">
            @error('icon')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="active" {{ old('status', $contact->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $contact->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update</button>
            <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
