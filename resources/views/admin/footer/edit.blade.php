@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Store footer</h1>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Preview store</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.footer.settings.update') }}" method="POST" class="bg-white rounded-lg shadow p-6 mb-8 max-w-3xl space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2">Brand &amp; contact</h2>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
            <input type="text" name="tagline" value="{{ old('tagline', $settings->tagline) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('tagline')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Quote</label>
            <input type="text" name="quote" value="{{ old('quote', $settings->quote) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Perfectly in Sync">
            @error('quote')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $settings->phone) }}" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $settings->email) }}" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
            <textarea name="address" rows="2" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('address', $settings->address) }}</textarea>
            @error('address')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Newsletter</h2>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="newsletter_enabled" value="1" {{ old('newsletter_enabled', $settings->newsletter_enabled) ? 'checked' : '' }} class="rounded border-slate-300">
            Show newsletter sign-up on footer
        </label>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email placeholder</label>
                <input type="text" name="newsletter_placeholder" value="{{ old('newsletter_placeholder', $settings->newsletter_placeholder) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Subscribe button text</label>
                <input type="text" name="subscribe_button_text" value="{{ old('subscribe_button_text', $settings->subscribe_button_text) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Legal bar</h2>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Copyright name (optional)</label>
            <input type="text" name="copyright_text" value="{{ old('copyright_text', $settings->copyright_text) }}" placeholder="{{ strtoupper(config('app.name')) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            <p class="text-xs text-slate-500 mt-1">Leave empty to use app name: {{ config('app.name') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Terms URL</label>
                <input type="text" name="terms_url" value="{{ old('terms_url', $settings->terms_url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="# or /terms">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Privacy URL</label>
                <input type="text" name="privacy_url" value="{{ old('privacy_url', $settings->privacy_url) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="# or /privacy">
            </div>
        </div>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save settings</button>
    </form>

    @foreach([
        'support' => ['title' => 'Customer Support links', 'links' => $supportLinks],
        'explore' => ['title' => 'Explore links', 'links' => $exploreLinks],
        'social' => ['title' => 'Social media links', 'links' => $socialLinks],
    ] as $sectionKey => $block)
        <section class="mb-8">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-slate-800">{{ $block['title'] }}</h2>
                <a href="{{ route('admin.footer.links.create', ['section' => $sectionKey]) }}" class="px-3 py-1.5 bg-slate-800 text-white rounded text-sm hover:bg-slate-700">Add link</a>
            </div>
            @include('admin.footer._links-table', ['links' => $block['links'], 'section' => $sectionKey])
        </section>
    @endforeach
@endsection
