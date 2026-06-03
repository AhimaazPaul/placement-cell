<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->get();

        auth()->user()->unreadNotifications->markAsRead();

        return view('student.notifications', compact('notifications'));
    }
}