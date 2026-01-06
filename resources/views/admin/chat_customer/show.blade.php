@extends('layouts.admin')

@section('title', 'Chat dengan ' . $chat->user->name)

@section('styles')
<style>
    :root {
        --primary: #8B0000;
        --primary-dark: #5a0000;
        --primary-light: #a52a2a;
        --admin-bubble: #8B0000;
        --customer-bubble: #f1f3f4;
        --text-dark: #202124;
        --text-light: #5f6368;
        --border: #e0e0e0;
        --shadow: rgba(0, 0, 0, 0.1);
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
        --info: #17a2b8;
    }

    .chat-container {
        height: 75vh;
        display: flex;
        flex-direction: column;
        background: #f8f9fa;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
    }

    /* ========== CHAT HEADER STYLES ========== */
    .chat-header {
        background: white;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        box-shadow: 0 2px 8px var(--shadow);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .chat-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
        min-width: 0; /* Untuk text truncate */
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .user-info {
        min-width: 0; /* Untuk text truncate */
    }

    .user-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    .user-contact {
        font-size: 0.85rem;
        color: var(--text-light);
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }

    .user-contact-separator {
        color: var(--border);
        font-size: 0.8rem;
    }

    .product-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        display: flex;
        flex-direction: column;
        min-width: 200px;
        max-width: 250px;
    }

    .product-label {
        font-size: 0.75rem;
        opacity: 0.9;
        margin-bottom: 0.25rem;
    }

    .product-name {
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .status-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .status-badge.resolved {
        background: var(--success);
        color: white;
    }

    .status-badge.unresolved {
        background: var(--warning);
        color: var(--text-dark);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .customer-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: 0 2px 8px var(--shadow);
        flex-shrink: 0;
    }

    /* ========== TAMPILAN DESKTOP ========== */
    @media (min-width: 992px) {
        .chat-header-content {
            flex-wrap: nowrap;
        }
        
        .header-left {
            flex: 0 1 auto;
        }
        
        .user-name {
            max-width: 180px;
        }
    }

    /* ========== TAMPILAN TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        .chat-header {
            padding: 0.9rem 1.25rem;
        }
        
        .chat-header-content {
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        
        .header-left {
            flex: 1 0 100%;
            justify-content: space-between;
        }
        
        .header-right {
            flex: 1 0 100%;
            justify-content: space-between;
            gap: 0.75rem;
        }
        
        .user-name {
            max-width: 150px;
        }
        
        .product-card {
            min-width: 180px;
            max-width: 200px;
            order: 1;
        }
        
        .status-actions {
            order: 2;
        }
        
        .customer-avatar {
            width: 42px;
            height: 42px;
        }
    }

    /* ========== TAMPILAN MOBILE (max-width: 768px) ========== */
    @media (max-width: 768px) {
        .chat-header {
            padding: 0.75rem 1rem;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-size: 1rem;
            max-width: 120px;
        }
        
        .user-contact {
            font-size: 0.8rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .user-contact-separator {
            display: none;
        }
        
        .product-card {
            min-width: 160px;
            padding: 0.6rem 0.8rem;
        }
        
        .product-label {
            font-size: 0.7rem;
        }
        
        .product-name {
            font-size: 0.8rem;
        }
        
        .status-badge {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }
        
        .customer-avatar {
            width: 38px;
            height: 38px;
        }
        
        .action-buttons {
            gap: 0.25rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        .btn-sm i {
            font-size: 0.8rem;
        }
    }

    /* ========== TAMPILAN SMALL MOBILE (max-width: 576px) ========== */
    @media (max-width: 576px) {
        .chat-header {
            padding: 0.6rem 0.8rem;
        }
        
        .header-right {
            flex-direction: column;
            align-items: stretch;
            gap: 0.5rem;
        }
        
        .product-card {
            min-width: auto;
            max-width: none;
            width: 100%;
            padding: 0.5rem 0.75rem;
            order: 0;
        }
        
        .status-actions {
            justify-content: space-between;
            width: 100%;
            order: 1;
        }
        
        .user-name {
            max-width: 100px;
            font-size: 0.95rem;
        }
        
        .customer-avatar {
            width: 36px;
            height: 36px;
        }
        
        .btn-group {
            display: flex;
            width: 100%;
        }
        
        .btn-group .btn {
            flex: 1;
            justify-content: center;
        }
    }

    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        .chat-header {
            padding: 0.5rem 0.6rem;
        }
        
        .header-left {
            gap: 0.75rem;
        }
        
        .user-name {
            max-width: 80px;
            font-size: 0.9rem;
        }
        
        .user-contact {
            font-size: 0.75rem;
        }
        
        .customer-avatar {
            width: 32px;
            height: 32px;
            border-width: 2px;
        }
        
        .status-badge {
            padding: 0.3rem 0.6rem;
            font-size: 0.75rem;
        }
    }

    /* ========== CHAT MESSAGES STYLES (tidak berubah) ========== */
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
        background: #f8f9fa;
    }

    .message-group-wrapper {
        display: flex;
        align-items: flex-end;
        max-width: 100%;
        margin-bottom: 0.5rem;
    }

    .message-group-wrapper.admin {
        justify-content: flex-end;
    }

    .message-group-wrapper.customer {
        justify-content: flex-start;
    }

    .message-group {
        display: flex;
        flex-direction: column;
        max-width: 70%;
    }

    .message-bubble {
        padding: 8px 12px;
        border-radius: 18px;
        position: relative;
        word-wrap: break-word;
        margin-bottom: 2px;
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message-bubble.admin {
        background: var(--admin-bubble);
        color: white;
        border-bottom-right-radius: 4px;
    }

    .message-bubble.customer {
        background: white;
        color: var(--text-dark);
        border: 1px solid var(--border);
        border-bottom-left-radius: 4px;
        box-shadow: 0 1px 2px var(--shadow);
    }

    .message-content {
        margin-bottom: 2px;
        line-height: 1.4;
        font-size: 0.9rem;
    }

    .message-time {
        font-size: 0.7rem;
        opacity: 0.7;
        text-align: right;
        margin-top: 2px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
    }

    .message-bubble.customer .message-time {
        text-align: left;
        justify-content: flex-start;
    }

    .message-status {
        font-size: 0.6rem;
        display: inline-flex;
        align-items: center;
    }

    .avatar-container {
        display: flex;
        align-items: flex-end;
        margin: 0 8px;
    }

    .admin-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        border: 2px solid white;
        box-shadow: 0 2px 4px var(--shadow);
    }

    .chat-input-container {
        background: white;
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        position: sticky;
        bottom: 0;
        z-index: 100;
    }

    .message-input-container {
        display: flex;
        gap: 0.75rem;
        align-items: flex-end;
    }

    .message-input {
        flex: 1;
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 0.75rem 1.25rem;
        resize: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
        max-height: 120px;
    }

    .message-input:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
    }

    .send-button {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 50%;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .send-button:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: scale(1.05);
    }

    .send-button:disabled {
        background: var(--text-light);
        cursor: not-allowed;
        transform: none;
    }

    .typing-indicator {
        align-self: flex-start;
        background: white;
        padding: 8px 12px;
        border-radius: 18px;
        border-bottom-left-radius: 4px;
        border: 1px solid var(--border);
        display: none;
        max-width: 80px;
        margin-bottom: 0.5rem;
    }

    .typing-dots {
        display: flex;
        gap: 3px;
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        background: var(--text-light);
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes typing {
        0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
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
        margin: 1rem 0;
        position: relative;
    }

    .date-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: var(--border);
        z-index: 1;
    }

    .date-divider span {
        background: #f8f9fa;
        padding: 0.25rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        color: var(--text-light);
        position: relative;
        z-index: 2;
        border: 1px solid var(--border);
    }
    
    /* Responsive untuk chat messages */
    @media (max-width: 768px) {
        .chat-container {
            height: calc(100vh - 160px);
        }
        
        .chat-messages {
            padding: 0.8rem;
        }
        
        .message-group {
            max-width: 85%;
        }
        
        .message-bubble {
            padding: 6px 10px;
            border-radius: 16px;
        }
        
        .message-content {
            font-size: 0.85rem;
        }
        
        .message-time {
            font-size: 0.65rem;
        }
        
        .avatar-container {
            margin: 0 6px;
        }
        
        .admin-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.65rem;
        }
    }
    
    @media (max-width: 576px) {
        .chat-container {
            height: calc(100vh - 140px);
        }
        
        .chat-messages {
            padding: 0.6rem;
        }
        
        .message-group {
            max-width: 90%;
        }
        
        .message-content {
            font-size: 0.82rem;
        }
        
        .message-time {
            font-size: 0.6rem;
        }
        
        .admin-avatar {
            width: 24px;
            height: 24px;
            font-size: 0.6rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0 text-primary">
                    <i class="fas fa-comments me-2"></i>Chat dengan Customer
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.chats.index') }}">Chat</a></li>
                        <li class="breadcrumb-item active">{{ $chat->user->name }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="chat-container">
                        <!-- Chat Header -->
                        <div class="chat-header">
                            <div class="chat-header-content">
                                <div class="header-left">
                                    <img src="{{ $chat->user->photo ? asset('uploads/profile/' . $chat->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                         class="customer-avatar" 
                                         alt="{{ $chat->user->name }}"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=8B0000&color=fff&size=100'">
                                    <div class="user-info">
                                        <div class="user-name">{{ $chat->user->name }}</div>
                                        <div class="user-contact">
                                            <span>{{ $chat->user->email }}</span>
                                            @if($chat->user->phone)
                                            <span class="user-contact-separator">•</span>
                                            <span>{{ $chat->user->phone }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="header-right">
                                    @if($chat->product)
                                    <div class="product-card">
                                        <div class="product-label">Produk:</div>
                                        <div class="product-name">{{ $chat->product->nama_produk }}</div>
                                    </div>
                                    @endif
                                    
                                    <div class="status-actions">
                                        <span class="status-badge {{ $chat->is_resolved ? 'resolved' : 'unresolved' }}">
                                            {{ $chat->is_resolved ? '✓ Selesai' : '● Belum Selesai' }}
                                        </span>
                                        
                                        <div class="action-buttons">
                                            @if($chat->is_resolved)
                                            <form action="{{ route('admin.chats.unresolve', $chat) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-times me-1"></i> Buka Kembali
                                                </button>
                                            </form>
                                            @else
                                            <form action="{{ route('admin.chats.resolve', $chat) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check me-1"></i> Tandai Selesai
                                                </button>
                                            </form>
                                            @endif
                                            
                                            <a href="{{ route('admin.customers.show', $chat->user) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Lihat Profil Customer">
                                                <i class="fas fa-user"></i>
                                            </a>
                                        </div>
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
                                <small>Mulai percakapan dengan customer</small>
                            </div>
                            @endif

                            @php
                                $currentDate = null;
                            @endphp

                            @foreach($chat->messages->sortBy('created_at') as $message)
                                @php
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
                                @endphp

                                @if($currentDate !== $messageDate)
                                    @php $currentDate = $messageDate @endphp
                                    <div class="date-divider">
                                        <span>{{ $displayDate }}</span>
                                    </div>
                                @endif

                                @php
                                    $isAdmin = $message->sender->role === 'admin';
                                @endphp

                                <div class="message-group-wrapper {{ $isAdmin ? 'admin' : 'customer' }}">
                                    @if(!$isAdmin)
                                    <div class="avatar-container">
                                        <img src="{{ $chat->user->photo ? asset('uploads/profile/' . $chat->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                             class="customer-avatar" 
                                             alt="{{ $chat->user->name }}"
                                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=8B0000&color=fff&size=100'">
                                    </div>
                                    @endif
                                    
                                    <div class="message-group">
                                        <div class="message-bubble {{ $isAdmin ? 'admin' : 'customer' }}">
                                            <div class="message-content">
                                                {!! nl2br(e($message->message)) !!}
                                            </div>
                                            <div class="message-time">
                                                {{ $message->created_at->format('H:i') }}
                                                @if($isAdmin)
                                                    @if($message->is_read)
                                                    <span class="message-status">✓✓</span>
                                                    @else
                                                    <span class="message-status">✓</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($isAdmin)
                                    <div class="avatar-container">
                                        <div class="admin-avatar">
                                            <i class="fas fa-user-shield"></i>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            @endforeach

                            <!-- Typing Indicator -->
                            <div class="message-group-wrapper customer" id="typingIndicatorWrapper" style="display: none;">
                                <div class="avatar-container">
                                    <img src="{{ $chat->user->photo ? asset('uploads/profile/' . $chat->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                         class="customer-avatar" 
                                         alt="{{ $chat->user->name }}"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=8B0000&color=fff&size=100'">
                                </div>
                                <div class="message-group">
                                    <div class="message-bubble customer">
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
                            <form action="{{ route('admin.chats.send', $chat) }}" method="POST" id="messageForm">
                                @csrf
                                <div class="message-input-container">
                                    <textarea name="message" 
                                              class="form-control message-input" 
                                              placeholder="Ketik pesan..." 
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
    </div>
</div>
@endsection

@section('scripts')
<script>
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
    function addMessageToChat(message, isAdmin = true) {
        const chatMessages = document.getElementById('chatMessages');
        const now = new Date();
        const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                          now.getMinutes().toString().padStart(2, '0');
        
        // Create new message
        const messageGroupWrapper = document.createElement('div');
        messageGroupWrapper.className = `message-group-wrapper ${isAdmin ? 'admin' : 'customer'}`;
        
        const avatarHtml = isAdmin ? 
            `<div class="avatar-container">
                <div class="admin-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>` :
            `<div class="avatar-container">
                <img src="{{ $chat->user->photo ? asset('uploads/profile/' . $chat->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                     class="customer-avatar" 
                     alt="{{ $chat->user->name }}"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=8B0000&color=fff&size=100'">
            </div>`;
        
        const messageGroupHtml = `
            <div class="message-group">
                <div class="message-bubble ${isAdmin ? 'admin' : 'customer'}">
                    <div class="message-content">${message}</div>
                    <div class="message-time">
                        ${timeString}
                        ${isAdmin ? '<span class="message-status">✓</span>' : ''}
                    </div>
                </div>
            </div>
        `;
        
        messageGroupWrapper.innerHTML = isAdmin ? 
            messageGroupHtml + avatarHtml : 
            avatarHtml + messageGroupHtml;
        
        // Remove typing indicator if present
        hideTypingIndicator();
        
        // Add message
        chatMessages.appendChild(messageGroupWrapper);
        scrollToBottom();
        
        return messageGroupWrapper;
    }

    // Send message
    document.getElementById('messageForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const messageInput = document.getElementById('messageInput');
        const message = messageInput.value.trim();
        
        if (message === '') return;
        
        const sendButton = document.getElementById('sendButton');
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        // Add temporary message
        const tempMessage = addMessageToChat(message, true);
        tempMessage.style.opacity = '0.7';
        
        try {
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('message', message);
            
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Make temporary message permanent
                tempMessage.style.opacity = '1';
                
                // Clear input
                messageInput.value = '';
                messageInput.style.height = 'auto';
                document.getElementById('charCount').textContent = '0/1000';
                
                // Simulate customer typing after 2 seconds
                setTimeout(() => {
                    showTypingIndicator();
                    setTimeout(hideTypingIndicator, 2000);
                }, 2000);
                
            } else {
                throw new Error(data.error || 'Failed to send message');
            }
            
        } catch (error) {
            console.error('Error:', error);
            // Remove temporary message if error
            tempMessage.remove();
            alert('Terjadi kesalahan saat mengirim pesan: ' + error.message);
        } finally {
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
            messageInput.focus();
        }
    });

    // Handle Enter key (send message) and Shift+Enter (new line)
    document.getElementById('messageInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.getElementById('messageForm').dispatchEvent(new Event('submit'));
        }
    });

    // Auto-focus message input and scroll to bottom on load
    document.addEventListener('DOMContentLoaded', function() {
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.focus();
        }
        scrollToBottom();
        
        // Refresh messages every 5 seconds
        setInterval(refreshMessages, 5000);
    });

    // Refresh messages
    async function refreshMessages() {
        try {
            const response = await fetch('{{ route("admin.chats.get-messages", $chat) }}');
            const data = await response.json();
            
            if (data.success && data.messages) {
                // In real implementation, you would compare and update messages
                console.log('Messages refreshed:', data.messages.length);
            }
        } catch (error) {
            console.error('Error refreshing messages:', error);
        }
    }
</script>
@endsection