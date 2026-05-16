@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Partnership logos</h1>
        <a href="{{ route('admin.partners.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add partner</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form id="reorder-form" method="POST" action="{{ route('admin.partners.reorder') }}" class="mb-4">
        @csrf
        <div id="order-inputs"></div>
        <button type="submit" class="px-3 py-1.5 bg-slate-200 rounded text-sm hover:bg-slate-300">Save order</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-8">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Logo</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">URL</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200" id="sortable-partners">
                @forelse($partners as $partner)
                    <tr data-id="{{ $partner->id }}" class="cursor-move hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-400">⋮⋮</td>
                        <td class="px-4 py-2">
                            <img src="{{ asset($partner->logo) }}" alt="" class="h-10 w-24 object-contain rounded bg-slate-50 p-1">
                        </td>
                        <td class="px-4 py-2">{{ $partner->name }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 truncate max-w-xs">{{ $partner->url ?? '—' }}</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.partners.toggle', $partner) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $partner->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $partner->status }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.partners.edit', $partner) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this partner?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No partners yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($partners->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-partners');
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
