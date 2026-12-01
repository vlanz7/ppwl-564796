<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('pesan', 'Semua notifikasi berhasil ditandai sebagai dibaca.');
    }
}