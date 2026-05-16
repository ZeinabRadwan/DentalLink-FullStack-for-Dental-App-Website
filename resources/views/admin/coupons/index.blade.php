@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Coupons</h1>
        <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Create coupon</a>
    </div>

    <form method="GET" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="code" value="{{ request('code') }}" placeholder="Code" class="rounded border border-slate-300 px-3 py-2">
        <select name="active" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All</option>
            <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Code</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name / Type</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Value</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Usage</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Valid</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($coupons as $c)
                    <tr>
                        <td class="px-4 py-2 font-mono font-medium">{{ $c->code }}</td>
                        <td class="px-4 py-2">{{ $c->name ?? '—' }} <span class="text-slate-500 text-sm">({{ $c->type }})</span></td>
                        <td class="px-4 py-2 text-right">
                            @if($c->type === 'percentage') {{ number_format($c->value, 0) }}% @else {{ number_format($c->value, 2) }} @endif
                            @if($c->max_discount_amount) <span class="text-slate-500 text-xs">max {{ number_format($c->max_discount_amount, 2) }}</span> @endif
                        </td>
                        <td class="px-4 py-2 text-sm">{{ $c->used_count }}@if($c->usage_limit)/{{ $c->usage_limit }}@endif @if($c->usage_limit_per_user) <span class="text-slate-500">({{ $c->usage_limit_per_user }}/user)</span> @endif</td>
                        <td class="px-4 py-2 text-sm">@if($c->starts_at) {{ $c->starts_at->format('Y-m-d') }} @else — @endif to @if($c->expires_at) {{ $c->expires_at->format('Y-m-d') }} @else — @endif @if($c->is_active) <span class="text-green-600">Active</span> @else <span class="text-slate-400">Inactive</span> @endif</td>
                        <td class="px-4 py-2 text-right"><a href="{{ route('admin.coupons.edit', $c) }}" class="text-slate-600 hover:underline">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($coupons->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $coupons->links() }}</div>@endif
    </div>
@endsection
