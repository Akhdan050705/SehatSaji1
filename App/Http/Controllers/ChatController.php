<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // === UNTUK USER ===
    public function chatWithAdmin()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        if (!$pelanggan) {
            return redirect()->route('user.login');
        }
        $conversation = Conversation::firstOrCreate(['user_id' => $pelanggan->id]);
        return view('user.chat', compact('conversation'));
    }

    // === UNTUK ADMIN ===
    public function adminChatIndex(Conversation $conversation = null)
    {
        $conversations = Conversation::with('user')->has('messages')->latest()->get();
        return view('chat.index', [
            'conversations' => $conversations,
            'activeConversation' => $conversation,
        ]);
    }

    // === FUNGSI BERSAMA ===
    public function fetchMessages(Conversation $conversation)
    {
        return $conversation->messages()->with('sender')->latest()->get();
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        // PERBAIKAN DI SINI: Cek guard 'pelanggan' dulu, baru 'web' (admin)
        $user = Auth::guard('pelanggan')->user() ?? Auth::guard('web')->user();
        
        if (!$user) {
            return response()->json(['status' => 'Unauthorized'], 403);
        }
        
        $message = $conversation->messages()->create([
            'sender_id'   => $user->id,
            'sender_type' => get_class($user),
            'body'        => $request->message,
        ]);

        $message->load('sender');

        broadcast(new MessageSent($message))->toOthers();
        return ['status' => 'Message Sent!'];
    }
}