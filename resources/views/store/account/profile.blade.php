@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Profile</h1>
    <form action="{{ route('account.profile.update') }}" method="POST" class="max-w-md space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm text-slate-600 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full rounded border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
    </form>
@endsection
