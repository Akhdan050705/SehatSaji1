@extends('utama') 

@section('content')
<style>
    /* --- ADMIN MODERN STYLE --- */
    :root {
        --admin-bg: #f5f7fb;
        --chat-primary: #3B8C6E;
        --chat-bubble-me: #3B8C6E;
        --chat-bubble-other: #ffffff;
    }

    .chat-wrapper {
        background-color: var(--admin-bg);
        min-height: 80vh;
        display: flex;
        padding: 20px;
    }

    /* Card Container */
    .card-chat-admin {
        height: 75vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
    }

    /* Sidebar List */
    .chat-sidebar-header {
        padding: 20px;
        border-bottom: 1px solid #f1f3f5;
        background: #fff;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #f8f9fa;
        transition: 0.2s;
        padding: 15px 20px;
        cursor: pointer;
    }
    
    .list-group-item:hover { background-color: #f8fcfb; }
    
    .active-chat {
        background-color: #e6f4f1 !important; /* Hijau pudar */
        border-left: 4px solid var(--chat-primary);
    }

    /* Chat Area */
    #admin-chat-box {
        background-color: #f8f9fa; /* Abu-abu sangat muda */
        flex: 1;
        overflow-y: auto;
        padding: 30px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .message-bubble {
        position: relative;
        padding: 12px 18px;
        border-radius: 16px;
        font-size: 14.5px;
        line-height: 1.5;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        word-wrap: break-word;
        max-width: 70%;
    }

    /* Admin (Me) - Hijau */
    .bg-admin-me {
        background-color: var(--chat-primary);
        color: white;
        border-radius: 16px 16px 4px 16px;
    }

    /* User (Other) - Putih */
    .bg-user-other {
        background-color: #ffffff;
        color: #2d3748;
        border-radius: 16px 16px 16px 4px;
    }

    .chat-timestamp {
        font-size: 11px;
        margin-top: 5px;
        display: block;
        text-align: right;
        opacity: 0.7;
    }

    /* Input Area */
    .chat-input-area {
        background: #fff;
        padding: 20px;
        border-top: 1px solid #f1f3f5;
    }

    .input-modern-group {
        display: flex;
        gap: 10px;
    }

    .form-control-modern {
        flex: 1;
        background: #f1f3f5;
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 14px;
    }
    
    .form-control-modern:focus {
        background: #fff;
        box-shadow: 0 0 0 2px #e6f4f1;
        outline: none;
    }

    .btn-send-modern {
        background: var(--chat-primary);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0 20px;
        transition: 0.2s;
    }
    
    .btn-send-modern:hover {
        background: #2a6650;
        transform: translateY(-2px);
    }

    /* Date Separator */
    .date-separator {
        display: flex;
        justify-content: center;
        margin: 20px 0;
    }
    .date-label {
        background-color: rgba(0,0,0,0.05);
        color: #718096;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
</style>

<div class="container-fluid chat-wrapper">
    <div class="row w-100 g-0">
        
        {{-- SIDEBAR --}}
        <div class="col-md-4 col-lg-3">
            <div class="card card-chat-admin h-100 rounded-end-0 border-end-0">
                <div class="chat-sidebar-header">
                    <h5 class="mb-0 fw-bold text-dark">Pesan Masuk</h5>
                </div>
                <div class="list-group list-group-flush overflow-auto h-100">
                    @forelse($conversations as $conv)
                        <a href="{{ route('chat.index', $conv->id) }}" 
                           class="list-group-item {{ isset($activeConv) && $activeConv->id == $conv->id ? 'active-chat' : '' }}">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('assets/images/profile/user-1.jpg') }}" width="45" height="45" class="rounded-circle" style="object-fit: cover;">
                                <div class="w-100 overflow-hidden">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold text-truncate" style="font-size: 14px;">{{ $conv->user->nama_lengkap ?? 'User' }}</h6>
                                        <small class="text-muted" style="font-size: 11px;">
                                            {{ $conv->updated_at->format('d M') }}
                                        </small>
                                    </div>
                                    <small class="text-muted text-truncate d-block" style="font-size: 13px;">
                                        {{ $conv->messages->last()->body ?? '...' }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 p-4 text-muted">
                            <i class="ti ti-inbox fs-1 mb-2"></i>
                            <span class="small">Belum ada percakapan</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- MAIN CHAT --}}
        <div class="col-md-8 col-lg-9">
            <div class="card card-chat-admin h-100 rounded-start-0">
                @if(isset($activeConv))
                    {{-- Header --}}
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" width="42" height="42" class="rounded-circle shadow-sm">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $activeConv->user->nama_lengkap ?? 'Pelanggan' }}</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark border">Pelanggan</span>
                                    <small class="text-success fw-bold">• Online</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="card-body overflow-auto" id="admin-chat-box">
                        @php $lastDate = null; @endphp

                        @foreach($messages as $msg)
                            @php 
                                $msgDate = \Carbon\Carbon::parse($msg->created_at)->format('Y-m-d');
                                $showDate = false;

                                if($lastDate != $msgDate) {
                                    $showDate = true;
                                    $lastDate = $msgDate;
                                    
                                    if(\Carbon\Carbon::now()->format('Y-m-d') == $msgDate) {
                                        $dateLabel = "Hari Ini";
                                    } elseif(\Carbon\Carbon::yesterday()->format('Y-m-d') == $msgDate) {
                                        $dateLabel = "Kemarin";
                                    } else {
                                        $dateLabel = \Carbon\Carbon::parse($msgDate)->translatedFormat('d M Y');
                                    }
                                }

                                $isMe = stripos($msg->sender_type, 'Admin') !== false;
                            @endphp
                            
                            @if($showDate)
                                <div class="date-separator" data-date="{{ $msgDate }}">
                                    <span class="date-label">{{ $dateLabel }}</span>
                                </div>
                            @endif

                            <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                                <div class="message-bubble {{ $isMe ? 'bg-admin-me' : 'bg-user-other' }}">
                                    {{ $msg->body }}
                                    <span class="chat-timestamp {{ $isMe ? 'text-white-50' : 'text-muted' }}">
                                        {{ \Carbon\Carbon::parse($msg->created_at)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer --}}
                    <div class="chat-input-area">
                        <div class="input-modern-group">
                            <input type="text" id="admin-input" class="form-control-modern" placeholder="Ketik balasan..." autocomplete="off">
                            <button class="btn-send-modern" id="admin-btn-send" type="button">
                                <i class="ti ti-send fs-4"></i>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="card-body d-flex flex-column align-items-center justify-content-center h-100 bg-light text-center">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/chat-bubble-2872322-2389537.png" width="150" class="mb-3 opacity-50">
                        <h5 class="text-muted">Pilih Percakapan</h5>
                        <p class="text-muted small">Pilih pelanggan di sidebar kiri untuk memulai chat.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@vite(['resources/js/app.js'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@if(isset($activeConv))
<script>
    const conversationId = "{{ $activeConv->id }}";
    let lastRenderedDate = $('.date-separator').last().data('date') || '';
    let lastMessageId = {{ count($messages) > 0 ? $messages->last()->id : 0 }};
    
    function scrollToBottom() {
        const chatBox = document.getElementById('admin-chat-box');
        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollToBottom(); 

    function getFriendlyDate(dateObj) {
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        const d = dateObj.getDate();
        const m = dateObj.toLocaleString('default', { month: 'short' });
        const y = dateObj.getFullYear();
        if (dateObj.toDateString() === today.toDateString()) return "Hari Ini";
        if (dateObj.toDateString() === yesterday.toDateString()) return "Kemarin";
        return `${d} ${m} ${y}`;
    }

    function getYmdDate(dateObj) {
        const offset = dateObj.getTimezoneOffset();
        const localDate = new Date(dateObj.getTime() - (offset*60*1000));
        return localDate.toISOString().split('T')[0];
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Polling
        setInterval(function() {
            $.ajax({
                url: "/admin/chat/fetch/" + conversationId,
                method: "GET",
                data: { last_id: lastMessageId },
                success: function(response) {
                    if (response.length > 0) {
                        response.forEach(function(msg) {
                            let type = (msg.sender_type.toLowerCase().includes('admin')) ? 'me' : 'other';
                            let dateObj = new Date(msg.created_at);
                            appendAdminMessage(msg.body, type, dateObj);
                            lastMessageId = msg.id;
                        });
                    }
                }
            });
        }, 3000);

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

            let now = new Date();
            appendAdminMessage(msg, 'me', now);
            $('#admin-input').val('');

            $.ajax({
                url: "/admin/chat/send", 
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    conversation_id: conversationId,
                    message: msg
                },
                success: function(response) {
                    if(response.message && response.message.id) {
                         lastMessageId = response.message.id;
                    }
                }
            });
        }

        function appendAdminMessage(text, type, dateObj) {
            let align = (type === 'me') ? 'justify-content-end' : 'justify-content-start';
            let bgClass = (type === 'me') ? 'bg-admin-me' : 'bg-user-other';
            let timeStr = dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
            let msgDateYmd = getYmdDate(dateObj);
            
            // Check Date Separator
            if (msgDateYmd !== lastRenderedDate) {
                let friendlyDate = getFriendlyDate(dateObj);
                let separatorHtml = `<div class="date-separator" data-date="${msgDateYmd}"><span class="date-label">${friendlyDate}</span></div>`;
                $('#admin-chat-box').append(separatorHtml);
                lastRenderedDate = msgDateYmd;
            }
            
            let html = `
                <div class="d-flex ${align}">
                    <div class="message-bubble ${bgClass}">
                        ${text}
                        <span class="chat-timestamp text-white-50">${timeStr}</span>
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