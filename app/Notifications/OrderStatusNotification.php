<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        $configured = config('notifications.order_status.channels', ['database', 'mail']);
        return array_filter($configured, fn ($c) => config('notifications.channels.' . $c, true));
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = 'Order ' . $this->order->order_number . ' – ' . ucfirst(str_replace('_', ' ', $this->newStatus));
        return (new MailMessage)
            ->subject($subject)
            ->line('Your order status has been updated.')
            ->line('Order: ' . $this->order->order_number)
            ->line('New status: ' . ucfirst(str_replace('_', ' ', $this->newStatus)))
            ->action('View order', url('/orders/' . $this->order->id))
            ->line('Thank you for shopping with us.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'order_status',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $this->newStatus,
            'title' => 'Order ' . $this->order->order_number . ' – ' . ucfirst(str_replace('_', ' ', $this->newStatus)),
            'body' => 'Your order status has been updated to ' . ucfirst(str_replace('_', ' ', $this->newStatus)) . '.',
            'action_url' => '/orders/' . $this->order->id,
        ];
    }
}
