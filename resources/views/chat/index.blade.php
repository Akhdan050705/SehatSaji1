@extends('utama')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="chat-admin-container">
            {{-- Panel Kiri: Daftar Percakapan --}}
            <div class="conversation-list-panel">
                <div class="conversation-list-header">
                    <h5 class="mb-0">Message</h5>
                    {{-- Di sini bisa ditambahkan search bar jika perlu --}}
                </div>
                <div class="conversation-list">
                    @forelse($conversations as $conv)
                        <a href="{{ route('admin.chat.index', ['conversation' => $conv->id]) }}" 
                           class="conversation-item {{ optional($activeConversation)->id == $conv->id ? 'active' : '' }}">
                            {{-- Tambahkan gambar profil user --}}
                            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt="User Avatar">
                            <div class="conversation-info">
                                <div class="d-flex justify-content-between">
                                    <p class="name mb-0">{{ $conv->user->nama_lengkap ?? 'User Dihapus' }}</p>
                                    <p class="time text-muted small">{{ $conv->messages->last()->created_at->diffForHumans() ?? '' }}</p>
                                </div>
                                <p class="last-message text-muted mb-0 text-truncate">
                                    {{ $conv->messages->last()->body ?? 'Belum ada pesan' }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="text-center text-muted p-3">Tidak ada percakapan.</p>
                    @endforelse
                </div>
            </div>

            {{-- Panel Kanan: Jendela Chat Aktif --}}
            <div class="chat-main-admin">
                @if($activeConversation)
                    <div class="chat-header-admin">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt="User Avatar" class="me-3">
                            <div>
                                <h6 class="mb-0">{{ $activeConversation->user->nama_lengkap ?? 'User Dihapus' }}</h6>
                                <span class="text-success small">Online</span>
                            </div>
                        </div>
                        {{-- Bisa tambahkan ikon telepon atau lainnya di sini --}}
                    </div>
                    <div id="chat-box-admin" class="chat-box">
                        {{-- Pesan diisi JavaScript --}}
                    </div>
                    <div class="chat-input-admin">
                        <form id="message-form-admin" autocomplete="off">
                            <i class="ti ti-paperclip icon-input"></i>
                            <input type="text" id="message-input-admin" placeholder="Ketik balasan..." class="form-control">
                            <button type="submit" class="btn btn-primary"><i class="ti ti-send"></i></button>
                        </form>
                    </div>
                @else
                    <div class="chat-placeholder">
                        <i class="ti ti-messages"></i>
                        <p>Pilih percakapan untuk memulai chat.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Kode JavaScript Anda dari prompt sebelumnya sudah benar, tidak perlu diubah --}}
{{-- Cukup salin kembali seluruh script Anda ke sini --}}
@if($activeConversation)
<script>
    window.Echo = new Echo({ broadcaster: 'pusher', key: '{{ env('VITE_PUSHER_APP_KEY') }}', cluster: '{{ env('VITE_PUSHER_APP_CLUSTER') }}', forceTLS: true });
    const adminId = {{ session('admin_id', 'null') }};
    const conversationId = {{ $activeConversation->id ?? 'null' }};
    const chatBoxAdmin = document.getElementById('chat-box-admin');
    const messageFormAdmin = document.getElementById('message-form-admin');
    const messageInputAdmin = document.getElementById('message-input-admin');
    function appendAdminMessage(message) {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message-bubble');
        messageElement.innerText = message.body;
        if ((message.sender_type === 'App\\Models\\User' && message.sender_id === adminId) || (message.sender_type === 'admin_optimistic')) {
            messageElement.classList.add('message-sent');
        } else {
            messageElement.classList.add('message-received');
        }
        chatBoxAdmin.appendChild(messageElement);
        chatBoxAdmin.scrollTop = chatBoxAdmin.scrollHeight;
    }
    axios.get(`/chat/${conversationId}/messages`).then(response => {
        chatBoxAdmin.innerHTML = '';
        response.data.reverse().forEach(msg => appendAdminMessage(msg));
    });
    window.Echo.private('chat.' + conversationId)
        .listen('MessageSent', (e) => {
            if (e.message.sender_type !== 'App\\Models\\User' || e.message.sender_id !== adminId) {
                appendAdminMessage(e.message);
            }
        });
    messageFormAdmin.addEventListener('submit', e => {
        e.preventDefault();
        if (messageInputAdmin.value) {
            const messageBody = messageInputAdmin.value;
            appendAdminMessage({ body: messageBody, sender_id: adminId, sender_type: 'admin_optimistic' });
            axios.post(`/chat/${conversationId}/messages`, { message: messageBody });
            messageInputAdmin.value = '';
        }
    });
</script>
@endif
@endsection