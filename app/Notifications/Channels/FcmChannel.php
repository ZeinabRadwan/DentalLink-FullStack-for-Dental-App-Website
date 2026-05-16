<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;

class FcmChannel
{
    /**
     * Send the given notification via FCM (Firebase Cloud Messaging).
     * Requires FCM server key or service account. If not configured, notification is skipped.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (!config('notifications.channels.fcm', false)) {
            return;
        }
        $token = $notifiable->routeNotificationFor('fcm');
        if (!$token) {
            return;
        }
        if (!method_exists($notification, 'toFcm')) {
            return;
        }
        $payload = $notification->toFcm($notifiable);
        app(FcmSender::class)->send($token, $payload);
    }
}
