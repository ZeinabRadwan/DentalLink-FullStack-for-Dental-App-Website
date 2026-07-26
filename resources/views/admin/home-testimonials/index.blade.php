@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Home reviews</h1>
        <a href="{{ route('admin.home-testimonials.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add review</a>
    </div>

    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
    @endif

    <form id="reorder-form" method="POST" action="{{ route('admin.home-testimonials.reorder') }}" class="mb-4">
        @csrf
        <div id="order-inputs"></div>
        <button type="submit" class="px-3 py-1.5 bg-slate-200 rounded text-sm hover:bg-slate-300">Save order</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-8">#</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Avatar</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Author</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Review</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Rating</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200" id="sortable-home-testimonials">
                @forelse($testimonials as $testimonial)
                    <tr data-id="{{ $testimonial->id }}" class="cursor-move hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-400">⋮⋮</td>
                        <td class="px-4 py-2">
                            @if($testimonial->avatar)
                                <img src="{{ asset($testimonial->avatar) }}" alt="" class="h-10 w-10 object-cover rounded-full">
                            @else
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-500 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <div class="font-medium">{{ $testimonial->author_name }}</div>
                            @if($testimonial->author_title)
                                <div class="text-xs text-slate-500">{{ $testimonial->author_title }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-sm text-slate-500 truncate max-w-xs">{{ $testimonial->body }}</td>
                        <td class="px-4 py-2 text-sm">{{ $testimonial->rating }}/5</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.home-testimonials.toggle', $testimonial) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $testimonial->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $testimonial->status }}</button>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.home-testimonials.edit', $testimonial) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.home-testimonials.destroy', $testimonial) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this review?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No reviews yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($testimonials->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('sortable-home-testimonials');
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
