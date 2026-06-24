<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->paginate(20);
        // tandai sudah dibaca
        $request->user()->unreadNotifications->markAsRead();
        return view('notifications.index', compact('notifications'));
    }
}
