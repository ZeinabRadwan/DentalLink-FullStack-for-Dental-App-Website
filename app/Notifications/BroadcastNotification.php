<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BroadcastNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** @param array<string>|null $channels Override channels (database, mail, fcm). */
    public function __construct(
        public string $title,
        public string $body = '',
        public ?string $link = null,
        public ?string $broadcastId = null,
        public ?array $channels = null
    ) {}

    public function via(object $notifiable): array
    {
        if ($this->channels !== null && $this->channels !== []) {
            return array_filter($this->channels, fn ($c) => config('notifications.channels.' . $c, true));
        }
        $channels = ['database'];
        if (config('notifications.channels.mail', true)) {
            $channels[] = 'mail';
        }
        if (config('notifications.channels.fcm', false)) {
            $channels[] = 'fcm';
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->subject($this->title)->line($this->body ?: $this->title);
        if ($this->link) {
            $mail->action('View', $this->link);
        }
        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'broadcast',
            'broadcast_id' => $this->broadcastId,
            'title' => $this->title,
            'body' => $this->body,
            'action_url' => $this->link,
        ];
    }

    public function toFcm(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body ?: $this->title,
            'data' => array_filter(['click_action' => $this->link, 'url' => $this->link]),
        ];
    }
}
