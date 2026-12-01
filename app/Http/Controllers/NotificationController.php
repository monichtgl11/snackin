<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        $notifications = $r->user()->inboxNotifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $r, Notification $notification)
    {
        abort_unless($notification->user_id === $r->user()->id, 403);
        $notification->update(['read_at' => now()]);
        return back();
    }

    public function readAll(Request $r)
    {
        $r->user()->inboxNotifications()->unread()->update(['read_at' => now()]);
        return back()->with('ok', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
