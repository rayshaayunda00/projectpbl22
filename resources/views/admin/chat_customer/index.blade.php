@extends('layouts.admin')
@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Chat dengan Customer')

@section('styles')
<style>
    :root {
        --primary: #8B0000;
        --primary-dark: #5a0000;
        --primary-light: #a52a2a;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
        --light: #f8f9fa;
        --dark: #343a40;
        --gray: #6c757d;
        --border: #e9ecef;
        --shadow: rgba(0, 0, 0, 0.08);
    }

    .chat-list-container {
        max-height: 75vh;
        overflow-y: auto;
    }

    .chat-list-container::-webkit-scrollbar {
        width: 6px;
    }

    .chat-list-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .chat-list-container::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 10px;
    }

    .chat-item {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        margin-bottom: 12px;
        background: white;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border-left: 4px solid transparent;
        cursor: pointer;
        position: relative;
    }

    .chat-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        border-left-color: var(--primary);
    }

    .chat-item.unread {
        border-left-color: var(--primary);
        background: linear-gradient(90deg, rgba(139, 0, 0, 0.03) 0%, rgba(255,255,255,1) 100%);
    }

    .chat-item.active {
        border-left-color: var(--primary);
        background: linear-gradient(90deg, rgba(139, 0, 0, 0.08) 0%, rgba(255,255,255,1) 100%);
    }

    .chat-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--border);
        position: relative;
    }

    .customer-name {
        font-weight: 600;
        color: var(--dark);
        font-size: 0.95rem;
        margin-bottom: 2px;
    }

    .product-name {
        font-size: 0.8rem;
        color: var(--primary);
        font-weight: 500;
        margin-bottom: 4px;
    }

    .last-message {
        font-size: 0.85rem;
        color: var(--gray);
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .time-badge {
        font-size: 0.75rem;
        color: var(--gray);
        white-space: nowrap;
    }

    .unread-badge {
        background: var(--primary);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-resolved {
        background: var(--success);
        color: white;
    }

    .status-unresolved {
        background: var(--warning);
        color: var(--dark);
    }

    .filter-btn {
        border-radius: 20px;
        font-size: 0.8rem;
        padding: 6px 12px;
    }

    .filter-btn.active {
        background: var(--primary) !important;
        color: white !important;
        border-color: var(--primary) !important;
    }

    .search-box {
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 0.9rem;
    }

    .search-icon {
        color: var(--gray);
    }

    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: var(--border);
        margin-bottom: 1rem;
    }

    .online-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--success);
        border: 2px solid white;
        position: absolute;
        bottom: 2px;
        right: 2px;
        z-index: 1;
    }

    .chat-meta {
        font-size: 0.8rem;
        color: var(--gray);
    }

    /* Modern card styling */
    .card-chat {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .card-chat .card-body {
        padding: 1.25rem;
    }
    
    /* ========== CHAT NOTIFICATION STYLES ========== */
    
    /* Chat Notification Badge */
    .chat-notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-size: 0.7rem;
        min-width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        z-index: 10;
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.3);
        animation: chatPulse 2s infinite;
    }
    
    @keyframes chatPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    /* New Message Indicator */
    .new-message-indicator {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    }
    
    .new-message-indicator::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #8B0000, #a52a2a);
        border-radius: 4px 0 0 4px;
        animation: slideIn 0.5s ease-out;
    }
    
    @keyframes slideIn {
        from { transform: translateX(-100%); }
        to { transform: translateX(0); }
    }
    
    /* Chat Toast Notification */
    .chat-toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        min-width: 300px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-left: 5px solid #8B0000;
        padding: 16px 20px;
        z-index: 1060;
        display: flex;
        align-items: center;
        gap: 12px;
        transform: translateX(120%);
        transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .chat-toast.show {
        transform: translateX(0);
    }
    
    .chat-toast-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: white;
        flex-shrink: 0;
        background: linear-gradient(135deg, #8B0000, #a52a2a);
    }
    
    .chat-toast-content {
        flex: 1;
    }
    
    .chat-toast-title {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
        font-size: 0.95rem;
    }
    
    .chat-toast-message {
        color: var(--gray);
        font-size: 0.85rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .chat-toast-close {
        background: none;
        border: none;
        color: var(--gray);
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
    }
    
    .chat-toast-close:hover {
        color: var(--primary);
    }
    
    /* Typing Indicator */
    .typing-indicator {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        background: var(--light);
        border-radius: 12px;
        font-size: 0.8rem;
        color: var(--gray);
        margin-left: 8px;
    }
    
    .typing-dots {
        display: flex;
        gap: 2px;
    }
    
    .typing-dots span {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--gray);
        animation: typing 1.4s infinite ease-in-out both;
    }
    
    .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
    .typing-dots span:nth-child(2) { animation-delay: -0.16s; }
    
    @keyframes typing {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1); }
    }
    
    /* Message Status Indicators */
    .message-status {
        font-size: 0.7rem;
        margin-left: 4px;
    }
    
    .status-sent { color: var(--gray); }
    .status-delivered { color: var(--warning); }
    .status-read { color: var(--success); }
    
    /* ========== RESPONSIVE STYLES ========== */
    
    /* ========== TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        .chat-list-container {
            max-height: 70vh;
        }
        
        .chat-avatar {
            width: 48px;
            height: 48px;
            border-width: 2px;
        }
        
        .customer-name {
            font-size: 0.9rem;
        }
        
        .last-message {
            font-size: 0.82rem;
            -webkit-line-clamp: 2;
        }
        
        .product-name {
            font-size: 0.78rem;
        }
        
        .time-badge {
            font-size: 0.72rem;
        }
        
        .unread-badge {
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
        }
        
        .status-badge {
            padding: 3px 8px;
            font-size: 0.72rem;
        }
        
        .online-indicator {
            width: 10px;
            height: 10px;
            border-width: 1.5px;
        }
        
        /* Chat Toast Tablet */
        .chat-toast {
            min-width: 280px;
            padding: 14px 18px;
            bottom: 15px;
            right: 15px;
        }
        
        .chat-toast-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
        
        .chat-toast-title {
            font-size: 0.9rem;
        }
        
        .chat-toast-message {
            font-size: 0.8rem;
        }
        
        /* Chat Notification Badge Tablet */
        .chat-notification-badge {
            min-width: 16px;
            height: 16px;
            font-size: 0.65rem;
            top: -4px;
            right: -4px;
        }
        
        .typing-indicator {
            font-size: 0.75rem;
            padding: 3px 6px;
        }
    }
    
    /* ========== MOBILE (max-width: 768px) ========== */
    @media (max-width: 768px) {
        .chat-avatar {
            width: 45px;
            height: 45px;
        }
        
        .customer-name {
            font-size: 0.85rem;
            margin-bottom: 1px;
        }
        
        .last-message {
            font-size: 0.78rem;
            -webkit-line-clamp: 2;
            line-height: 1.3;
        }
        
        .product-name {
            font-size: 0.75rem;
            margin-bottom: 3px;
        }
        
        .time-badge {
            font-size: 0.7rem;
        }
        
        .unread-badge {
            width: 16px;
            height: 16px;
            font-size: 0.6rem;
        }
        
        .status-badge {
            padding: 2px 6px;
            font-size: 0.7rem;
        }
        
        .filter-btn {
            font-size: 0.75rem;
            padding: 5px 10px;
        }
        
        .search-box {
            padding: 7px 14px;
            font-size: 0.85rem;
        }
        
        .empty-state {
            padding: 2.5rem 1rem;
        }
        
        .empty-state-icon {
            font-size: 3.5rem;
            margin-bottom: 0.8rem;
        }
        
        .chat-item {
            margin-bottom: 10px;
            border-radius: 10px;
            border-left-width: 3px;
        }
        
        .chat-item:hover {
            transform: none;
        }
        
        .online-indicator {
            width: 8px;
            height: 8px;
        }
        
        .card-chat {
            border-radius: 12px;
        }
        
        .card-chat .card-body {
            padding: 1rem;
        }
        
        /* Chat Toast Mobile */
        .chat-toast {
            min-width: 250px;
            padding: 12px 16px;
            bottom: 12px;
            right: 12px;
            left: auto;
        }
        
        .chat-toast-icon {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
        
        .chat-toast-title {
            font-size: 0.85rem;
        }
        
        .chat-toast-message {
            font-size: 0.75rem;
            -webkit-line-clamp: 2;
        }
        
        .chat-toast-close {
            font-size: 1rem;
            width: 20px;
            height: 20px;
        }
        
        /* Typing Indicator Mobile */
        .typing-indicator {
            font-size: 0.7rem;
            padding: 2px 6px;
        }
        
        .typing-dots span {
            width: 3px;
            height: 3px;
        }
        
        /* Message Status Mobile */
        .message-status {
            font-size: 0.65rem;
        }
    }
    
    /* ========== SMALL MOBILE (max-width: 576px) ========== */
    @media (max-width: 576px) {
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-width: 1.5px;
        }
        
        .customer-name {
            font-size: 0.8rem;
        }
        
        .last-message {
            font-size: 0.72rem;
            -webkit-line-clamp: 1;
            line-height: 1.2;
        }
        
        .product-name {
            font-size: 0.7rem;
            margin-bottom: 2px;
        }
        
        .time-badge {
            font-size: 0.65rem;
        }
        
        .unread-badge {
            width: 14px;
            height: 14px;
            font-size: 0.55rem;
        }
        
        .status-badge {
            padding: 1px 4px;
            font-size: 0.65rem;
            border-radius: 15px;
        }
        
        .chat-meta {
            font-size: 0.72rem;
        }
        
        .chat-item {
            margin-bottom: 8px;
            padding: 10px !important;
        }
        
        .empty-state {
            padding: 2rem 0.8rem;
        }
        
        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 0.6rem;
        }
        
        .filter-btn {
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 15px;
        }
        
        .search-box {
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: 15px;
        }
        
        .online-indicator {
            width: 6px;
            height: 6px;
            border-width: 1px;
        }
        
        /* Chat Toast Small Mobile */
        .chat-toast {
            min-width: calc(100% - 24px);
            padding: 10px 14px;
            bottom: 10px;
            right: 12px;
            left: 12px;
        }
        
        .chat-toast-icon {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }
        
        .chat-toast-title {
            font-size: 0.8rem;
        }
        
        .chat-toast-message {
            font-size: 0.7rem;
            -webkit-line-clamp: 1;
        }
        
        /* Chat Notification Badge Small Mobile */
        .chat-notification-badge {
            min-width: 14px;
            height: 14px;
            font-size: 0.6rem;
            top: -3px;
            right: -3px;
        }
        
        .typing-indicator {
            font-size: 0.65rem;
            padding: 1px 4px;
            border-radius: 10px;
        }
    }
    
    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        .chat-avatar {
            width: 36px;
            height: 36px;
        }
        
        .customer-name {
            font-size: 0.75rem;
        }
        
        .last-message {
            font-size: 0.68rem;
        }
        
        .product-name {
            font-size: 0.65rem;
        }
        
        .unread-badge {
            width: 12px;
            height: 12px;
            font-size: 0.5rem;
        }
        
        .chat-item {
            margin-bottom: 6px;
            border-radius: 8px;
            border-left-width: 2px;
        }
        
        .empty-state {
            padding: 1.5rem 0.5rem;
        }
        
        .empty-state-icon {
            font-size: 2.5rem;
        }
        
        .chat-toast {
            padding: 8px 12px;
            border-radius: 10px;
        }
        
        .chat-toast-icon {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }
        
        .chat-toast-title {
            font-size: 0.75rem;
        }
        
        .chat-toast-message {
            font-size: 0.65rem;
        }
        
        .typing-indicator {
            font-size: 0.6rem;
        }
        
        .message-status {
            font-size: 0.6rem;
        }
    }
    
    /* ========== VERY SMALL MOBILE (max-width: 360px) ========== */
    @media (max-width: 360px) {
        .chat-avatar {
            width: 32px;
            height: 32px;
        }
        
        .customer-name {
            font-size: 0.7rem;
        }
        
        .last-message {
            font-size: 0.65rem;
        }
        
        .chat-item {
            padding: 8px !important;
        }
        
        .chat-toast {
            padding: 6px 10px;
        }
        
        .chat-toast-icon {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }
    }
    
    /* ========== DESKTOP STYLES (tidak berubah) ========== */
    @media (min-width: 992px) {
        /* Tidak ada perubahan pada desktop */
        .chat-list-container {
            max-height: 75vh;
        }
        
        .chat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        
        .chat-toast {
            min-width: 300px;
            bottom: 20px;
            right: 20px;
        }
        
        .last-message {
            -webkit-line-clamp: 2;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    

    <div class="row">
        <!-- Chat List -->
        <div class="col-12">
            <div class="card card-chat">
                <div class="card-body">
                    <!-- Header with Stats -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                        <div class="mb-3 mb-md-0">
                            <h5 class="card-title mb-1 text-dark">Percakapan Customer</h5>
                            <p class="text-muted mb-0">
                                <span class="badge bg-primary rounded-pill">{{ $unreadCount }}</span> pesan belum dibaca
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <!-- Quick Actions -->
                            <div class="btn-group" role="group" aria-label="Filter chats">
                                <button type="button" 
                                        class="btn btn-outline-primary btn-sm filter-btn {{ request('unresolved') ? 'active' : '' }}"
                                        onclick="filterChats('unresolved')">
                                    <i class="fas fa-clock me-1"></i> Belum Selesai
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-primary btn-sm filter-btn {{ request('unread') ? 'active' : '' }}"
                                        onclick="filterChats('unread')">
                                    <i class="fas fa-envelope me-1"></i> Belum Dibaca
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Search Box -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text search-icon bg-light border-end-0">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" 
                                       class="form-control search-box border-start-0" 
                                       placeholder="Cari customer, produk, atau pesan..." 
                                       id="searchChats">
                            </div>
                        </div>
                        <div class="col-md-6 d-flex justify-content-md-end align-items-center mt-2 mt-md-0">
                            <small class="text-muted">
                                Total {{ $chats->total() }} percakapan
                            </small>
                        </div>
                    </div>

                    <!-- Chat List -->
                    <div class="chat-list-container">
                        @forelse($chats as $chat)
                        <a href="{{ route('admin.chats.show', $chat) }}" class="text-decoration-none text-dark">
                            <div class="chat-item p-3 {{ $chat->isUnreadForAdmin() ? 'unread' : '' }} {{ request()->routeIs('admin.chats.show') && request()->route('chat')->id == $chat->id ? 'active' : '' }}"
                                 data-customer-name="{{ strtolower($chat->user->name) }}"
                                 data-product-name="{{ strtolower($chat->product->nama_produk ?? '') }}"
                                 data-last-message="{{ strtolower($chat->latestMessage->message ?? '') }}">
                                <div class="d-flex align-items-start">
                                    <!-- Avatar -->
                                    <div class="flex-shrink-0 position-relative me-3">
                                        <img src="{{ $chat->user->photo ? asset('uploads/profile/' . $chat->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                             class="chat-avatar" 
                                             alt="{{ $chat->user->name }}"
                                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=8B0000&color=fff&size=100'">
                                        @if($chat->user->is_online)
                                        <span class="online-indicator"></span>
                                        @endif
                                    </div>

                                    <!-- Chat Content -->
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="customer-name mb-1">{{ $chat->user->name }}</h6>
                                                @if($chat->product)
                                                <p class="product-name mb-1">
                                                    <i class="fas fa-shopping-bag me-1"></i>
                                                    {{ Str::limit($chat->product->nama_produk, 30) }}
                                                </p>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <small class="time-badge d-block">
                                                    {{ $chat->latestMessage ? $chat->latestMessage->created_at->diffForHumans() : $chat->created_at->diffForHumans() }}
                                                </small>
                                                @if($chat->isUnreadForAdmin())
                                                <span class="unread-badge mt-1 ms-auto">{{ $chat->unread_admin_count }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Last Message -->
                                        <p class="last-message mb-2">
                                            @if($chat->latestMessage)
                                                {{ Str::limit($chat->latestMessage->message, 60) }}
                                            @else
                                                <em class="text-muted">Belum ada pesan</em>
                                            @endif
                                        </p>

                                        <!-- Footer -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="status-badge {{ $chat->is_resolved ? 'status-resolved' : 'status-unresolved' }}">
                                                {{ $chat->is_resolved ? '✓ Selesai' : '● Aktif' }}
                                            </span>
                                            <small class="chat-meta">
                                                @if($chat->messages_count > 0)
                                                {{ $chat->messages_count }} pesan
                                                @else
                                                Percakapan baru
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <!-- Empty State -->
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h5 class="text-muted">Belum ada percakapan</h5>
                            <p class="text-muted mb-0">Customer belum mengirim pesan apapun</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($chats->hasPages())
                    <div class="mt-4 pt-3 border-top">
                        <nav aria-label="Chat pagination">
                            {{ $chats->links() }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Filter chats
    function filterChats(type) {
        const url = new URL(window.location.href);
        
        if (url.searchParams.get(type)) {
            url.searchParams.delete(type);
        } else {
            url.searchParams.set(type, 'true');
        }
        
        window.location.href = url.toString();
    }

    // Search chats with debounce
    let searchTimeout;
    document.getElementById('searchChats').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        const searchTerm = e.target.value.toLowerCase();
        
        searchTimeout = setTimeout(() => {
            const chatItems = document.querySelectorAll('.chat-item');
            let visibleCount = 0;
            
            chatItems.forEach(item => {
                const customerName = item.getAttribute('data-customer-name');
                const productName = item.getAttribute('data-product-name');
                const lastMessage = item.getAttribute('data-last-message');
                
                if (customerName.includes(searchTerm) || 
                    productName.includes(searchTerm) || 
                    lastMessage.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Show/hide empty state
            const emptyState = document.querySelector('.empty-state');
            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }, 300);
    });

    // Auto refresh unread count
    function refreshUnreadCount() {
        fetch('{{ route("admin.chats.unread-count") }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.badge.bg-primary');
                if (badge) {
                    badge.textContent = data.unread_count;
                }
            })
            .catch(error => console.error('Error refreshing unread count:', error));
    }

    // Auto refresh every 30 seconds
    setInterval(refreshUnreadCount, 30000);

    // Add active state to clicked chat item
    document.addEventListener('DOMContentLoaded', function() {
        const chatItems = document.querySelectorAll('.chat-item');
        chatItems.forEach(item => {
            item.addEventListener('click', function() {
                chatItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Highlight current active chat
        const currentChatId = {{ request()->routeIs('admin.chats.show') && request()->route('chat') ? request()->route('chat')->id : 'null' }};
        if (currentChatId) {
            const activeChat = document.querySelector(`[href*="/chats/${currentChatId}"]`);
            if (activeChat) {
                activeChat.querySelector('.chat-item').classList.add('active');
            }
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'k') {
            e.preventDefault();
            document.getElementById('searchChats').focus();
        }
    });
</script>
@endsection