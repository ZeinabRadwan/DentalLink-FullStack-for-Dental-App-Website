@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Home events</h1>
        <a href="{{ route('admin.home-events.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add event</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form id="reorder-form" method="POST" action="{{ route('admin.home-events.reorder') }}" class="mb-4">
        @csrf
        <div id="order-inputs"></div>
        <button type="submit" class="px-3 py-1.5 bg-slate-200 rounded text-sm hover:bg-slate-300">Save order</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-8">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Image</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Title</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Location</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200" id="sortable-home-events">
                @forelse($events as $event)
                    <tr data-id="{{ $event->id }}" class="cursor-move hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-400">⋮⋮</td>
                        <td class="px-4 py-2">
                            @if($event->image)
                                <img src="{{ asset($event->image) }}" alt="" class="h-12 w-20 object-cover rounded">
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $event->title }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500">{{ $event->event_date?->format('M j, Y g:i A') ?? '—' }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 truncate max-w-xs">{{ $event->location ?? '—' }}</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.home-events.toggle', $event) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $event->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $event->status }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.home-events.edit', $event) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.home-events.destroy', $event) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this event?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No events yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($events->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-home-events');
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
