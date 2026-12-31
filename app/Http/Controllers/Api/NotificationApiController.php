<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;

class NotificationApiController extends Controller
{
    public function index(): JsonResponse
    {
        $items = AppNotification::query()
            ->latest()
            ->limit(25)
            ->get();

        return response()->json([
            'status' => 'ok',
            'unread_count' => AppNotification::query()->where('is_read', false)->count(),
            'data' => $items,
        ]);
    }

    public function markAsRead(AppNotification $notification): JsonResponse
    {
        $notification->update(['is_read' => true]);

        return response()->json([
            'status' => 'ok',
            'unread_count' => AppNotification::query()->where('is_read', false)->count(),
            'data' => $notification,
        ]);
    }

    public function markAllAsRead(): JsonResponse
    {
        AppNotification::query()->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'status' => 'ok',
            'unread_count' => 0,
        ]);
    }
}
