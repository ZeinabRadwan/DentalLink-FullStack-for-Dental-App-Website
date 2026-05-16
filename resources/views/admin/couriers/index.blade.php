@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Couriers</h1>
        <a href="{{ route('admin.couriers.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Add courier</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Code</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Tracking URL</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Shipments</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Active</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($couriers as $c)
                    <tr>
                        <td class="px-4 py-2 font-medium text-slate-800">{{ $c->name }}</td>
                        <td class="px-4 py-2 text-slate-600">{{ $c->code }}</td>
                        <td class="px-4 py-2 text-sm text-slate-500 max-w-xs truncate">{{ $c->tracking_url_template ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $c->shipments_count }}</td>
                        <td class="px-4 py-2">
                            @if($c->is_active)
                                <span class="text-green-600">Yes</span>
                            @else
                                <span class="text-slate-400">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.couriers.edit', $c) }}" class="text-slate-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No couriers. <a href="{{ route('admin.couriers.create') }}" class="text-blue-600 hover:underline">Add one</a></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
