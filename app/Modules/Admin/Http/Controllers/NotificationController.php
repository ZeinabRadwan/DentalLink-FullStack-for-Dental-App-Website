<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends BaseAdminController
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * List past broadcast notifications.
     */
    public function index(): View
    {
        $broadcasts = \App\Models\NotificationBroadcast::with('sentByUser:id,name')
            ->orderByDesc('created_at')
            ->paginate(20);
        return $this->view('notifications.index', compact('broadcasts'));
    }

    /**
     * Form to send a new broadcast.
     */
    public function create(): View
    {
        return $this->view('notifications.create');
    }

    /**
     * Send broadcast to all users.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'link' => ['nullable', 'string', 'max:500'],
            'channels' => ['nullable', 'array'],
            'channels.*' => ['string', 'in:database,mail,fcm'],
        ]);
        $channels = $request->input('channels', ['database', 'mail']);
        $this->notificationService->broadcastToAll(
            $request->title,
            $request->body ?? '',
            $request->link ?: null,
            $channels,
            $request->user()->id
        );
        return redirect()->route('admin.notifications.index')->with('status', 'Broadcast sent.');
    }
}
