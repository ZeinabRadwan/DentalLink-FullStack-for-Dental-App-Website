<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmSender
{
    /**
     * Send push notification via Firebase Cloud Messaging (legacy HTTP).
     * Set FCM_SERVER_KEY in .env for legacy API, or use FCM v1 with service account.
     */
    public function send(string $deviceToken, array $payload): bool
    {
        $serverKey = config('services.fcm.server_key');
        if (!$serverKey) {
            Log::debug('FCM: No server key configured, skipping push.');
            return false;
        }
        $message = [
            'to' => $deviceToken,
            'notification' => [
                'title' => $payload['title'] ?? 'Notification',
                'body' => $payload['body'] ?? '',
            ],
            'data' => $payload['data'] ?? [],
        ];
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', $message);
            if (!$response->successful()) {
                Log::warning('FCM send failed', ['status' => $response->status(), 'body' => $response->body()]);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::warning('FCM send error: ' . $e->getMessage());
            return false;
        }
    }
}
