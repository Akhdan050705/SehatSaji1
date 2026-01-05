@extends('user.layouts.app')

@push('styles')
<style>
    /* 1. SETUP CONTAINER */
    .chat-wrapper {
        background-color: #f4f6f9;
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .chat-card {
        width: 100%;
        max-width: 900px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 75vh; /* Tinggi Chatbox */
    }

    /* 2. HEADER */
    .chat-header {
        background: #3B8C6E; /* Warna Utama */
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: white;
    }

    /* 3. AREA PESAN (SCROLLABLE) */
    .chat-body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background-color: #f8f9fa;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* 4. BUBBLE CHAT */
    .message-row {
        display: flex;
        width: 100%;
    }
    
    .justify-end { justify-content: flex-end; }
    .justify-start { justify-content: flex-start; }

    .message-bubble {
        max-width: 70%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 15px;
        line-height: 1.4;
        position: relative;
        word-wrap: break-word;
    }

    /* Pesan Saya (Pelanggan) - KANAN - HIJAU */
    .bubble-me {
        background-color: #3B8C6E;
        color: white;
        border-bottom-right-radius: 2px;
    }

    /* Pesan Admin - KIRI - ABU */
    .bubble-other {
        background-color: #e9ecef;
        color: #333;
        border-bottom-left-radius: 2px;
    }

    .message-time {
        font-size: 11px;
        margin-top: 4px;
        opacity: 0.8;
        text-align: right;
    }

    /* 5. INPUT AREA */
    .chat-footer {
        padding: 15px;
        background: white;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .chat-input {
        flex: 1;
        border-radius: 25px;
        border: 1px solid #ddd;
        padding: 10px 20px;
        outline: none;
    }
    .chat-input:focus {
        border-color: #3B8C6E;
    }

    .btn-send {
        background: #3B8C6E;
        color: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-send:hover {
        background: #2a6650;
    }
</style>
@endpush

@section('content')
<div class="chat-wrapper">
    <div class="chat-card">
        
        {{-- Header --}}
        <div class="chat-header">
            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="rounded-circle bg-white p-1" width="45" height="45" alt="Admin">
            <div>
                <h5 class="mb-0 fw-bold">Admin SehatSaji</h5>
                <small class="text-white-50">Online • Siap Membantu</small>
            </div>
        </div>

        {{-- Body (Pesan) --}}
        <div class="chat-body" id="chat-box">
            @if(isset($messages) && count($messages) > 0)
                @foreach($messages as $msg)
                    @php
                        // Cek apakah pengirim adalah Pelanggan (Saya)
                        $isMe = str_contains($msg->sender_type, 'Pelanggan');
                    @endphp

                    <div class="message-row {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="message-bubble {{ $isMe ? 'bubble-me' : 'bubble-other' }}">
                            {{ $msg->body }}
                            <div class="message-time">
                                {{ $msg->created_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center text-muted mt-5">
                    <p>Belum ada pesan. Mulai konsultasi sekarang!</p>
                </div>
            @endif
        </div>

        {{-- Footer (Input) --}}
        <div class="chat-footer">
            <input type="text" id="message-input" class="chat-input" placeholder="Ketik pesan konsultasi Anda..." autocomplete="off">
            <button class="btn-send" id="btn-send">
                <i class="ti ti-send fs-4"></i>
            </button>
        </div>

    </div>
</div>
@endsection

@section('scripts')
{{-- Load JS App (Vite) --}}
@vite(['resources/js/app.js'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@if(isset($conversation))
<script>
    const conversationId = "{{ $conversation->id }}";
    
    // Fungsi Scroll ke Bawah
    function scrollToBottom() {
        const chatBox = document.getElementById('chat-box');
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollToBottom(); // Jalan saat load halaman pertama kali

    document.addEventListener('DOMContentLoaded', function () {
        
        // --- 1. BERSIHKAN LISTENER LAMA (PENTING!) ---
        // Mencegah pesan muncul double jika halaman di-cache browser
        if (window.Echo) {
            window.Echo.leave('chat.' + conversationId);
        }

        // --- 2. LISTEN CHANNEL PUSHER ---
        if (typeof window.Echo !== 'undefined') {
            window.Echo.private('chat.' + conversationId)
            .listen('MessageSent', (e) => {
                console.log("Pesan masuk:", e.message);

                // --- SOLUSI DOUBLE CHAT & PANTULAN ---
                // Jika sender_type mengandung 'Pelanggan', berarti pesan dari SAYA SENDIRI.
                // Abaikan, karena sudah ditampilkan lewat fungsi sendMessage() di bawah.
                if (e.message.sender_type.includes('Pelanggan')) {
                    return; 
                }

                // Jika lolos filter (berarti pesan dari Admin), tampilkan di KIRI (abu-abu)
                appendMessage(e.message.body, 'other', 'Baru saja');
            });
        }

        // --- 3. EVENT HANDLER ---
        $('#btn-send').click(function() {
            sendMessage();
        });

        $('#message-input').keypress(function(e) {
            if(e.which == 13) sendMessage(); // Enter key
        });

        // --- 4. LOGIKA KIRIM PESAN ---
        function sendMessage() {
            let message = $('#message-input').val();
            if(message.trim() == "") return;

            // Tampilkan pesan sendiri dulu (Optimistic UI - Hijau/Kanan)
            appendMessage(message, 'me', 'Mengirim...');
            $('#message-input').val(''); // Kosongkan input

            // Kirim ke Backend
            $.ajax({
                url: "{{ route('chat.send') }}", 
                method: "POST",
                // HEADER TAMBAHAN: Mencegah server memantulkan pesan balik ke ID socket ini
                headers: {
                    'X-Socket-Id': window.Echo.socketId()
                },
                data: {
                    _token: "{{ csrf_token() }}",
                    conversation_id: conversationId,
                    message: message
                },
                success: function(response) {
                    console.log("Terkirim ke server");
                    // Anda bisa update status 'Mengirim...' jadi jam jika mau
                },
                error: function(err) {
                    console.error("Gagal kirim", err);
                    alert("Gagal mengirim pesan.");
                }
            });
        }

        // --- 5. FUNGSI RENDER PESAN BARU ---
        function appendMessage(text, type, time) {
            let justify = (type === 'me') ? 'justify-end' : 'justify-start';
            let bubble = (type === 'me') ? 'bubble-me' : 'bubble-other';
            
            let html = `
                <div class="message-row ${justify}">
                    <div class="message-bubble ${bubble}">
                        ${text}
                        <div class="message-time">
                            ${time}
                        </div>
                    </div>
                </div>
            `;
            $('#chat-box').append(html);
            scrollToBottom();
        }
    });
</script>
@endif
@endsection