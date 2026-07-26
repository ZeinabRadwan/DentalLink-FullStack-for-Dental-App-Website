@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Why Dental Link section</h1>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 text-sm">Preview store</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form action="{{ route('admin.home-why.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 max-w-3xl space-y-5 mb-8">
        @csrf
        @method('PUT')

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $why->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
            Show section on home page
        </label>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2">Section content</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Eyebrow</label>
            <input type="text" name="eyebrow" value="{{ old('eyebrow', $why->eyebrow) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('eyebrow')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $why->title) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $why->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Side image</h2>

        @if($why->side_image)
            <div class="flex items-start gap-4">
                <img src="{{ asset($why->side_image) }}" alt="Why side" class="h-24 w-auto rounded border border-slate-200 object-cover">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remove_side_image" value="1" class="rounded border-slate-300">
                    Remove side image
                </label>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Side image (optional)</label>
            <input type="file" name="side_image" accept="image/*" class="w-full text-sm text-slate-600">
            @error('side_image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Mission &amp; vision</h2>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Mission title</label>
            <input type="text" name="mission_title" value="{{ old('mission_title', $why->mission_title) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('mission_title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Mission body</label>
            <textarea name="mission_body" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('mission_body', $why->mission_body) }}</textarea>
            @error('mission_body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Vision title</label>
            <input type="text" name="vision_title" value="{{ old('vision_title', $why->vision_title) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('vision_title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Vision body</label>
            <textarea name="vision_body" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('vision_body', $why->vision_body) }}</textarea>
            @error('vision_body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-200 pb-2 pt-2">Impact stats</h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 1 value</label>
                <input type="text" name="impact_stat1_value" value="{{ old('impact_stat1_value', $why->impact_stat1_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="26">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 1 label</label>
                <input type="text" name="impact_stat1_label" value="{{ old('impact_stat1_label', $why->impact_stat1_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Years Experience">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 2 value</label>
                <input type="text" name="impact_stat2_value" value="{{ old('impact_stat2_value', $why->impact_stat2_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="18570+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 2 label</label>
                <input type="text" name="impact_stat2_label" value="{{ old('impact_stat2_label', $why->impact_stat2_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Customers">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 3 value</label>
                <input type="text" name="impact_stat3_value" value="{{ old('impact_stat3_value', $why->impact_stat3_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="99%">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 3 label</label>
                <input type="text" name="impact_stat3_label" value="{{ old('impact_stat3_label', $why->impact_stat3_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Customer Satisfaction">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 4 value</label>
                <input type="text" name="impact_stat4_value" value="{{ old('impact_stat4_value', $why->impact_stat4_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="5+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 4 label</label>
                <input type="text" name="impact_stat4_label" value="{{ old('impact_stat4_label', $why->impact_stat4_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Official Brands">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 5 value</label>
                <input type="text" name="impact_stat5_value" value="{{ old('impact_stat5_value', $why->impact_stat5_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="8400+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 5 label</label>
                <input type="text" name="impact_stat5_label" value="{{ old('impact_stat5_label', $why->impact_stat5_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Premium Products">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 6 value</label>
                <input type="text" name="impact_stat6_value" value="{{ old('impact_stat6_value', $why->impact_stat6_value) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="10000+">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Impact 6 label</label>
                <input type="text" name="impact_stat6_label" value="{{ old('impact_stat6_label', $why->impact_stat6_label) }}" class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Orders Delivered">
            </div>
        </div>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save section settings</button>
    </form>

    <h2 class="text-lg font-semibold text-slate-800 mb-4">Feature items</h2>

    <form id="reorder-form" method="POST" action="{{ route('admin.home-why.items.reorder') }}" class="mb-4">
        @csrf
        <div id="order-inputs"></div>
        <button type="submit" class="px-3 py-1.5 bg-slate-200 rounded text-sm hover:bg-slate-300">Save order</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-8">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Icon</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Title</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Description</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200" id="sortable-why-items">
                @forelse($items as $item)
                    <tr data-id="{{ $item->id }}" class="cursor-move hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-400 align-top">⋮⋮</td>
                        <td class="px-4 py-2 align-top">
                            @if($item->icon)
                                <img src="{{ asset($item->icon) }}" alt="" class="h-10 w-10 object-contain rounded bg-slate-50 p-1">
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 align-top font-medium">{{ $item->title }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 max-w-xs truncate align-top">{{ $item->description ?? '—' }}</td>
                        <td class="px-4 py-2 align-top">
                            <form action="{{ route('admin.home-why.items.toggle', $item) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $item->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->status }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-right align-top">
                            <details class="text-left inline-block">
                                <summary class="text-blue-600 hover:underline cursor-pointer list-none">Edit</summary>
                                <form action="{{ route('admin.home-why.items.update', $item) }}" method="POST" enctype="multipart/form-data" class="mt-3 p-4 bg-slate-50 rounded border border-slate-200 space-y-3 min-w-[300px]">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Title</label>
                                        <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Description</label>
                                        <textarea name="description" rows="2" class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm">{{ old('description', $item->description) }}</textarea>
                                    </div>
                                    @if($item->icon)
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Current icon</label>
                                            <img src="{{ asset($item->icon) }}" alt="" class="h-10 w-10 object-contain rounded border bg-white p-1">
                                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 mt-2">
                                                <input type="checkbox" name="remove_icon" value="1" class="rounded border-slate-300">
                                                Remove icon
                                            </label>
                                        </div>
                                    @endif
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Replace icon (optional)</label>
                                        <input type="file" name="icon" accept="image/*" class="w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                                        <select name="status" class="w-full rounded border border-slate-300 px-2 py-1.5 text-sm">
                                            <option value="active" {{ old('status', $item->status) === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $item->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded text-sm hover:bg-slate-700">Update item</button>
                                </form>
                            </details>
                            <form action="{{ route('admin.home-why.items.destroy', $item) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this feature item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No feature items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <h3 class="text-md font-semibold text-slate-800 mb-4">Add feature item</h3>
        <form action="{{ route('admin.home-why.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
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
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add item</button>
        </form>
    </div>

    @if($items->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-why-items');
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
