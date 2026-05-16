<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\SupportMessageResource;
use App\Http\Resources\SupportTicketResource;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportTicketController extends BaseApiController
{
    /**
     * List current user's tickets.
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->supportTickets()->withCount('messages');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $tickets = $query->orderByDesc('updated_at')->paginate($this->perPage($request));
        return $this->success(SupportTicketResource::collection($tickets));
    }

    /**
     * Create a new ticket (subject + first message body).
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);
        $user = $request->user();
        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => $request->subject,
            'status' => SupportTicket::STATUS_OPEN,
            'priority' => SupportTicket::PRIORITY_NORMAL,
        ]);
        $ticket->messages()->create([
            'user_id' => $user->id,
            'body' => $request->body,
            'is_staff_reply' => false,
            'is_internal' => false,
        ]);
        $ticket->load(['publicMessages.user:id,name']);
        return $this->success(new SupportTicketResource($ticket), 'Ticket created.', 201);
    }

    /**
     * Show a ticket with messages (only non-internal messages for customer).
     */
    public function show(Request $request, SupportTicket $ticket): JsonResponse
    {
        if ((int) $ticket->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $ticket->load(['publicMessages.user:id,name']);
        return $this->success(new SupportTicketResource($ticket));
    }

    /**
     * Add a reply to the ticket (customer).
     */
    public function addMessage(Request $request, SupportTicket $ticket): JsonResponse
    {
        if ((int) $ticket->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        if ($ticket->isClosed()) {
            return $this->error('Cannot reply to a closed ticket.', 422);
        }
        $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $message = $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $request->body,
            'is_staff_reply' => false,
            'is_internal' => false,
        ]);
        $ticket->update(['status' => SupportTicket::STATUS_WAITING]);
        $message->load('user:id,name');
        return $this->success(new SupportMessageResource($message), 'Message sent.', 201);
    }
}
