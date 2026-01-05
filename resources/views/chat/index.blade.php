@extends('utama') 

@section('content')
{{-- 
    SOLUSI CSS HILANG: 
    Style ditaruh langsung di sini agar terbaca, tanpa perlu @push('styles') 
--}}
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

    /* Modifikasi Card agar pas di layout admin */
    .card-chat-admin {
        height: 75vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }

    /* 2. AREA PESAN (SCROLLABLE) */
    #admin-chat-box {
        background-color: #f5f7fb;
        flex: 1;
        overflow-y: auto;
        padding: 20px;
    }

    /* 3. BUBBLE CHAT */
    .message-bubble {
        position: relative;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        word-wrap: break-word;
        max-width: 75%;
    }

    /* Pesan Saya (Admin) - KANAN - BIRU */
    .bg-admin-me {
        background-color: #5D87FF; /* Warna Utama Admin */
        color: white;
        border-bottom-right-radius: 2px;
    }

    /* Pesan User - KIRI - PUTIH */
    .bg-user-other {
        background-color: #ffffff;
        color: #333;
        border-bottom-left-radius: 2px;
    }

    .chat-timestamp {
        font-size: 10px;
        margin-top: 4px;
        opacity: 0.8;
        text-align: right;
    }

    /* Highlight Chat Aktif di Sidebar */
    .active-chat {
        background-color: #ecf2ff !important;
        border-left: 4px solid #5d87ff;
        color: #5d87ff;
    }
    
    /* Input Area */
    .chat-input-area {
        background: white;
        padding: 15px;
        border-top: 1px solid #eee;
    }
</style>

<div class="container-fluid">
    <div class="row">
        
        {{-- SIDEBAR: DAFTAR CHAT --}}
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold"><i class="ti ti-messages me-2"></i>Daftar Percakapan</h5>
                </div>
                <div class="list-group list-group-flush overflow-auto" style="max-height: 75vh;">
                    @forelse($conversations as $conv)
                        <a href="{{ route('chat.index', $conv->id) }}" 
                           class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 {{ isset($activeConv) && $activeConv->id == $conv->id ? 'active-chat' : '' }}">
                            
                            {{-- Foto Profil User --}}
                            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" width="45" height="45" class="rounded-circle shadow-sm">
                            
                            <div class="w-100 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-semibold text-truncate">{{ $conv->user->nama_lengkap ?? 'User' }}</h6>
                                    <small class="text-muted" style="font-size: 11px;">
                                        {{ $conv->updated_at->format('d M') }}
                                    </small>
                                </div>
                                <small class="text-muted text-truncate d-block mt-1">
                                    {{ $conv->messages->last()->body ?? 'Klik untuk melihat pesan' }}
                                </small>
                            </div>
                        </a>
                    @empty
                        <div class="text-center p-5">
                            <i class="ti ti-message-off fs-1 text-muted mb-3"></i>
                            <p class="text-muted">Belum ada percakapan masuk.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- MAIN: AREA CHAT --}}
        <div class="col-md-8 mb-4">
            <div class="card h-100 shadow-sm border-0">
                
                @if(isset($activeConv))
                    {{-- Header Chat --}}
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" width="40" height="40" class="rounded-circle border">
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $activeConv->user->nama_lengkap ?? 'Pelanggan' }}</h5>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-success rounded-circle p-1" style="width: 8px; height: 8px;"></span>
                                    <small class="text-muted">Pelanggan</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Isi Pesan (Scrollable) --}}
                    <div class="card-body overflow-auto" id="admin-chat-box" style="height: 60vh;">
                        @foreach($messages as $msg)
                            @php 
                                // Cek apakah pesan ini dari ADMIN (Saya)
                                $isMe = str_contains($msg->sender_type, 'Admin'); 
                            @endphp
                            
                            <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                <div class="message-bubble {{ $isMe ? 'bg-admin-me' : 'bg-user-other' }}">
                                    {{ $msg->body }}
                                    <div class="chat-timestamp {{ $isMe ? 'text-white-50' : 'text-muted' }}">
                                        {{ $msg->created_at->format('H:i') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer Input --}}
                    <div class="card-footer bg-white py-3">
                        <div class="input-group">
                            <input type="text" id="admin-input" class="form-control border-0 bg-light py-2 px-3 rounded-start" placeholder="Ketik balasan pesan..." autocomplete="off">
                            <button class="btn btn-primary px-4 rounded-end" id="admin-btn-send" type="button">
                                <i class="ti ti-send fs-4"></i>
                            </button>
                        </div>
                    </div>

                @else
                    {{-- Tampilan Kosong (Belum Pilih Chat) --}}
                    <div class="card-body d-flex flex-column align-items-center justify-content-center h-100 text-center">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-chat-2926715-2458467.png" width="200" alt="No Chat">
                        <h4 class="mt-3 fw-bold text-dark">Pilih Percakapan</h4>
                        <p class="text-muted">Silakan pilih salah satu user dari daftar di sebelah kiri untuk mulai membalas pesan.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Load JS Vite & jQuery --}}
@vite(['resources/js/app.js'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@if(isset($activeConv))
<script>
    const conversationId = "{{ $activeConv->id }}";
    
    // Fungsi Auto Scroll
    function scrollToBottom() {
        const chatBox = document.getElementById('admin-chat-box');
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollToBottom(); 

    document.addEventListener('DOMContentLoaded', function () {
        console.log("Admin Chat Ready...");

        // 1. CLEAR LISTENER LAMA
        if (window.Echo) {
            window.Echo.leave('chat.' + conversationId);
        }

        // 2. LISTEN PESAN BARU
        if (typeof window.Echo !== 'undefined') {
            window.Echo.private('chat.' + conversationId)
                .listen('MessageSent', (e) => {
                    console.log("Pesan Masuk:", e.message);

                    // Filter Anti-Pantul: Jika dari Admin, return
                    if (e.message.sender_type.includes('Admin')) {
                        return;
                    }

                    // Tampilkan Pesan User
                    appendAdminMessage(e.message.body, 'other', 'Baru saja');
                });
        }

        // 3. TOMBOL KIRIM
        $('#admin-btn-send').click(function(e) {
            e.preventDefault();
            sendAdminMessage();
        });

        $('#admin-input').keypress(function(e) {
            if(e.which == 13) {
                e.preventDefault(); 
                sendAdminMessage();
            }
        });

        function sendAdminMessage() {
            let msg = $('#admin-input').val();
            if(!msg.trim()) return;

            // Optimistic UI (Kanan)
            appendAdminMessage(msg, 'me', 'Mengirim...');
            $('#admin-input').val('');

            // AJAX Kirim
            $.ajax({
                url: "/admin/chat/send", 
                method: "POST",
                headers: {
                    'X-Socket-Id': window.Echo.socketId() 
                },
                data: {
                    _token: "{{ csrf_token() }}",
                    conversation_id: conversationId,
                    message: msg
                },
                success: function(response) {
                    console.log("Terkirim:", response);
                },
                error: function(xhr) {
                    console.error("Gagal:", xhr);
                    alert("Gagal mengirim pesan.");
                }
            });
        }

        function appendAdminMessage(text, type, time) {
            let align = (type === 'me') ? 'justify-content-end' : 'justify-content-start';
            let bgClass = (type === 'me') ? 'bg-admin-me' : 'bg-user-other';
            let timeClass = (type === 'me') ? 'text-white-50' : 'text-muted';
            
            let html = `
                <div class="d-flex ${align} mb-3">
                    <div class="message-bubble ${bgClass}">
                        ${text}
                        <div class="chat-timestamp ${timeClass}">${time}</div>
                    </div>
                </div>
            `;
            $('#admin-chat-box').append(html);
            scrollToBottom();
        }
    });
</script>
@endif
@endsection