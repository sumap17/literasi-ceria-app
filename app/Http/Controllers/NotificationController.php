<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Services\LiteracyProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(LiteracyProgressService $progressService): View
    {
        $notifications = AppNotification::query()
            ->with('assignment:id,title,grade_level,status')
            ->latest()
            ->get();

        return view('pages.notifikasi', [
            'notifications' => $notifications,
            'progress' => $progressService->summary(),
        ]);
    }

    public function markRead(AppNotification $notification): RedirectResponse
    {
        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        AppNotification::query()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
