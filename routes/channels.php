<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Di sini kita mendaftarkan channel broadcast event.
| Callback digunakan untuk otentikasi apakah user boleh mendengar channel ini.
|
*/

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    // Logika Otentikasi:
    // User boleh masuk channel INI jika dia adalah Admin ATAU User pemilik conversation tersebut.
    
    // 1. Cek apakah yang login adalah Admin?
    // Sesuaikan logika pengecekan admin Anda. 
    // Jika Anda menggunakan Guard 'admin', kita cek seperti ini:
    if (Auth::guard('admin')->check()) {
        return true; // Admin boleh masuk ke semua chat
    }

    // 2. Jika bukan admin, cek apakah dia User pemilik conversation ini?
    $conversation = Conversation::find($conversationId);
    
    // Pastikan conversation ada DAN user_id nya sama dengan user yang login
    return $conversation && $conversation->user_id === $user->id;
});