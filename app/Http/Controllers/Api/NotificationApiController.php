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
            'unread_count' => AppNotification::query()->where('sudah_dibaca', false)->count(),
            'data' => $items,
        ]);
    }

    public function markAsRead(AppNotification $notification): JsonResponse
    {
        $notification->update(['sudah_dibaca' => true]);

        return response()->json([
            'status' => 'ok',
            'unread_count' => AppNotification::query()->where('sudah_dibaca', false)->count(),
            'data' => $notification,
        ]);
    }

    public function markAllAsRead(): JsonResponse
    {
        AppNotification::query()->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return response()->json([
            'status' => 'ok',
            'unread_count' => 0,
        ]);
    }
}
