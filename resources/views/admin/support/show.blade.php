@extends('admin.layouts.app')

@section('content')
    <div class="mb-4"><a href="{{ route('admin.support.index') }}" class="text-slate-600 hover:underline">← Support tickets</a></div>

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Ticket #{{ $ticket->id }}</h1>
            <p class="text-slate-600 mt-1">{{ $ticket->subject }}</p>
            <p class="text-sm text-slate-500 mt-1">By {{ $ticket->user->name ?? '—' }} ({{ $ticket->user->email ?? '—' }}) · {{ $ticket->created_at->format('M j, Y H:i') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-2 py-1 rounded text-sm {{ $ticket->status === 'closed' ? 'bg-slate-200' : 'bg-amber-100' }}">{{ ucfirst($ticket->status) }}</span>
            <span class="px-2 py-1 rounded text-sm {{ $ticket->priority === 'urgent' ? 'bg-red-100' : ($ticket->priority === 'high' ? 'bg-orange-100' : 'bg-slate-100') }}">{{ ucfirst($ticket->priority) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            @foreach($ticket->messages as $msg)
                <div class="rounded-lg border p-4 {{ $msg->is_internal ? 'bg-amber-50 border-amber-200' : ($msg->is_staff_reply ? 'bg-blue-50 border-blue-200' : 'bg-slate-50 border-slate-200') }}">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="font-medium">{{ $msg->user->name ?? '—' }}</span>
                        <span class="text-slate-500">{{ $msg->created_at->format('M j, Y H:i') }}</span>
                    </div>
                    @if($msg->is_internal)<span class="text-xs text-amber-700 font-medium">Internal note</span>@endif
                    @if($msg->is_staff_reply && !$msg->is_internal)<span class="text-xs text-blue-700 font-medium">Staff reply</span>@endif
                    <p class="mt-2 text-slate-800 whitespace-pre-wrap">{{ $msg->body }}</p>
                </div>
            @endforeach

            @if(!$ticket->isClosed())
                <div class="rounded-lg border border-slate-200 p-4 bg-white">
                    <h3 class="font-semibold text-slate-800 mb-2">Reply to customer</h3>
                    <form action="{{ route('admin.support.reply', $ticket) }}" method="POST" class="space-y-2">
                        @csrf
                        <textarea name="body" rows="3" required class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Your reply..."></textarea>
                        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Send reply</button>
                    </form>
                </div>
                <div class="rounded-lg border border-amber-200 p-4 bg-amber-50">
                    <h3 class="font-semibold text-slate-800 mb-2">Internal note (not visible to customer)</h3>
                    <form action="{{ route('admin.support.internal-note', $ticket) }}" method="POST" class="space-y-2">
                        @csrf
                        <textarea name="body" rows="2" required class="w-full rounded border border-slate-300 px-3 py-2" placeholder="Note..."></textarea>
                        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Add note</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-semibold text-slate-800 mb-3">Ticket details</h3>
                <form action="{{ route('admin.support.update', $ticket) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Status</label>
                        <select name="status" class="w-full rounded border border-slate-300 px-3 py-2">
                            @foreach(\App\Models\SupportTicket::STATUSES as $s)
                                <option value="{{ $s }}" {{ $ticket->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Priority</label>
                        <select name="priority" class="w-full rounded border border-slate-300 px-3 py-2">
                            @foreach(\App\Models\SupportTicket::PRIORITIES as $p)
                                <option value="{{ $p }}" {{ $ticket->priority === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Assigned to</label>
                        <select name="assigned_to" class="w-full rounded border border-slate-300 px-3 py-2">
                            <option value="">— Unassigned —</option>
                            @foreach(\App\Models\User::role(['super_admin','sales_manager','warehouse','finance','support'])->orderBy('name')->get() as $u)
                                <option value="{{ $u->id }}" {{ $ticket->assigned_to == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
