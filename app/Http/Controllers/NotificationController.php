<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(50);
        return view('notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        $targetUrl = $notification->data['action_url'] ?? route('dashboard');
        
        // --- FIX FOR EXISTING BROKEN SIGNED URLS IN YOUR LIVE DATABASE ---
        // If the notification contains an old external signed link, strip the signature 
        // and redirect the user directly to the internal Secure Viewer instead.
        if (str_contains($targetUrl, '/share/view/')) {
            preg_match('/\/share\/view\/(\d+)/', $targetUrl, $matches);
            if (isset($matches[1])) {
                return redirect()->route('secure.view', $matches[1]);
            }
        }
        
        return redirect($targetUrl);
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications have been cleared.');
    }
}