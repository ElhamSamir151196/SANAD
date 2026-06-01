<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        auth()->user()->unreadNotifications->markAsRead();

        $notifications = auth()->user()->notifications()->latest()->paginate(20);

        $layout = match (auth()->user()->role) {
            'counselor' => 'layouts.counselor',
            'parent'    => 'layouts.parent',
            'student'   => 'layouts.student',
            default     => 'layouts.counselor',
        };

        return view('notifications.index', compact('notifications', 'layout'));
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'تم تعليم كل الإشعارات كمقروءة');
    }
}