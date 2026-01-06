@extends('layouts.app')
@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Percakapan Saya')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-maroon text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Percakapan Saya
                    </h5>
                </div>
                <div class="card-body">
                    @if($chats->count() > 0)
                        @foreach($chats as $chat)
                            <a href="{{ route('chat.room', $chat->id) }}" class="text-decoration-none text-dark">
                                <div class="chat-item p-3 border-bottom hover-shadow">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar bg-maroon text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <h6 class="mb-1">Admin - {{ $chat->admin->name ?? 'Admin' }}</h6>
                                                <small class="text-muted">
                                                    @if($chat->latestMessage)
                                                        {{ $chat->latestMessage->created_at->diffForHumans() }}
                                                    @else
                                                        {{ $chat->created_at->diffForHumans() }}
                                                    @endif
                                                </small>
                                            </div>
                                            
                                            @if($chat->product)
                                            <p class="text-muted small mb-1">
                                                <i class="fas fa-shopping-bag me-1"></i>
                                                {{ $chat->product->nama_produk }}
                                            </p>
                                            @endif

                                            <p class="text-muted mb-1">
                                                @if($chat->latestMessage)
                                                    {{ Str::limit($chat->latestMessage->message, 50) }}
                                                @else
                                                    <em>Belum ada pesan</em>
                                                @endif
                                            </p>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge {{ $chat->is_resolved ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $chat->is_resolved ? 'Selesai' : 'Belum Selesai' }}
                                                </span>
                                                
                                                @if($chat->unread_customer_count > 0)
                                                <span class="badge bg-danger">{{ $chat->unread_customer_count }} baru</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $chats->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada percakapan</h5>
                            <p class="text-muted">Mulai percakapan baru dengan admin melalui halaman produk</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    box-shadow: 0 2px 8px rgba(139, 0, 0, 0.1);
    transition: all 0.3s ease;
    background-color: #f8f9fa;
    border-radius: 8px;
}
</style>
@endsection