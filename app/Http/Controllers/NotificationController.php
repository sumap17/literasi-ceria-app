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
        $progress = $progressService->summary();

        $notifications = AppNotification::query()
            ->with('assignment:id,judul,tingkat_kelas,status')
            ->latest()
            ->get();

        return view('pages.notifikasi', [
            'notifications' => $notifications,
            'progress' => $progress,
        ]);
    }

    public function markRead(AppNotification $notification): RedirectResponse
    {
        $notification->update(['sudah_dibaca' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        AppNotification::query()->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
