@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Header settings</h1>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Preview store</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.header.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-3xl space-y-5 mb-8">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2">Logo &amp; search</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Current logo</label>
            <img src="{{ $header->logoUrl() }}" alt="Header logo" class="h-12 object-contain rounded border bg-slate-50 p-2">
        </div>

        @if($header->logo)
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300">
                Remove custom logo (fallback to default)
            </label>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Upload logo</label>
            <input type="file" name="logo" accept="image/*" class="w-full text-sm text-slate-600">
            @error('logo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="show_search" value="1" {{ old('show_search', $header->show_search) ? 'checked' : '' }} class="rounded border-slate-300">
            Show search bar in header
        </label>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save header settings</button>
    </form>

    <h2 class="text-lg font-semibold text-slate-800 mb-4">Navigation links</h2>

    <form id="reorder-form" method="POST" action="{{ route('admin.header.links.reorder') }}" class="mb-4">
        @csrf
        <div id="order-inputs"></div>
        <button type="submit" class="px-3 py-1.5 bg-slate-200 rounded text-sm hover:bg-slate-300">Save order</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-8">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Label</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">URL</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Route pattern</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200" id="sortable-header-links">
                @forelse($links as $link)
                    <tr data-id="{{ $link->id }}" class="cursor-move hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-400 align-top">⋮⋮</td>
                        <td class="px-4 py-2 align-top">{{ $link->label }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 truncate max-w-xs align-top">{{ $link->url }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 align-top">{{ $link->route_is ?? '—' }}</td>
                        <td class="px-4 py-2 align-top">
                            <form action="{{ route('admin.header.links.toggle', $link) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $link->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $link->status }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-right align-top">
                            <details class="text-left inline-block">
                                <summary class="text-blue-600 hover:underline cursor-pointer list-none">Edit</summary>
                                <form action="{{ route('admin.header.links.update', $link) }}" method="POST" class="mt-3 p-4 bg-slate-50 rounded border border-slate-200 space-y-3 min-w-[280px]">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Label</label>
                                        <input type="text" name="label" value="{{ old('label', $link->label) }}" required class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">URL</label>
                                        <input type="text" name="url" value="{{ old('url', $link->url) }}" required class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm" placeholder="/products">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Route pattern (optional)</label>
                                        <input type="text" name="route_is" value="{{ old('route_is', $link->route_is) }}" class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm" placeholder="products.*">
                                        <p class="text-xs text-slate-500 mt-1">Used to highlight active nav item.</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                                        <select name="status" class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm">
                                            <option value="active" {{ old('status', $link->status) === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $link->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded text-sm hover:bg-slate-700">Update link</button>
                                </form>
                            </details>
                            <form action="{{ route('admin.header.links.destroy', $link) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this nav link?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No navigation links yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <h3 class="text-md font-semibold text-slate-800 mb-4">Add navigation link</h3>
        <form action="{{ route('admin.header.links.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Label</label>
                    <input type="text" name="label" value="{{ old('label') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                    @error('label')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">URL</label>
                    <input type="text" name="url" value="{{ old('url') }}" required class="w-full rounded border border-slate-300 px-3 py-2" placeholder="/products">
                    @error('url')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Route pattern (optional)</label>
                    <input type="text" name="route_is" value="{{ old('route_is') }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="products.*">
                    @error('route_is')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add link</button>
        </form>
    </div>

    @if($links->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-header-links');
            if (!el) return;
            function syncOrderInputs() {
                var ids = Array.from(el.querySelectorAll('tr[data-id]')).map(function(tr) { return tr.getAttribute('data-id'); });
                var container = document.getElementById('order-inputs');
                container.innerHTML = '';
                ids.forEach(function(id) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'order[]';
                    input.value = id;
                    container.appendChild(input);
                });
            }
            new Sortable(el, {
                animation: 150,
                handle: 'td:first-child',
                onEnd: syncOrderInputs
            });
            syncOrderInputs();
        });
    </script>
    @endif
@endsection
