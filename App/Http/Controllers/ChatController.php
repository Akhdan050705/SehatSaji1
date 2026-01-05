<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Menampilkan halaman chat User ke Admin
     */
    public function chatWithAdmin()
    {
        // PERBAIKAN DI SINI:
        // Gunakan Auth::guard('pelanggan') karena route ini dilindungi middleware pelanggan.auth
        $userId = Auth::guard('pelanggan')->id();

        // Safety check: Jika entah kenapa null, lempar ke login
        if (!$userId) {
            return redirect()->route('user.login')->with('error', 'Sesi habis, silakan login kembali.');
        }

        // Cari atau Buat Percakapan baru
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $userId],
            ['admin_id' => 1] // Asumsi Admin ID 1 adalah admin utama
        );

        // Ambil pesan
        $messages = Message::where('conversation_id', $conversation->id)
                    ->orderBy('created_at', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

        return view('user.chat', compact('conversation', 'messages')); 
        // Pastikan nama file view Anda 'resources/views/user/chat.blade.php'
    }

    /**
     * Menampilkan halaman Dashboard Chat Admin
     */
    public function adminChatIndex($conversationId = null)
    {
        // Ambil semua percakapan yang punya pesan, urutkan dari yang terbaru update-nya
        $conversations = Conversation::with('user') // Pastikan di model Conversation ada relasi 'user'
                        ->orderByDesc('updated_at')
                        ->get();

        $activeConv = null;
        $messages = [];

        if ($conversationId) {
            $activeConv = Conversation::with('user')->findOrFail($conversationId);
            $messages = Message::where('conversation_id', $conversationId)
                        ->orderBy('created_at', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
        }

        return view('chat.index', compact('conversations', 'activeConv', 'messages'));
    }

    /**
     * Proses Kirim Pesan (Dipakai User & Admin)
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer',
            'message'         => 'required|string',
        ]);

        $senderId = null;
        $senderType = '';

        // --- PERBAIKAN: CEK ADMIN DULUAN ---
        // Supaya kalau developer login dua akun di satu browser, 
        // yang menang tetap status Admin-nya.
        
        if (Auth::guard('admin')->check()) {
            $senderId = Auth::guard('admin')->id();
            $senderType = 'App\Models\Admin'; // Ini yang dicari oleh str_contains('Admin')
        } 
        elseif (session()->has('admin_id')) {
            $senderId = session('admin_id');
            $senderType = 'App\Models\Admin';
        }
        elseif (session()->has('id_admin')) { // Jaga-jaga nama sessionnya beda
            $senderId = session('id_admin');
            $senderType = 'App\Models\Admin';
        }
        elseif (Auth::guard('pelanggan')->check()) {
            $senderId = Auth::guard('pelanggan')->id();
            $senderType = 'App\Models\Pelanggan'; 
        }
        else {
            // Fallback terakhir
            $senderId = Auth::id() ?? 0;
            $senderType = 'App\Models\User';
        }

        // Simpan ke Database
        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'sender_id'       => $senderId,
            'sender_type'     => $senderType,
            'body'            => $request->message,
        ]);

        // Update timestamp percakapan agar naik ke atas di list admin
        $conversation = Conversation::find($request->conversation_id);
        if($conversation) {
            $conversation->touch();
        }

        // Broadcast ke Pusher
        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'status' => 'Message Sent!',
            'message' => $message
        ]);
    }
}