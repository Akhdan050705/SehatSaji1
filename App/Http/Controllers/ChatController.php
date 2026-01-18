<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // =================================================================
    // BAGIAN PELANGGAN (USER)
    // =================================================================

    /**
     * Menampilkan halaman chat User ke Admin
     */
    public function chatWithAdmin()
    {
        $userId = Auth::guard('pelanggan')->id();

        if (!$userId) {
            return redirect()->route('user.login')->with('error', 'Sesi habis, silakan login kembali.');
        }

        // Cari atau Buat Percakapan baru (User ID <-> Admin ID 1)
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $userId],
            ['admin_id' => 1] 
        );

        // Ambil pesan urut dari yang terlama ke terbaru
        $messages = Message::where('conversation_id', $conversation->id)
                    ->orderBy('created_at', 'asc')
                    ->get();

        return view('user.chat', compact('conversation', 'messages')); 
    }

    /**
     * Proses Kirim Pesan OLEH USER (Pelanggan)
     * NOTE: Pastikan Route di web.php mengarah ke function ini untuk user
     */
    public function sendByUser(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'conversation_id' => 'required'
        ]);

        // KUNCI PENGIRIM: HARUS PELANGGAN
        $senderId = Auth::guard('pelanggan')->id();
        
        if(!$senderId) {
             return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $senderType = 'App\Models\Pelanggan'; 

        // Simpan Pesan
        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'body'            => $request->message,
            'sender_id'       => $senderId,
            'sender_type'     => $senderType,
        ]);

        // Update timestamp percakapan
        $conversation = Conversation::find($request->conversation_id);
        if($conversation) {
            $conversation->touch();
        }

        // Broadcast ke Pusher
        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['status' => 'Message Sent!', 'message' => $message]);
    }


    // =================================================================
    // BAGIAN ADMIN
    // =================================================================

    /**
     * Menampilkan halaman Dashboard Chat Admin
     */
    public function adminChatIndex($conversationId = null)
    {
        // Ambil semua percakapan, urutkan dari yang terbaru update-nya
        $conversations = Conversation::with('user')
                        ->orderByDesc('updated_at')
                        ->get();

        $activeConv = null;
        $messages = [];

        if ($conversationId) {
            $activeConv = Conversation::with('user')->findOrFail($conversationId);
            // Ambil pesan
            $messages = Message::where('conversation_id', $conversationId)
                        ->orderBy('created_at', 'asc')
                        ->get();
        }

        return view('chat.index', compact('conversations', 'activeConv', 'messages'));
    }

    /**
     * Proses Kirim Pesan OLEH ADMIN
     * NOTE: Pastikan Route di web.php mengarah ke function ini untuk admin
     */
    public function sendByAdmin(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'conversation_id' => 'required'
        ]);

        // KUNCI PENGIRIM: HARUS ADMIN
        // Cek via Guard atau Session (sesuai sistem login admin Anda)
        $senderId = null;

        if (Auth::guard('admin')->check()) {
            $senderId = Auth::guard('admin')->id();
        } elseif (session()->has('id_admin')) {
            $senderId = session('id_admin');
        } elseif (session()->has('admin_id')) {
            $senderId = session('admin_id');
        }

        if(!$senderId) {
             return response()->json(['error' => 'Admin Unauthenticated'], 401);
        }

        $senderType = 'App\Models\Admin';

        // Simpan Pesan
        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'body'            => $request->message,
            'sender_id'       => $senderId,
            'sender_type'     => $senderType,
        ]);

        // Update timestamp percakapan
        $conversation = Conversation::find($request->conversation_id);
        if($conversation) {
            $conversation->touch();
        }

        // Broadcast ke Pusher
        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['status' => 'Message Sent!', 'message' => $message]);
    }
    public function fetchNewMessagesUser(Request $request, $conversationId)
    {
        // Validasi akses (User harus pemilik percakapan)
        $userId = Auth::guard('pelanggan')->id();
        $conversation = Conversation::where('id', $conversationId)->where('user_id', $userId)->first();
        
        if (!$conversation) {
            return response()->json([], 403);
        }

        // Ambil pesan yang ID-nya lebih besar dari 'last_id' yang dikirim JS
        $lastId = $request->query('last_id', 0);

        $messages = Message::where('conversation_id', $conversationId)
                    ->where('id', '>', $lastId)
                    ->orderBy('id', 'asc')
                    ->get();

        return response()->json($messages);
    }

    /**
     * API untuk Admin mengambil pesan baru
     */
    public function fetchNewMessagesAdmin(Request $request, $conversationId)
    {
        // Validasi Admin (Bisa ditambah logic cek admin_id jika perlu)
        if (!Auth::guard('admin')->check() && !session()->has('id_admin') && !session()->has('admin_id')) {
             return response()->json([], 401);
        }

        // Ambil pesan yang ID-nya lebih besar dari 'last_id' yang dikirim JS
        $lastId = $request->query('last_id', 0);

        $messages = Message::where('conversation_id', $conversationId)
                    ->where('id', '>', $lastId)
                    ->orderBy('id', 'asc')
                    ->get();

        return response()->json($messages);
    }
}