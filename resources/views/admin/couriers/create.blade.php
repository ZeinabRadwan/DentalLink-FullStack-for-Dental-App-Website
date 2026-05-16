@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.couriers.index') }}" class="text-slate-600 hover:underline">← Couriers</a>
    </div>

    <h1 class="text-2xl font-bold text-slate-800 mb-6">Add courier</h1>

    <form action="{{ route('admin.couriers.store') }}" method="POST" class="max-w-xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Code <span class="text-red-500">*</span> (unique, e.g. dhl)</label>
            <input type="text" name="code" value="{{ old('code') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tracking URL template (use <code>{tracking_number}</code>)</label>
            <input type="text" name="tracking_url_template" value="{{ old('tracking_url_template') }}" placeholder="https://track.example.com/{tracking_number}" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div>
            <label class="inline-flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="text-sm text-slate-700">Active</span>
            </label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Create</button>
            <a href="{{ route('admin.couriers.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
