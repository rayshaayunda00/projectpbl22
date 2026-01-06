<!-- resources/views/user/reviews/index.blade.php -->
@extends('layouts.app')

@section('styles')
<style>
    :root {
        --maroon: #8B0000;
        --maroon-dark: #5a0000;
        --maroon-light: #a52a2a;
        --gold: #D4AF37;
        --cream: #FFF8F0;
        --gray-light: #f8f9fa;
        --gray-medium: #6c757d;
        --gray-dark: #343a40;
        --border: rgba(139, 0, 0, 0.08);
        --font-scale-mobile: 0.85;
    }

    .reviews-page {
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 40px 0;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 0 20px;
    }

    .page-title {
        color: var(--maroon-dark);
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 2.2rem;
    }

    .page-subtitle {
        color: var(--gray-medium);
        font-size: 1.1rem;
        line-height: 1.5;
    }

    .reviews-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .review-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .review-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(139, 0, 0, 0.12);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 25px;
        border-bottom: 1px solid var(--border);
    }

    .product-info {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        flex: 1;
    }

    .product-image {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
        background: var(--gray-light);
        flex-shrink: 0;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-details {
        flex: 1;
    }

    .product-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 5px;
    }

    .product-size {
        color: var(--gray-medium);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .review-date {
        color: var(--gray-medium);
        font-size: 0.85rem;
    }

    .rating-display {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
    }

    .rating-star {
        color: var(--gold);
        font-size: 1.1rem;
    }

    .rating-value {
        font-weight: 700;
        color: var(--maroon);
        font-size: 1.1rem;
        margin-left: 5px;
    }

    .review-body {
        padding: 25px;
    }

    .review-text {
        color: var(--gray-dark);
        line-height: 1.6;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .review-media {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .media-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .media-item:hover {
        transform: scale(1.05);
    }

    .media-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 2px solid var(--border);
        border-radius: 8px;
    }

    .media-video {
        width: 100px;
        height: 100px;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--border);
        border-radius: 8px;
    }

    .media-video i {
        font-size: 1.5rem;
        color: var(--maroon);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: var(--gray-medium);
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
        color: var(--maroon);
    }

    .empty-state h4 {
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--gray-dark);
        font-size: 1.4rem;
    }

    .empty-state p {
        margin-bottom: 25px;
        font-size: 1rem;
        line-height: 1.5;
    }

    .btn-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-maroon:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3);
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 40px;
        padding: 0 20px;
    }

    .pagination {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .page-link {
        padding: 10px 16px;
        border: 2px solid var(--border);
        border-radius: 8px;
        color: var(--gray-dark);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 44px;
        text-align: center;
    }

    .page-link:hover {
        border-color: var(--maroon);
        color: var(--maroon);
    }

    .page-link.active {
        background: var(--maroon);
        border-color: var(--maroon);
        color: white;
    }

    /* Modal untuk preview media */
    .media-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .media-modal-content {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
        overflow: hidden;
    }

    .media-modal-content img,
    .media-modal-content video {
        width: 100%;
        height: auto;
        max-height: 80vh;
        object-fit: contain;
    }

    .close-modal {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        background: none;
        border: none;
        z-index: 1001;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE LAYOUT MOBILE ========== */
        .reviews-page {
            padding: 20px 0 !important;
            min-height: calc(100vh - 40px);
        }
        
        /* ========== PAGE HEADER MOBILE ========== */
        .page-header {
            margin-bottom: 25px !important;
            padding: 0 15px !important;
            text-align: center;
        }
        
        .page-title {
            font-size: 1.6rem !important;
            margin-bottom: 8px;
        }
        
        .page-subtitle {
            font-size: 0.95rem !important;
            line-height: 1.4;
        }
        
        /* ========== REVIEWS CONTAINER MOBILE ========== */
        .reviews-container {
            padding: 0 15px !important;
            gap: 20px !important;
            max-width: 100%;
        }
        
        /* ========== REVIEW CARD MOBILE ========== */
        .review-card {
            border-radius: 14px !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin: 0 !important;
        }
        
        .review-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(139, 0, 0, 0.1);
        }
        
        /* ========== REVIEW HEADER MOBILE ========== */
        .review-header {
            flex-direction: column !important;
            gap: 15px !important;
            padding: 20px !important;
            border-bottom-width: 1px;
        }
        
        .product-info {
            width: 100%;
        }
        
        .rating-display {
            align-self: flex-start !important;
            width: 100%;
            justify-content: flex-start;
        }
        
        /* ========== PRODUCT INFO MOBILE ========== */
        .product-image {
            width: 70px !important;
            height: 70px !important;
            border-radius: 8px;
        }
        
        .product-name {
            font-size: 1.05rem !important;
            margin-bottom: 4px;
        }
        
        .product-size {
            font-size: 0.85rem !important;
            margin-bottom: 6px;
        }
        
        .review-date {
            font-size: 0.8rem !important;
        }
        
        /* ========== RATING DISPLAY MOBILE ========== */
        .rating-star {
            font-size: 1rem !important;
        }
        
        .rating-value {
            font-size: 1rem !important;
            margin-left: 4px;
        }
        
        /* ========== REVIEW BODY MOBILE ========== */
        .review-body {
            padding: 20px !important;
        }
        
        .review-text {
            font-size: 0.9rem !important;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        /* ========== REVIEW MEDIA MOBILE ========== */
        .review-media {
            gap: 8px !important;
            margin-top: 12px;
        }
        
        .media-item {
            border-radius: 6px;
        }
        
        .media-item:hover {
            transform: scale(1.03);
        }
        
        .media-image,
        .media-video {
            width: 80px !important;
            height: 80px !important;
            border-width: 1.5px;
            border-radius: 6px;
        }
        
        .media-video i {
            font-size: 1.2rem !important;
        }
        
        /* ========== EMPTY STATE MOBILE ========== */
        .empty-state {
            padding: 50px 15px !important;
            margin: 0 15px;
        }
        
        .empty-icon {
            font-size: 3rem !important;
            margin-bottom: 15px;
        }
        
        .empty-state h4 {
            font-size: 1.2rem !important;
            margin-bottom: 8px;
        }
        
        .empty-state p {
            font-size: 0.9rem !important;
            margin-bottom: 20px;
            line-height: 1.4;
        }
        
        /* ========== BUTTON MOBILE ========== */
        .btn-maroon {
            padding: 12px 24px !important;
            font-size: 0.95rem !important;
            border-radius: 10px;
        }
        
        .btn-maroon:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.25);
        }
        
        /* ========== PAGINATION MOBILE ========== */
        .pagination-container {
            margin-top: 30px !important;
            padding: 0 15px !important;
        }
        
        .pagination {
            gap: 6px !important;
        }
        
        .page-link {
            padding: 8px 12px !important;
            font-size: 0.9rem !important;
            border-radius: 6px;
            border-width: 1.5px;
            min-width: 40px;
        }
        
        /* ========== MODAL MOBILE ========== */
        .media-modal-content {
            max-width: 95% !important;
            max-height: 85% !important;
        }
        
        .close-modal {
            top: 15px !important;
            right: 20px !important;
            font-size: 1.8rem !important;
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
        
        /* ========== PAGE HEADER MOBILE KECIL ========== */
        .page-header {
            padding: 0 12px !important;
            margin-bottom: 20px !important;
        }
        
        .page-title {
            font-size: 1.4rem !important;
        }
        
        .page-subtitle {
            font-size: 0.9rem !important;
        }
        
        /* ========== REVIEWS CONTAINER MOBILE KECIL ========== */
        .reviews-container {
            padding: 0 12px !important;
            gap: 15px !important;
        }
        
        /* ========== REVIEW CARD MOBILE KECIL ========== */
        .review-card {
            border-radius: 12px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE KECIL ========== */
        .product-info {
            flex-direction: column !important;
            text-align: center;
            align-items: center;
        }
        
        .product-image {
            align-self: center !important;
            margin-bottom: 10px;
        }
        
        .product-name {
            font-size: 1rem !important;
        }
        
        /* ========== REVIEW HEADER MOBILE KECIL ========== */
        .review-header {
            padding: 18px !important;
            gap: 12px !important;
        }
        
        .rating-display {
            align-self: center !important;
            justify-content: center;
        }
        
        /* ========== REVIEW BODY MOBILE KECIL ========== */
        .review-body {
            padding: 18px !important;
        }
        
        .review-text {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        /* ========== REVIEW MEDIA MOBILE KECIL ========== */
        .review-media {
            justify-content: center !important;
            gap: 6px !important;
        }
        
        .media-image,
        .media-video {
            width: 70px !important;
            height: 70px !important;
            border-radius: 5px;
        }
        
        /* ========== EMPTY STATE MOBILE KECIL ========== */
        .empty-state {
            padding: 40px 12px !important;
            margin: 0 12px;
        }
        
        .empty-icon {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .empty-state h4 {
            font-size: 1.1rem !important;
        }
        
        .empty-state p {
            font-size: 0.85rem !important;
        }
        
        /* ========== BUTTON MOBILE KECIL ========== */
        .btn-maroon {
            padding: 10px 20px !important;
            font-size: 0.9rem !important;
            border-radius: 9px;
        }
        
        /* ========== PAGINATION MOBILE KECIL ========== */
        .page-link {
            padding: 6px 10px !important;
            font-size: 0.85rem !important;
            min-width: 36px;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== PAGE HEADER MOBILE EKSTRA KECIL ========== */
        .page-header {
            padding: 0 10px !important;
            margin-bottom: 15px !important;
        }
        
        .page-title {
            font-size: 1.2rem !important;
        }
        
        .page-subtitle {
            font-size: 0.85rem !important;
        }
        
        /* ========== REVIEWS CONTAINER MOBILE EKSTRA KECIL ========== */
        .reviews-container {
            padding: 0 10px !important;
            gap: 12px !important;
        }
        
        /* ========== REVIEW CARD MOBILE EKSTRA KECIL ========== */
        .review-card {
            border-radius: 10px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE EKSTRA KECIL ========== */
        .product-image {
            width: 60px !important;
            height: 60px !important;
            border-radius: 6px;
        }
        
        .product-name {
            font-size: 0.95rem !important;
        }
        
        .product-size {
            font-size: 0.8rem !important;
        }
        
        /* ========== REVIEW HEADER MOBILE EKSTRA KECIL ========== */
        .review-header {
            padding: 15px !important;
            gap: 10px !important;
        }
        
        /* ========== REVIEW BODY MOBILE EKSTRA KECIL ========== */
        .review-body {
            padding: 15px !important;
        }
        
        .review-text {
            font-size: 0.8rem !important;
        }
        
        /* ========== REVIEW MEDIA MOBILE EKSTRA KECIL ========== */
        .media-image,
        .media-video {
            width: 60px !important;
            height: 60px !important;
            border-radius: 4px;
        }
        
        .media-video i {
            font-size: 1rem !important;
        }
        
        /* ========== EMPTY STATE MOBILE EKSTRA KECIL ========== */
        .empty-state {
            padding: 30px 10px !important;
            margin: 0 10px;
        }
        
        .empty-icon {
            font-size: 2rem !important;
        }
        
        .empty-state h4 {
            font-size: 1rem !important;
        }
        
        /* ========== BUTTON MOBILE EKSTRA KECIL ========== */
        .btn-maroon {
            padding: 9px 18px !important;
            font-size: 0.85rem !important;
            border-radius: 8px;
        }
        
        /* ========== PAGINATION MOBILE EKSTRA KECIL ========== */
        .page-link {
            padding: 5px 8px !important;
            font-size: 0.8rem !important;
            min-width: 32px;
        }
        
        /* ========== MODAL MOBILE EKSTRA KECIL ========== */
        .media-modal-content {
            max-width: 98% !important;
            max-height: 80% !important;
            border-radius: 6px;
        }
        
        .close-modal {
            top: 10px !important;
            right: 15px !important;
            font-size: 1.5rem !important;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .reviews-page {
            padding: 20px 0;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .review-header {
            flex-direction: column;
            gap: 15px;
            padding: 20px;
        }

        .product-info {
            width: 100%;
        }

        .rating-display {
            align-self: flex-start;
        }

        .review-body {
            padding: 20px;
        }

        .media-image,
        .media-video {
            width: 80px;
            height: 80px;
        }

        .empty-state {
            padding: 60px 15px;
        }

        .empty-icon {
            font-size: 3rem;
        }
    }

    @media (max-width: 576px) {
        .product-info {
            flex-direction: column;
            text-align: center;
        }

        .product-image {
            align-self: center;
        }

        .review-media {
            justify-content: center;
        }

        .media-modal-content {
            max-width: 95%;
        }
    }

    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .review-card:hover {
            transform: none;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }
        
        .media-item:hover {
            transform: none;
        }
        
        .media-item:active {
            transform: scale(0.98);
        }
        
        .btn-maroon:hover {
            transform: none;
            box-shadow: none;
        }
        
        .btn-maroon:active {
            transform: scale(0.98);
        }
        
        .page-link:hover {
            border-color: var(--border);
            color: var(--gray-dark);
        }
        
        .page-link:active {
            border-color: var(--maroon);
            color: var(--maroon);
        }
    }
</style>
@endsection

@section('content')
<div class="reviews-page">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-star me-2"></i>Ulasan Saya
            </h1>
            <p class="page-subtitle">Lihat semua ulasan yang telah Anda berikan</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($reviews->isEmpty())
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-comment-alt"></i>
                </div>
                <h4>Belum Ada Ulasan</h4>
                <p class="text-muted">Anda belum memberikan ulasan untuk produk apapun</p>
                <a href="{{ route('user.profile') }}" class="btn btn-maroon">
                    <i class="fas fa-shopping-bag me-2"></i>Lihat Pesanan Saya
                </a>
            </div>
        @else
            <!-- Reviews List -->
            <div class="reviews-container">
                @foreach($reviews as $review)
                <div class="review-card">
                    <div class="review-header">
                        <div class="product-info">
                            <div class="product-image">
                                <img src="{{ $review->product && $review->product->photos && $review->product->photos->count() > 0 ? asset('storage/' . $review->product->photos->first()->path_gambar) : 'https://via.placeholder.com/80/FFF8F0/8B0000?text=Poppy+Craft' }}" 
                                     alt="{{ $review->product->nama_produk ?? 'Product' }}"
                                     onerror="this.src='https://via.placeholder.com/80/FFF8F0/8B0000?text=Poppy+Craft'">
                            </div>
                            <div class="product-details">
                                <h3 class="product-name">{{ $review->product->nama_produk ?? 'Produk tidak ditemukan' }}</h3>
                                @if($review->orderItem && $review->orderItem->size)
                                <div class="product-size">
                                    <strong>Ukuran:</strong> {{ $review->orderItem->size->ukuran ?? $review->orderItem->ukuran }}
                                </div>
                                @endif
                                <div class="review-date">
                                    Ditulis pada {{ $review->created_at->translatedFormat('d F Y') }}
                                </div>
                                
                            </div>
                        </div>
                        <div class="rating-display">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="rating-star">
                                        <i class="fas fa-star{{ $i <= $review->rating ? '' : '' }}"></i>
                                    </span>
                                @endfor
                            </div>
                            <span class="rating-value">{{ $review->rating }}/5</span>
                        </div>
                    </div>

                    <div class="review-body">
                        @if($review->review_text)
                        <div class="review-text">
                            {{ $review->review_text }}
                        </div>
                        @endif

                        @if($review->media && count($review->media) > 0)
                        <div class="review-media">
                            @foreach($review->media as $mediaPath)
                            @php
                                $fullPath = asset('storage/' . $mediaPath);
                                $isVideo = in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']);
                            @endphp
                            <div class="media-item" onclick="openMediaModal('{{ $fullPath }}', '{{ $isVideo ? 'video' : 'image' }}')">
                                @if($isVideo)
                                <div class="media-video">
                                    <i class="fas fa-play"></i>
                                </div>
                                @else
                                <img src="{{ $fullPath }}" class="media-image" alt="Review Media">
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($reviews->hasPages())
            <div class="pagination-container">
                <div class="pagination">
                    {{ $reviews->links() }}
                </div>
            </div>
            @endif
        @endif
    </div>
</div>

<!-- Modal untuk preview media -->
<div class="media-modal" id="mediaModal">
    <button class="close-modal" onclick="closeMediaModal()">&times;</button>
    <div class="media-modal-content" id="mediaModalContent">
        <!-- Content akan diisi oleh JavaScript -->
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Fungsi untuk membuka modal media
    function openMediaModal(src, type) {
        const modal = document.getElementById('mediaModal');
        const modalContent = document.getElementById('mediaModalContent');
        
        if (type === 'video') {
            modalContent.innerHTML = `
                <video controls autoplay>
                    <source src="${src}" type="video/mp4">
                    Browser Anda tidak mendukung pemutaran video.
                </video>
            `;
        } else {
            modalContent.innerHTML = `<img src="${src}" alt="Preview">`;
        }
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // Fungsi untuk menutup modal media
    function closeMediaModal() {
        const modal = document.getElementById('mediaModal');
        const modalContent = document.getElementById('mediaModalContent');
        
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        
        // Hentikan video jika sedang diputar
        const video = modalContent.querySelector('video');
        if (video) {
            video.pause();
            video.currentTime = 0;
        }
        
        modalContent.innerHTML = '';
    }

    // Tutup modal ketika klik di luar konten
    document.getElementById('mediaModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeMediaModal();
        }
    });

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMediaModal();
        }
    });

    // Animasi untuk review cards
    document.addEventListener('DOMContentLoaded', function() {
        const reviewCards = document.querySelectorAll('.review-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });

        reviewCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection