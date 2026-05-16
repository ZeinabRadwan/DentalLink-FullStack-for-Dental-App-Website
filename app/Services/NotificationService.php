<?php

namespace App\Services;

use App\Models\NotificationBroadcast;
use App\Models\Order;
use App\Models\User;
use App\Notifications\BroadcastNotification;
use App\Notifications\OrderStatusNotification;
use App\Notifications\PromotionalNotification;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * Send order status change notification to the order's user.
     */
    public function sendOrderStatus(Order $order, string $newStatus): void
    {
        $user = $order->user;
        if (!$user) {
            return;
        }
        $user->notify(new OrderStatusNotification($order, $newStatus));
    }

    /**
     * Send a promotional notification to a single user.
     */
    public function sendPromotional(User $user, string $title, string $body = '', ?string $link = null): void
    {
        $user->notify(new PromotionalNotification($title, $body, $link));
    }

    /**
     * Broadcast notification to multiple users (admin). Creates a broadcast record and sends to each user.
     *
     * @param  Collection<int, User>|array  $users
     */
    public function sendBroadcast(Collection|array $users, string $title, string $body = '', ?string $link = null, array $channels = ['database', 'mail', 'fcm'], ?int $sentBy = null): NotificationBroadcast
    {
        $users = $users instanceof Collection ? $users : collect($users);
        $record = NotificationBroadcast::create([
            'title' => $title,
            'body' => $body,
            'link' => $link,
            'channels' => $channels,
            'sent_count' => 0,
            'sent_by' => $sentBy,
        ]);
        $notification = new BroadcastNotification($title, $body, $link, (string) $record->id, $channels);
        $count = 0;
        foreach ($users as $user) {
            if ($user instanceof User && $user->email) {
                $user->notify($notification);
                $count++;
            }
        }
        $record->update(['sent_count' => $count]);
        return $record->fresh();
    }

    /**
     * Broadcast to all users with email.
     */
    public function broadcastToAll(string $title, string $body = '', ?string $link = null, ?array $channels = null, ?int $sentBy = null): NotificationBroadcast
    {
        $users = User::whereNotNull('email')->get();
        return $this->sendBroadcast(
            $users,
            $title,
            $body,
            $link,
            $channels ?? ['database', 'mail', 'fcm'],
            $sentBy
        );
    }
}
