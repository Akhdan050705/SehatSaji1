@extends('user.layouts.app')

@push('styles')
<style>
    /* --- MODERN CHAT VARIABLES --- */
    :root {
        --chat-bg: #ffffff;
        --chat-primary: #3B8C6E; /* Warna Brand SehatSaji */
        --chat-primary-light: #e6f4f1;
        --chat-gray: #f2f4f7;
        --chat-text: #2d3748;
        --chat-text-light: #718096;
    }

    /* 1. LAYOUT */
    .chat-wrapper {
        background-color: #f7f9fc;
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
    }

    .chat-card {
        width: 100%;
        max-width: 850px;
        background: var(--chat-bg);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 80vh;
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* 2. HEADER */
    .chat-header {
        background: var(--chat-bg);
        padding: 20px 30px;
        display: flex;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #edf2f7;
        z-index: 10;
    }

    .admin-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--chat-primary);
        padding: 2px;
    }

    .status-indicator {
        height: 10px;
        width: 10px;
        background-color: #48bb78;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    /* 3. BODY */
    .chat-body {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
        background-color: var(--chat-bg);
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* Scrollbar Cantik */
    .chat-body::-webkit-scrollbar { width: 6px; }
    .chat-body::-webkit-scrollbar-thumb { background-color: #cbd5e0; border-radius: 10px; }

    /* 4. BUBBLES */
    .message-row {
        display: flex;
        width: 100%;
        margin-bottom: 5px;
    }

    .justify-end { justify-content: flex-end; }
    .justify-start { justify-content: flex-start; }

    .message-bubble {
        max-width: 65%;
        padding: 12px 18px;
        font-size: 15px;
        line-height: 1.5;
        position: relative;
        word-wrap: break-word;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    /* Bubble Saya (Kanan) - Modern Green */
    .bubble-me {
        background: var(--chat-primary); /* Gradient Opsional: linear-gradient(135deg, #3B8C6E, #2a6650) */
        color: white;
        border-radius: 20px 20px 4px 20px; /* Sudut tajam di kanan bawah */
    }

    /* Bubble Admin (Kiri) - Modern Gray */
    .bubble-other {
        background-color: var(--chat-gray);
        color: var(--chat-text);
        border-radius: 20px 20px 20px 4px; /* Sudut tajam di kiri bawah */
    }

    .message-time {
        font-size: 11px;
        margin-top: 5px;
        display: block;
        opacity: 0.8;
        text-align: right;
    }

    /* 5. INPUT AREA */
    .chat-footer {
        padding: 20px;
        background: var(--chat-bg);
        border-top: 1px solid #edf2f7;
    }

    .input-group-custom {
        display: flex;
        align-items: center;
        background: var(--chat-gray);
        border-radius: 30px;
        padding: 5px 10px;
        border: 1px solid transparent;
        transition: 0.3s;
    }

    .input-group-custom:focus-within {
        background: white;
        border-color: var(--chat-primary);
        box-shadow: 0 0 0 3px var(--chat-primary-light);
    }

    .chat-input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 12px 15px;
        outline: none;
        font-size: 15px;
        color: var(--chat-text);
    }

    .btn-send {
        background: var(--chat-primary);
        color: white;
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.2s, background 0.2s;
        margin-right: 5px;
        box-shadow: 0 4px 10px rgba(59, 140, 110, 0.3);
    }

    .btn-send:hover {
        background: #2a6650;
        transform: scale(1.05);
    }

    /* 6. DATE SEPARATOR */
    .date-separator {
        display: flex;
        justify-content: center;
        margin: 20px 0;
        position: relative;
    }
    
    .date-separator::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 1px;
        background: #edf2f7;
        z-index: 1;
    }

    .date-label {
        background-color: #ffffff;
        color: var(--chat-text-light);
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #edf2f7;
        z-index: 2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endpush

@section('content')
<div class="chat-wrapper">
    <div class="chat-card">
        
        {{-- Header --}}
        <div class="chat-header">
            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="admin-avatar" alt="Admin">
            <div class="d-flex flex-column">
                <h5 class="mb-0 fw-bold text-dark">Admin SehatSaji</h5>
                <small class="text-muted d-flex align-items-center mt-1">
                    <span class="status-indicator"></span> Online & Siap Membantu
                </small>
            </div>
        </div>

        {{-- Body --}}
        <div class="chat-body" id="chat-box">
            @if(isset($messages) && count($messages) > 0)
                @php $lastDate = null; @endphp

                @foreach($messages as $msg)
                    @php
                        // Logika Tanggal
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

                        // Logika Tipe Pengirim
                        $isAdmin = stripos($msg->sender_type, 'Admin') !== false;
                        $isMe = !$isAdmin;
                    @endphp

                    {{-- Separator --}}
                    @if($showDate)
                        <div class="date-separator" data-date="{{ $msgDate }}">
                            <span class="date-label">{{ $dateLabel }}</span>
                        </div>
                    @endif

                    {{-- Bubble --}}
                    <div class="message-row {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="message-bubble {{ $isMe ? 'bubble-me' : 'bubble-other' }}">
                            {{ $msg->body }}
                            <span class="message-time">
                                {{ \Carbon\Carbon::parse($msg->created_at)->format('H:i') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
                    <i class="ti ti-messages fs-1 mb-3" style="color: #cbd5e0;"></i>
                    <p>Mulai konsultasi gizi Anda hari ini.</p>
                </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="chat-footer">
            <div class="input-group-custom">
                <input type="text" id="message-input" class="chat-input" placeholder="Tulis pesan Anda..." autocomplete="off">
                <button class="btn-send" id="btn-send">
                    <i class="ti ti-send fs-5"></i>
                </button>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
@vite(['resources/js/app.js'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@if(isset($conversation))
<script>
    const conversationId = "{{ $conversation->id }}";
    let lastRenderedDate = $('.date-separator').last().data('date') || '';
    let lastMessageId = {{ $messages->count() > 0 ? $messages->last()->id : 0 }};
    
    function scrollToBottom() {
        const chatBox = document.getElementById('chat-box');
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

    $(document).ready(function () {
        // AJAX Polling
        setInterval(function() {
            $.ajax({
                url: "/chat/fetch/" + conversationId,
                method: "GET",
                data: { last_id: lastMessageId },
                success: function(response) {
                    if (response.length > 0) {
                        response.forEach(function(msg) {
                            let type = (msg.sender_type.toLowerCase().includes('admin')) ? 'other' : 'me';
                            let dateObj = new Date(msg.created_at);
                            appendMessage(msg.body, type, dateObj);
                            lastMessageId = msg.id;
                        });
                    }
                }
            });
        }, 3000);

        $('#btn-send').click(function() { sendMessage(); });
        $('#message-input').keypress(function(e) {
            if(e.which == 13) sendMessage();
        });

        function sendMessage() {
            let message = $('#message-input').val();
            if(message.trim() == "") return;

            let now = new Date();
            appendMessage(message, 'me', now);
            $('#message-input').val('');

            $.ajax({
                url: "{{ route('chat.send') }}", 
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    conversation_id: conversationId,
                    message: message
                },
                success: function(response) {
                    if(response.message && response.message.id) {
                         lastMessageId = response.message.id;
                    }
                }
            });
        }

        function appendMessage(text, type, dateObj) {
            let justify = (type === 'me') ? 'justify-end' : 'justify-start';
            let bubble = (type === 'me') ? 'bubble-me' : 'bubble-other';
            let timeStr = dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
            let msgDateYmd = getYmdDate(dateObj);
            
            if (msgDateYmd !== lastRenderedDate) {
                let friendlyDate = getFriendlyDate(dateObj);
                let separatorHtml = `<div class="date-separator" data-date="${msgDateYmd}"><span class="date-label">${friendlyDate}</span></div>`;
                $('#chat-box').append(separatorHtml);
                lastRenderedDate = msgDateYmd;
            }

            let html = `
                <div class="message-row ${justify}">
                    <div class="message-bubble ${bubble}">
                        ${text}
                        <span class="message-time">${timeStr}</span>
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