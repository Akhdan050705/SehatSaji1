<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    // =======================
    // 1. Fungsi untuk USER
    // =======================
    public function chatWithAdmin()
    {
        // Menampilkan halaman chat user (yang ada tombol chat-nya)
        return view('user.chat');
    }

    // =======================
    // 2. Fungsi untuk ADMIN
    // =======================
    public function adminChatIndex()
    {
        // Menampilkan halaman admin chat (yang ada link ke dashboard Tawk.to)
        return view('chat.index');
    }
}