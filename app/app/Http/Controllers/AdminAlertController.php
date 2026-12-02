<?php

namespace App\Http\Controllers;

class AdminAlertController extends Controller
{
    /** Polled by the admin alert script: unread count + latest unread (for the chime and desktop pop-up). */
    public function count()
    {
        $user = auth()->user();
        abort_unless($user && $user->hasAnyRole(['admin', 'manager', 'editor', 'artist', 'accountant']), 403);

        $latest = $user->unreadNotifications()->latest()->first();

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'latest' => $latest ? ['title' => $latest->data['title'] ?? 'GenBeauty', 'body' => strip_tags($latest->data['body'] ?? '')] : null,
        ]);
    }
}
