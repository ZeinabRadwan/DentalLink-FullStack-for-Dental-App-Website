@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Notifications</h1>
        <a href="{{ route('admin.notifications.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Send broadcast</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Title</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Channels</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Sent</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">By / Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($broadcasts as $b)
                    <tr>
                        <td class="px-4 py-2"><span class="font-medium">{{ $b->title }}</span>@if($b->body)<br><span class="text-slate-500 text-sm">{{ Str::limit($b->body, 60) }}</span>@endif</td>
                        <td class="px-4 py-2 text-sm">{{ $b->channels ? implode(', ', $b->channels) : '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ $b->sent_count }}</td>
                        <td class="px-4 py-2 text-sm text-slate-600">{{ $b->sentByUser->name ?? '—' }} · {{ $b->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No broadcasts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($broadcasts->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $broadcasts->links() }}</div>@endif
    </div>
@endsection
