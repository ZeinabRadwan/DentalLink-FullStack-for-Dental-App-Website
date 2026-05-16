@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Contact support</h1>

    @guest
        <p class="text-slate-600 mb-4">Please <a href="{{ route('login') }}" class="underline">log in</a> to submit a support request.</p>
    @endguest

    @auth
        <form action="{{ route('support.store') }}" method="POST" class="max-w-md space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-slate-600 mb-1">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm text-slate-600 mb-1">Message</label>
                <textarea name="body" rows="5" required class="w-full rounded border border-slate-300 px-3 py-2">{{ old('body') }}</textarea>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Submit</button>
        </form>
    @endauth
@endsection
