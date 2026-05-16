@extends('admin.layouts.app')

@section('content')
    <div class="mb-4"><a href="{{ route('admin.notifications.index') }}" class="text-slate-600 hover:underline">← Notifications</a></div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Send broadcast notification</h1>
    <p class="text-slate-600 mb-4">Sends to all users with an email address. Choose channels: database (in-app), email, and optionally FCM push (if configured).</p>
    <form action="{{ route('admin.notifications.store') }}" method="POST" class="max-w-xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded border border-slate-300 px-3 py-2" placeholder="e.g. New promotion">
            @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Body (optional)</label>
            <textarea name="body" rows="4" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('body') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Link (optional)</label>
            <input type="url" name="link" value="{{ old('link') }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="https://...">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Channels</label>
            <label class="inline-flex items-center gap-2 mr-4"><input type="checkbox" name="channels[]" value="database" {{ in_array('database', old('channels', ['database', 'mail'])) ? 'checked' : '' }} class="rounded border-slate-300"> Database (in-app)</label>
            <label class="inline-flex items-center gap-2 mr-4"><input type="checkbox" name="channels[]" value="mail" {{ in_array('mail', old('channels', ['database', 'mail'])) ? 'checked' : '' }} class="rounded border-slate-300"> Email</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="channels[]" value="fcm" {{ in_array('fcm', old('channels', [])) ? 'checked' : '' }} class="rounded border-slate-300"> FCM Push</label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Send broadcast</button>
            <a href="{{ route('admin.notifications.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
