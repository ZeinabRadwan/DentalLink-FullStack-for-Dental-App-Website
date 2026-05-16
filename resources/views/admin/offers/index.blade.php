@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Offers</h1>
        <a href="{{ route('admin.offers.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Create offer</a>
    </div>

    <form method="GET" class="mb-4">
        <select name="active" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All</option>
            <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="ml-2 px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Type / Value</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Products / Categories</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Period</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($offers as $o)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $o->name }}</td>
                        <td class="px-4 py-2">{{ ucfirst($o->type) }} @if($o->value !== null) — @if($o->type === 'percentage') {{ number_format($o->value, 0) }}% @else {{ number_format($o->value, 2) }} @endif @endif</td>
                        <td class="px-4 py-2 text-sm">{{ $o->products_count }} products @if($o->categories()->count() > 0) , {{ $o->categories()->count() }} categories @endif</td>
                        <td class="px-4 py-2 text-sm text-slate-600">@if($o->starts_at) {{ $o->starts_at->format('Y-m-d') }} @else — @endif to @if($o->ends_at) {{ $o->ends_at->format('Y-m-d') }} @else — @endif</td>
                        <td class="px-4 py-2 text-right">@if($o->is_active) <span class="text-green-600 text-xs">Active</span> @else <span class="text-slate-400 text-xs">Inactive</span> @endif <a href="{{ route('admin.offers.edit', $o) }}" class="ml-2 text-slate-600 hover:underline">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No offers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($offers->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $offers->links() }}</div>@endif
    </div>
@endsection
