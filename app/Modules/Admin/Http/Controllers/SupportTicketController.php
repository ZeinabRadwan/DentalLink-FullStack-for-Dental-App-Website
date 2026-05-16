<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportTicketController extends BaseAdminController
{
    public function index(Request $request): View
    {
        $query = SupportTicket::query()->with(['user:id,name,email', 'assignedTo:id,name'])->withCount('messages');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('assigned_to')) {
            if ($request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $request->assigned_to);
            }
        }
        $tickets = $query->orderByDesc('updated_at')->paginate(20)->withQueryString();
        $staff = User::role(['super_admin', 'sales_manager', 'warehouse', 'finance', 'support'])->orderBy('name')->get(['id', 'name']);
        return $this->view('support.index', compact('tickets', 'staff'));
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['user:id,name,email', 'assignedTo:id,name', 'messages.user:id,name']);
        return $this->view('support.show', compact('ticket'));
    }

    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', SupportTicket::STATUSES)],
            'priority' => ['required', 'string', 'in:' . implode(',', SupportTicket::PRIORITIES)],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);
        $data = [
            'status' => $request->status,
            'priority' => $request->priority,
            'assigned_to' => $request->filled('assigned_to') ? $request->assigned_to : null,
        ];
        if ($request->status === SupportTicket::STATUS_CLOSED && !$ticket->closed_at) {
            $data['closed_at'] = now();
        }
        if ($request->status !== SupportTicket::STATUS_CLOSED) {
            $data['closed_at'] = null;
        }
        $ticket->update($data);
        return back()->with('status', 'Ticket updated.');
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $request->body,
            'is_staff_reply' => true,
            'is_internal' => false,
        ]);
        $ticket->update(['status' => SupportTicket::STATUS_ANSWERED]);
        return back()->with('status', 'Reply sent.');
    }

    public function internalNote(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $request->body,
            'is_staff_reply' => false,
            'is_internal' => true,
        ]);
        return back()->with('status', 'Internal note added.');
    }
}
