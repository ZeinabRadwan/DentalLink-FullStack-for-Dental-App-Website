@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Support tickets</h1>

    <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach(\App\Models\SupportTicket::STATUSES as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Priority</label>
            <select name="priority" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach(\App\Models\SupportTicket::PRIORITIES as $p)
                    <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Assigned</label>
            <select name="assigned_to" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                @foreach($staff as $u)
                    <option value="{{ $u->id }}" {{ request('assigned_to') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">ID / Subject</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">User</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status / Priority</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Assigned</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Messages</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Updated</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($tickets as $t)
                    <tr>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.support.show', $t) }}" class="text-blue-600 hover:underline font-medium">#{{ $t->id }}</a>
                            <br><span class="text-slate-700">{{ Str::limit($t->subject, 50) }}</span>
                        </td>
                        <td class="px-4 py-2 text-sm">{{ $t->user->name ?? '—' }}<br><span class="text-slate-500">{{ $t->user->email ?? '' }}</span></td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-0.5 rounded text-xs {{ $t->status === 'closed' ? 'bg-slate-200' : 'bg-amber-100' }}">{{ ucfirst($t->status) }}</span>
                            <span class="px-2 py-0.5 rounded text-xs {{ $t->priority === 'urgent' ? 'bg-red-100' : ($t->priority === 'high' ? 'bg-orange-100' : 'bg-slate-100') }}">{{ ucfirst($t->priority) }}</span>
                        </td>
                        <td class="px-4 py-2 text-sm">{{ $t->assignedTo->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $t->messages_count }}</td>
                        <td class="px-4 py-2 text-sm text-slate-600">{{ $t->updated_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($tickets->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $tickets->links() }}</div>@endif
    </div>
@endsection
