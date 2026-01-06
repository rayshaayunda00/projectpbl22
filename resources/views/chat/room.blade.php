@extends('layouts.app')

@section('title', 'Chat dengan Admin')

@section('styles')
<style>
    :root {
        --primary: #8B0000;
        --primary-dark: #5a0000;
        --primary-light: #a52a2a;
        --customer-bubble: #8B0000;
        --admin-bubble: #f1f3f4;
        --text-dark: #202124;
        --text-light: #5f6368;
        --border: #e0e0e0;
        --shadow: rgba(0, 0, 0, 0.1);
        --success: #28a745;
        --warning: #ffc107;
        --cream: #FFF8F0;
        --gray-light: #f8f9fa;
    }

    .chat-container {
        height: 75vh;
        display: flex;
        flex-direction: column;
        background: #f8f9fa;
        border-radius: 20px;
        overflow: hidden;
        margin: 2rem auto;
        max-width: 1000px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    }

    .chat-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        padding: 30px;
        border-bottom: none;
        color: white;
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.15);
    }

    .chat-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 1.8rem;
        text-align: center;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 25px;
        background: var(--cream);
    }

    .message-group-wrapper {
        display: flex;
        align-items: flex-end;
        max-width: 100%;
        margin-bottom: 0.5rem;
    }

    .message-group-wrapper.customer {
        justify-content: flex-end;
    }

    .message-group-wrapper.admin {
        justify-content: flex-start;
    }

    .message-group {
        display: flex;
        flex-direction: column;
        max-width: 70%;
    }

    .message-bubble {
        padding: 12px 16px;
        border-radius: 20px;
        position: relative;
        word-wrap: break-word;
        margin-bottom: 2px;
        animation: fadeIn 0.3s ease-in;
        line-height: 1.4;
        font-size: 0.95rem;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message-bubble.customer {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-bottom-right-radius: 8px;
    }

    .message-bubble.admin {
        background: white;
        color: var(--text-dark);
        border: 2px solid rgba(139, 0, 0, 0.08);
        border-bottom-left-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .message-time {
        font-size: 0.75rem;
        opacity: 0.8;
        text-align: right;
        margin-top: 4px;
        display: block;
    }

    .message-bubble.admin .message-time {
        text-align: left;
        color: var(--text-light);
    }

    .message-bubble.customer .message-time {
        color: rgba(255, 255, 255, 0.9);
    }

    .message-status {
        font-size: 0.6rem;
        margin-left: 4px;
    }

    .avatar-container {
        display: flex;
        align-items: flex-end;
        margin: 0 8px;
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid white;
        box-shadow: 0 2px 8px var(--shadow);
    }

    .admin-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: bold;
        border: 2px solid white;
        box-shadow: 0 2px 8px var(--shadow);
    }

    .chat-input-container {
        background: white;
        padding: 25px;
        border-top: 2px solid rgba(139, 0, 0, 0.08);
    }

    .message-input-container {
        display: flex;
        gap: 15px;
        align-items: flex-end;
    }

    .message-input {
        flex: 1;
        border: 2px solid rgba(139, 0, 0, 0.08);
        border-radius: 20px;
        padding: 15px 20px;
        resize: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: var(--cream);
        max-height: 120px;
        font-family: inherit;
    }

    .message-input:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
    }

    .send-button {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 50%;
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.2);
    }

    .send-button:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3);
    }

    .send-button:disabled {
        background: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
        opacity: 0.7;
    }

    /* Custom scrollbar */
    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 10px;
    }

    .date-divider {
        text-align: center;
        margin: 20px 0;
        position: relative;
    }

    .date-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: rgba(139, 0, 0, 0.1);
        z-index: 1;
    }

    .date-divider span {
        background: var(--cream);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        color: var(--primary);
        position: relative;
        z-index: 2;
        border: 1px solid rgba(139, 0, 0, 0.1);
        font-weight: 600;
    }

    .typing-indicator {
        align-self: flex-start;
        background: white;
        padding: 12px 16px;
        border-radius: 20px;
        border-bottom-left-radius: 8px;
        border: 2px solid rgba(139, 0, 0, 0.08);
        display: none;
        max-width: 80px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .typing-dots {
        display: flex;
        gap: 4px;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background: var(--primary);
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes typing {
        0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== CHAT CONTAINER MOBILE ========== */
        .chat-container {
            height: calc(100vh - 140px) !important;
            margin: 0 auto !important;
            border-radius: 16px !important;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            max-width: 100% !important;
            width: 100%;
        }
        
        /* ========== CHAT HEADER MOBILE ========== */
        .chat-header {
            padding: 25px 20px !important;
        }
        
        .chat-header h2 {
            font-size: 1.5rem !important;
        }
        
        /* ========== CHAT MESSAGES MOBILE ========== */
        .chat-messages {
            padding: 20px !important;
        }
        
        /* ========== MESSAGE GROUP MOBILE ========== */
        .message-group {
            max-width: 85% !important;
        }
        
        .message-bubble {
            padding: 10px 14px !important;
            font-size: 0.9rem !important;
            border-radius: 18px !important;
        }
        
        /* ========== AVATAR MOBILE ========== */
        .customer-avatar,
        .admin-avatar {
            width: 32px !important;
            height: 32px !important;
        }
        
        .avatar-container {
            margin: 0 6px !important;
        }
        
        /* ========== CHAT INPUT MOBILE ========== */
        .chat-input-container {
            padding: 20px !important;
        }
        
        .message-input-container {
            gap: 12px !important;
        }
        
        .message-input {
            padding: 12px 16px !important;
            font-size: 0.9rem !important;
            border-radius: 18px !important;
            border-width: 1.5px;
        }
        
        .message-input:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
        }
        
        .send-button {
            width: 48px !important;
            height: 48px !important;
            font-size: 1rem !important;
        }
        
        .send-button:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.25);
        }
        
        /* ========== DATE DIVIDER MOBILE ========== */
        .date-divider {
            margin: 15px 0 !important;
        }
        
        .date-divider span {
            padding: 6px 12px !important;
            font-size: 0.75rem !important;
        }
        
        /* ========== TYPING INDICATOR MOBILE ========== */
        .typing-indicator {
            padding: 10px 14px !important;
            max-width: 70px !important;
        }
        
        .typing-dot {
            width: 6px !important;
            height: 6px !important;
        }
        
        /* Compact spacing untuk mobile */
        .mb-3 { margin-bottom: 0.4rem !important; }
        .mb-4 { margin-bottom: 0.6rem !important; }
        .mb-2 { margin-bottom: 0.2rem !important; }
        .mb-1 { margin-bottom: 0.1rem !important; }
        
        .p-4 { padding: 12px !important; }
        .p-3 { padding: 6px !important; }
        .mx-3 { margin-left: 0.4rem !important; margin-right: 0.4rem !important; }
        .ms-3 { margin-left: 0.4rem !important; }
        
        .gap-2 { gap: 3px !important; }
    }
    
    /* Mobile kecil (max-width: 576px) */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        /* ========== CHAT CONTAINER MOBILE KECIL ========== */
        .chat-container {
            height: calc(100vh - 120px) !important;
            border-radius: 14px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }
        
        /* ========== CHAT HEADER MOBILE KECIL ========== */
        .chat-header {
            padding: 20px 16px !important;
        }
        
        .chat-header h2 {
            font-size: 1.3rem !important;
        }
        
        /* ========== CHAT MESSAGES MOBILE KECIL ========== */
        .chat-messages {
            padding: 16px !important;
        }
        
        /* ========== MESSAGE GROUP MOBILE KECIL ========== */
        .message-group {
            max-width: 90% !important;
        }
        
        .message-bubble {
            padding: 8px 12px !important;
            font-size: 0.85rem !important;
            border-radius: 16px !important;
        }
        
        /* ========== AVATAR MOBILE KECIL ========== */
        .customer-avatar,
        .admin-avatar {
            width: 28px !important;
            height: 28px !important;
        }
        
        /* ========== CHAT INPUT MOBILE KECIL ========== */
        .chat-input-container {
            padding: 16px !important;
        }
        
        .message-input-container {
            gap: 10px !important;
        }
        
        .message-input {
            padding: 10px 14px !important;
            font-size: 0.85rem !important;
            border-radius: 16px !important;
        }
        
        .send-button {
            width: 44px !important;
            height: 44px !important;
            font-size: 0.9rem !important;
        }
        
        /* ========== DATE DIVIDER MOBILE KECIL ========== */
        .date-divider {
            margin: 12px 0 !important;
        }
        
        .date-divider span {
            padding: 4px 10px !important;
            font-size: 0.7rem !important;
        }
        
        .message-time {
            font-size: 0.7rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== CHAT CONTAINER MOBILE EKSTRA KECIL ========== */
        .chat-container {
            height: calc(100vh - 100px) !important;
            border-radius: 12px !important;
        }
        
        /* ========== CHAT HEADER MOBILE EKSTRA KECIL ========== */
        .chat-header {
            padding: 18px 14px !important;
        }
        
        .chat-header h2 {
            font-size: 1.2rem !important;
        }
        
        /* ========== CHAT MESSAGES MOBILE EKSTRA KECIL ========== */
        .chat-messages {
            padding: 14px !important;
        }
        
        /* ========== MESSAGE BUBBLE MOBILE EKSTRA KECIL ========== */
        .message-bubble {
            padding: 6px 10px !important;
            font-size: 0.8rem !important;
            border-radius: 14px !important;
        }
        
        /* ========== AVATAR MOBILE EKSTRA KECIL ========== */
        .customer-avatar,
        .admin-avatar {
            width: 24px !important;
            height: 24px !important;
        }
        
        .avatar-container {
            margin: 0 4px !important;
        }
        
        /* ========== CHAT INPUT MOBILE EKSTRA KECIL ========== */
        .chat-input-container {
            padding: 14px !important;
        }
        
        .message-input {
            padding: 8px 12px !important;
            font-size: 0.8rem !important;
            border-radius: 14px !important;
            border-width: 1px;
        }
        
        .send-button {
            width: 40px !important;
            height: 40px !important;
            font-size: 0.8rem !important;
        }
    }

    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .send-button:hover:not(:disabled) {
            transform: none;
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.2);
        }
        
        .send-button:active:not(:disabled) {
            transform: scale(0.95);
        }
        
        .message-input:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
        }
    }

    /* Landscape mobile optimization */
    @media (max-height: 600px) and (orientation: landscape) {
        .chat-container {
            height: 90vh !important;
            margin: 10px auto !important;
        }
        
        .chat-header {
            padding: 15px 20px !important;
        }
        
        .chat-messages {
            padding: 15px !important;
        }
        
        .chat-input-container {
            padding: 15px !important;
        }
        
        .message-bubble {
            padding: 8px 12px !important;
        }
        
        /* Reduce spacing in landscape */
        .date-divider {
            margin: 10px 0 !important;
        }
        
        .message-group-wrapper {
            margin-bottom: 0.3rem !important;
        }
    }

    /* Existing compatibility styles */
    @media (max-width: 768px) {
        .message-input-container {
            gap: 0.75rem;
        }
        
        .message-group {
            max-width: 85%;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="chat-container">
                <!-- Chat Header -->
                <div class="chat-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="admin-avatar">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Admin - {{ $chat->admin->name ?? 'Admin' }}</h6>
                                <small class="text-muted">
                                    @if($chat->is_resolved)
                                    <span class="badge bg-success">Selesai</span>
                                    @else
                                    <span class="badge bg-warning">Belum Selesai</span>
                                    @endif
                                </small>
                            </div>
                        </div>
                        
                    </div>
                </div>

               <!-- Chat Messages -->
                <div class="chat-messages" id="chatMessages">
                    @if($chat->product && !$chat->messages->count())
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-shopping-bag fa-2x mb-3 opacity-50"></i>
                        <p>Chat tentang produk: <strong>{{ $chat->product->nama_produk }}</strong></p>
                        <small>Mulai percakapan dengan admin</small>
                    </div>
                    @endif

                    @php
                        $currentDate = null;
                        $isFirstMessage = true;
                    @endphp

                    @foreach($chat->messages->sortBy('created_at') as $message)
                        @php
                            // Jika ini pesan pertama, tampilkan "Hari Ini" meskipun created_at lama
                            if ($isFirstMessage) {
                                $displayDate = 'Hari Ini';
                                $currentDate = now()->format('Y-m-d');
                                $isFirstMessage = false;
                            } else {
                                $messageDate = $message->created_at->format('Y-m-d');
                                $today = now()->format('Y-m-d');
                                $yesterday = now()->subDay()->format('Y-m-d');
                                
                                if ($messageDate === $today) {
                                    $displayDate = 'Hari Ini';
                                } elseif ($messageDate === $yesterday) {
                                    $displayDate = 'Kemarin';
                                } else {
                                    $displayDate = $message->created_at->format('d M Y');
                                }
                            }
                        @endphp

                        @if($currentDate !== ($isFirstMessage ? now()->format('Y-m-d') : $message->created_at->format('Y-m-d')))
                            @php 
                                $currentDate = $isFirstMessage ? now()->format('Y-m-d') : $message->created_at->format('Y-m-d');
                            @endphp
                            <div class="date-divider">
                                <span>{{ $displayDate }}</span>
                            </div>
                        @endif

                        @php
                            $isCustomer = $message->sender_id === Auth::id();
                        @endphp

                        <div class="message-group-wrapper {{ $isCustomer ? 'customer' : 'admin' }}">
                            @if(!$isCustomer)
                            <div class="avatar-container">
                                <div class="admin-avatar">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                            </div>
                            @endif
                            
                            <div class="message-group">
                                <div class="message-bubble {{ $isCustomer ? 'customer' : 'admin' }}">
                                    <div class="message-content">
                                        {!! nl2br(e($message->message)) !!}
                                    </div>
                                    <div class="message-time">
                                        <!-- Tampilkan waktu sekarang untuk pesan pertama admin jika chat baru dibuat -->
                                        @if($loop->first && !$isCustomer && $chat->created_at->isToday())
                                            {{ now()->format('H:i') }}
                                        @else
                                            {{ $message->created_at->format('H:i') }}
                                        @endif
                                        @if(!$isCustomer && $message->is_read)
                                        <span class="message-status">✓✓</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            @if($isCustomer)
                            <div class="avatar-container">
                                <img src="{{ Auth::user()->photo ? asset('uploads/profile/' . Auth::user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=8B0000&color=fff&size=100' }}" 
                                     class="customer-avatar" 
                                     alt="{{ Auth::user()->name }}"
                                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8B0000&color=fff&size=100'">
                            </div>
                            @endif
                        </div>
                    @endforeach

                    <!-- Typing Indicator -->
                    <div class="message-group-wrapper admin" id="typingIndicatorWrapper" style="display: none;">
                        <div class="avatar-container">
                            <div class="admin-avatar">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                        <div class="message-group">
                            <div class="message-bubble admin">
                                <div class="typing-dots">
                                    <div class="typing-dot"></div>
                                    <div class="typing-dot"></div>
                                    <div class="typing-dot"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="chat-input-container">
                    <form action="{{ route('chat.send') }}" method="POST" id="messageForm">
                        @csrf
                        <input type="hidden" name="chat_id" value="{{ $chat->id }}" id="chatId">
                        
                        <div class="message-input-container">
                            <textarea name="message" 
                                      class="form-control message-input" 
                                      placeholder="Ketik pesan Anda..." 
                                      rows="1"
                                      id="messageInput"
                                      oninput="autoResize(this)"
                                      maxlength="1000"></textarea>
                            <button type="submit" class="btn send-button" id="sendButton">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="mt-2 d-flex justify-content-between align-items-center px-1">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Enter untuk kirim, Shift+Enter untuk baris baru
                            </small>
                            <small class="text-muted" id="charCount">0/1000</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBox = document.getElementById('chatMessages');
        const messageForm = document.getElementById('messageForm');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const typingIndicator = document.getElementById('typingIndicatorWrapper');
        const chatId = document.getElementById('chatId').value;
        
        // Auto resize textarea
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
            
            // Update character count
            const charCount = textarea.value.length;
            document.getElementById('charCount').textContent = `${charCount}/1000`;
        }
        
        // Scroll to bottom of chat
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Show typing indicator
        function showTypingIndicator() {
            const indicator = document.getElementById('typingIndicatorWrapper');
            indicator.style.display = 'flex';
            scrollToBottom();
        }
        
        // Hide typing indicator
        function hideTypingIndicator() {
            const indicator = document.getElementById('typingIndicatorWrapper');
            indicator.style.display = 'none';
        }
        
        // Add message to chat
        function addMessageToChat(message, isCustomer = true) {
            const chatMessages = document.getElementById('chatMessages');
            const now = new Date();
            const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                              now.getMinutes().toString().padStart(2, '0');
            
            // Create new message
            const messageGroupWrapper = document.createElement('div');
            messageGroupWrapper.className = `message-group-wrapper ${isCustomer ? 'customer' : 'admin'}`;
            
            const avatarHtml = isCustomer ? 
                `<div class="avatar-container">
                    <img src="{{ Auth::user()->photo ? asset('uploads/profile/' . Auth::user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=8B0000&color=fff&size=100' }}" 
                         class="customer-avatar" 
                         alt="{{ Auth::user()->name }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8B0000&color=fff&size=100'">
                </div>` :
                `<div class="avatar-container">
                    <div class="admin-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>`;
            
            const messageGroupHtml = `
                <div class="message-group">
                    <div class="message-bubble ${isCustomer ? 'customer' : 'admin'}">
                        <div class="message-content">${message}</div>
                        <div class="message-time">
                            ${timeString}
                            ${!isCustomer ? '<span class="message-status">✓✓</span>' : ''}
                        </div>
                    </div>
                </div>
            `;
            
            messageGroupWrapper.innerHTML = isCustomer ? 
                avatarHtml + messageGroupHtml : 
                messageGroupHtml + avatarHtml;
            
            // Remove typing indicator if present
            hideTypingIndicator();
            
            // Add message
            chatMessages.appendChild(messageGroupWrapper);
            scrollToBottom();
            
            return messageGroupWrapper;
        }
        
        // Handle form submission
        messageForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const message = messageInput.value.trim();
            console.log('Message to send:', message);
            
            if (message === '') {
                alert('Pesan tidak boleh kosong');
                return;
            }
            
            // Disable input and button while sending
            messageInput.disabled = true;
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            // Create temporary message bubble
            const tempMessageElement = addMessageToChat(message, true);
            tempMessageElement.style.opacity = '0.7';
            
            try {
                const formData = new FormData();
                formData.append('_token', document.querySelector('input[name="_token"]').value);
                formData.append('chat_id', chatId);
                formData.append('message', message);
                
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Make temporary message permanent
                    tempMessageElement.style.opacity = '1';
                    
                    // Clear input
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    document.getElementById('charCount').textContent = '0/1000';
                    
                    // Simulate admin typing after 2 seconds
                    setTimeout(() => {
                        showTypingIndicator();
                        setTimeout(hideTypingIndicator, 2000);
                    }, 2000);
                    
                } else {
                    throw new Error(data.error || 'Failed to send message');
                }
                
            } catch (error) {
                console.error('Fetch error:', error);
                // Remove temporary message if error
                tempMessageElement.remove();
                alert('Gagal mengirim pesan: ' + error.message);
            } finally {
                // Enable input and button
                messageInput.disabled = false;
                sendButton.disabled = false;
                sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
                messageInput.focus();
            }
        });
        
        // Enter key to send (but allow Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                messageForm.dispatchEvent(new Event('submit'));
            }
        });

        // Auto-focus message input and scroll to bottom on load
        document.addEventListener('DOMContentLoaded', function() {
            const messageInput = document.getElementById('messageInput');
            if (messageInput) {
                messageInput.focus();
            }
            scrollToBottom();
        });
    });
</script>
@endsection