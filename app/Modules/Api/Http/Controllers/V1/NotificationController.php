<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends BaseApiController
{
    /**
     * List notifications for the authenticated user (read/unread).
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->notifications();
        if ($request->filled('unread_only') && $request->boolean('unread_only')) {
            $query->whereNull('read_at');
        }
        $notifications = $query->orderByDesc('created_at')->paginate($this->perPage($request));
        return $this->success([
            'data' => NotificationResource::collection($notifications->getCollection()),
            'meta' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
                'unread_count' => $request->user()->unreadNotifications()->count(),
            ],
        ]);
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();
        return $this->success(new NotificationResource($notification->fresh()), 'Marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();
        return $this->success(null, 'All marked as read.');
    }

    /**
     * Register FCM device token for push notifications.
     */
    public function updateFcmToken(Request $request): JsonResponse
    {
        $request->validate(['fcm_token' => ['nullable', 'string', 'max:500']]);
        $request->user()->update(['fcm_token' => $request->fcm_token]);
        return $this->success(null, 'FCM token updated.');
    }
}
