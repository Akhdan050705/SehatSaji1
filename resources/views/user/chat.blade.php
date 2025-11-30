<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat - SehatSaji</title>
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <style>
        /* Tambahan style untuk memastikan body full height */
        html, body { height: 100%; margin: 0; }
        .user-chat-body { height: 100%; }
    </style>
</head>
<body>

<div class="user-chat-body">
    <div class="user-chat-container">
        <div class="consultant-sidebar">
            <img src="{{ asset('user/images/doctor-profile.png') }}" alt="Foto Konsultan">
            <h3>Dr. Rina Anggraini</h3>
            <p>Ahli Gizi Klinis</p>
            <a href="{{ route('user.home') }}" class="selesai-btn">Selesai</a>
        </div>
        <div class="user-chat-main">
            <div id="chat-box" class="chat-box">
                {{-- Pesan akan diisi oleh JavaScript --}}
            </div>
            <div class="chat-input-admin">
                <form id="message-form" autocomplete="off">
                    <input type="text" id="message-input" placeholder="Kirim Pesan...." class="form-control">
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.2/dist/echo.iife.js"></script>

<script>
    const csrfToken = document.head.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.content;
    }

    const userId = {{ session('pelanggan_id', 'null') }};
    const conversationId = {{ $conversation->id ?? 'null' }};
    
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ env('VITE_PUSHER_APP_KEY') }}',
        cluster: '{{ env('VITE_PUSHER_APP_CLUSTER') }}',
        forceTLS: true
        enabledTransports: ['wss', 'xhr_streaming', 'xhr_polling']
    });

    const chatBox = document.getElementById('chat-box');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    
    function appendMessage(message) {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message-bubble');
        messageElement.innerText = message.body;

        // PERBAIKAN LOGIKA POSISI KANAN-KIRI
        if ((message.sender_type === 'App\\Models\\Pelanggan' && message.sender_id === userId) || (message.sender_type === 'user_optimistic')) {
            messageElement.classList.add('message-sent');
        } else {
            messageElement.classList.add('message-received');
        }
        chatBox.appendChild(messageElement);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    if(userId && conversationId) {
        axios.get(`/chat/${conversationId}/messages`).then(response => {
            // PERBAIKAN URUTAN PESAN
            response.data.reverse().forEach(msg => appendMessage(msg));
        });

        window.Echo.private('chat.' + conversationId)
            .listen('MessageSent', (e) => {
                if (e.message.sender_type !== 'App\\Models\\Pelanggan' || e.message.sender_id !== userId) {
                    appendMessage(e.message);
                }
            });

        messageForm.addEventListener('submit', e => {
            e.preventDefault();
            if (messageInput.value) {
                const messageBody = messageInput.value;
                // Menggunakan 'user_optimistic' agar mudah dibedakan
                appendMessage({ body: messageBody, sender_id: userId, sender_type: 'user_optimistic' });
                axios.post(`/chat/${conversationId}/messages`, { message: messageBody });
                messageInput.value = '';
            }
        });
    }
</script>
</body>
</html>