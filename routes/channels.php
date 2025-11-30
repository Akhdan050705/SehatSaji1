<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Conversation;
use App\Models\User;
use App\Models\Pelanggan;

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    // Cari percakapan berdasarkan ID dari URL
    $conversation = Conversation::find($conversationId);
    if (!$conversation) {
        return false;
    }

    // Jika user yang login adalah Admin (model User)
    if ($user instanceof User) {
        return true; // Admin boleh mengakses semua percakapan
    }

    // Jika user yang login adalah Pelanggan (model Pelanggan)
    if ($user instanceof Pelanggan) {
        // Izinkan hanya jika user adalah pemilik percakapan tersebut
        return (int) $user->id === (int) $conversation->user_id;
    }
    
    return false;
});