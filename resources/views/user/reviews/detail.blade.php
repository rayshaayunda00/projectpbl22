@extends('layouts.app')

@section('title', 'Detail Ulasan - ' . $review->product->nama_produk)

@section('styles')
<style>
    :root {
        --maroon: #8B0000;
        --maroon-dark: #5a0000;
        --maroon-light: #a52a2a;
        --gold: #D4AF37;
        --gray-light: #f8f9fa;
        --gray-medium: #6c757d;
        --gray-dark: #343a40;
        --border: rgba(139, 0, 0, 0.1);
        --font-scale-mobile: 0.85;
    }

    .review-detail-page {
        background: white;
        min-height: 100vh;
        padding: 0 0 40px 0;
    }

    .page-header {
        padding: 25px 0 20px;
        margin-bottom: 30px;
        background: #ffffff;
        border-bottom: 1px solid var(--border);
    }

    .breadcrumb-section {
        background: transparent;
        padding: 0;
        border-bottom: none;
        margin-bottom: 15px;
        text-align: left;
    }

    .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        font-size: 0.9rem;
        justify-content: flex-start;
    }

    .breadcrumb-item a {
        color: var(--maroon);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--maroon-dark);
        text-decoration: underline;
    }

    .breadcrumb-item.active {
        color: var(--gray-medium);
    }

    /* Desktop & Mobile: Selalu gunakan ">" */
    .breadcrumb-item + .breadcrumb-item::before {
        content: ">" !important;
        color: var(--gray-medium);
        padding: 0 8px;
        font-weight: normal;
    }

    .review-detail-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .review-detail-card {
        background: white;
        border-radius: 12px;
        border: 1px solid var(--border);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .review-header-detail {
        padding: 30px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #fff8f8 0%, #ffffff 100%);
    }

    .reviewer-info-detail {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .reviewer-avatar-detail {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--maroon);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .reviewer-details-detail {
        flex: 1;
    }

    .reviewer-name-detail {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 5px;
    }

    .review-date-detail {
        color: var(--gray-medium);
        font-size: 0.9rem;
    }

    .review-rating-detail {
        color: var(--gold);
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .product-info-detail {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--gray-light);
        border-radius: 8px;
        margin-top: 15px;
    }

    .product-image-detail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
    }

    .product-details-detail {
        flex: 1;
    }

    .product-title-detail {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 5px;
    }

    .product-category-detail {
        font-size: 0.85rem;
        color: var(--maroon);
        font-weight: 500;
    }

    .review-content-detail {
        padding: 30px;
    }

    .review-text-detail {
        color: var(--gray-dark);
        line-height: 1.8;
        font-size: 1rem;
        margin-bottom: 25px;
    }

    .review-media-detail {
        margin-top: 25px;
    }

    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .media-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.3s ease;
        border: 1px solid var(--border);
    }

    .media-item:hover {
        transform: scale(1.03);
    }

    .media-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }

    .media-video {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }

    .media-type-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .review-actions-detail {
        padding: 20px 30px;
        border-top: 1px solid var(--border);
        background: var(--gray-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .back-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-back {
        background: transparent;
        color: var(--maroon);
        border: 1px solid var(--maroon);
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back:hover {
        background: var(--maroon);
        color: white;
    }

    .review-meta {
        color: var(--gray-medium);
        font-size: 0.9rem;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE HEADER MOBILE ========== */
        .page-header {
            padding: 20px 0 15px !important;
            margin-bottom: 20px !important;
            text-align: center;
        }
        
        /* ========== BREADCRUMB MOBILE - TETAP DI KIRI DENGAN ">" ========== */
        .breadcrumb-section {
            padding: 0 15px !important;
            margin-bottom: 12px !important;
            text-align: left !important;
        }
        
        .breadcrumb {
            font-size: 0.8rem !important;
            flex-wrap: wrap !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">" !important;
            padding: 0 5px !important;
            font-size: 0.7rem !important;
            color: var(--gray-medium) !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.8rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.8rem !important;
        }
        
        /* ========== REVIEW DETAIL CONTAINER MOBILE ========== */
        .review-detail-container {
            padding: 0 15px !important;
            max-width: 100% !important;
        }
        
        /* ========== REVIEW DETAIL CARD MOBILE ========== */
        .review-detail-card {
            border-radius: 10px !important;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }
        
        .review-detail-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        /* ========== REVIEW HEADER DETAIL MOBILE ========== */
        .review-header-detail {
            padding: 25px 20px !important;
        }
        
        .reviewer-info-detail {
            flex-direction: column !important;
            text-align: center !important;
            gap: 12px !important;
            margin-bottom: 12px !important;
        }
        
        .reviewer-avatar-detail {
            width: 55px !important;
            height: 55px !important;
            font-size: 1.1rem !important;
        }
        
        .reviewer-name-detail {
            font-size: 1.1rem !important;
            margin-bottom: 3px;
        }
        
        .review-date-detail {
            font-size: 0.85rem !important;
        }
        
        .review-rating-detail {
            font-size: 1.1rem !important;
            margin-bottom: 8px;
            text-align: center;
        }
        
        /* ========== PRODUCT INFO DETAIL MOBILE ========== */
        .product-info-detail {
            flex-direction: column !important;
            text-align: center !important;
            gap: 12px !important;
            padding: 12px !important;
            margin-top: 12px !important;
            border-radius: 6px;
        }
        
        .product-image-detail {
            width: 55px !important;
            height: 55px !important;
            border-radius: 5px;
        }
        
        .product-title-detail {
            font-size: 0.95rem !important;
            margin-bottom: 4px;
        }
        
        .product-category-detail {
            font-size: 0.8rem !important;
        }
        
        /* ========== REVIEW CONTENT DETAIL MOBILE ========== */
        .review-content-detail {
            padding: 25px 20px !important;
        }
        
        .review-text-detail {
            font-size: 0.95rem !important;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        /* ========== REVIEW MEDIA DETAIL MOBILE ========== */
        .review-media-detail {
            margin-top: 20px !important;
        }
        
        .media-grid {
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)) !important;
            gap: 12px !important;
            margin-top: 12px !important;
        }
        
        .media-item {
            border-radius: 6px;
        }
        
        .media-item:hover {
            transform: scale(1.02);
        }
        
        .media-image,
        .media-video {
            height: 120px !important;
            border-radius: 5px;
        }
        
        .media-type-badge {
            top: 6px !important;
            right: 6px !important;
            font-size: 0.65rem !important;
            padding: 3px 6px;
        }
        
        /* ========== REVIEW ACTIONS DETAIL MOBILE ========== */
        .review-actions-detail {
            flex-direction: column !important;
            gap: 15px !important;
            text-align: center;
            padding: 20px !important;
        }
        
        .back-buttons {
            width: 100% !important;
            justify-content: center !important;
            flex-wrap: wrap;
            gap: 8px !important;
        }
        
        .btn-back {
            padding: 8px 14px !important;
            font-size: 0.9rem !important;
            border-radius: 5px;
            min-width: 120px;
            justify-content: center;
        }
        
        .btn-back:hover {
            transform: translateY(-1px);
        }
        
        .review-meta {
            font-size: 0.85rem !important;
            text-align: center;
            width: 100%;
        }
        
        /* ========== PAGE PADDING MOBILE ========== */
        .review-detail-page {
            padding: 0 0 30px 0 !important;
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
        
        /* ========== BREADCRUMB MOBILE KECIL ========== */
        .breadcrumb-section {
            padding: 0 12px !important;
            margin-bottom: 10px !important;
        }
        
        .breadcrumb {
            font-size: 0.75rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 4px !important;
            font-size: 0.65rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE KECIL ========== */
        .page-header {
            padding: 18px 0 12px !important;
            margin-bottom: 15px !important;
        }
        
        /* ========== REVIEW DETAIL CONTAINER MOBILE KECIL ========== */
        .review-detail-container {
            padding: 0 12px !important;
        }
        
        /* ========== REVIEW DETAIL CARD MOBILE KECIL ========== */
        .review-detail-card {
            border-radius: 8px !important;
        }
        
        /* ========== REVIEW HEADER DETAIL MOBILE KECIL ========== */
        .review-header-detail {
            padding: 20px 16px !important;
        }
        
        .reviewer-avatar-detail {
            width: 50px !important;
            height: 50px !important;
            font-size: 1rem !important;
        }
        
        .reviewer-name-detail {
            font-size: 1rem !important;
        }
        
        .review-date-detail {
            font-size: 0.8rem !important;
        }
        
        .review-rating-detail {
            font-size: 1rem !important;
        }
        
        /* ========== PRODUCT INFO DETAIL MOBILE KECIL ========== */
        .product-info-detail {
            padding: 10px !important;
            margin-top: 10px !important;
            border-radius: 5px;
        }
        
        .product-image-detail {
            width: 50px !important;
            height: 50px !important;
        }
        
        .product-title-detail {
            font-size: 0.9rem !important;
        }
        
        .product-category-detail {
            font-size: 0.75rem !important;
        }
        
        /* ========== REVIEW CONTENT DETAIL MOBILE KECIL ========== */
        .review-content-detail {
            padding: 20px 16px !important;
        }
        
        .review-text-detail {
            font-size: 0.9rem !important;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        /* ========== MEDIA GRID MOBILE KECIL ========== */
        .media-grid {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)) !important;
            gap: 10px !important;
        }
        
        .media-image,
        .media-video {
            height: 100px !important;
            border-radius: 4px;
        }
        
        .media-type-badge {
            font-size: 0.6rem !important;
            padding: 2px 5px;
        }
        
        /* ========== REVIEW ACTIONS DETAIL MOBILE KECIL ========== */
        .review-actions-detail {
            padding: 16px !important;
            gap: 12px !important;
        }
        
        .back-buttons {
            flex-direction: column !important;
            width: 100% !important;
            gap: 8px !important;
        }
        
        .btn-back {
            width: 100% !important;
            padding: 7px 12px !important;
            font-size: 0.85rem !important;
        }
        
        .review-meta {
            font-size: 0.8rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL ========== */
        .breadcrumb-section {
            padding: 0 10px !important;
            margin-bottom: 8px !important;
        }
        
        .breadcrumb {
            font-size: 0.7rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 3px !important;
            font-size: 0.6rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE EKSTRA KECIL ========== */
        .page-header {
            padding: 15px 0 10px !important;
            margin-bottom: 12px !important;
        }
        
        /* ========== REVIEW DETAIL CONTAINER MOBILE EKSTRA KECIL ========== */
        .review-detail-container {
            padding: 0 10px !important;
        }
        
        /* ========== REVIEW DETAIL CARD MOBILE EKSTRA KECIL ========== */
        .review-detail-card {
            border-radius: 6px !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        
        /* ========== REVIEW HEADER DETAIL MOBILE EKSTRA KECIL ========== */
        .review-header-detail {
            padding: 18px 14px !important;
        }
        
        .reviewer-avatar-detail {
            width: 45px !important;
            height: 45px !important;
            font-size: 0.9rem !important;
        }
        
        .reviewer-name-detail {
            font-size: 0.95rem !important;
        }
        
        .review-rating-detail {
            font-size: 0.95rem !important;
        }
        
        /* ========== PRODUCT INFO DETAIL MOBILE EKSTRA KECIL ========== */
        .product-info-detail {
            padding: 8px !important;
        }
        
        .product-image-detail {
            width: 45px !important;
            height: 45px !important;
            border-radius: 4px;
        }
        
        /* ========== REVIEW CONTENT DETAIL MOBILE EKSTRA KECIL ========== */
        .review-content-detail {
            padding: 18px 14px !important;
        }
        
        .review-text-detail {
            font-size: 0.85rem !important;
        }
        
        /* ========== MEDIA GRID MOBILE EKSTRA KECIL ========== */
        .media-grid {
            grid-template-columns: repeat(auto-fill, minmax(85px, 1fr)) !important;
            gap: 8px !important;
        }
        
        .media-image,
        .media-video {
            height: 85px !important;
        }
        
        /* ========== REVIEW ACTIONS DETAIL MOBILE EKSTRA KECIL ========== */
        .review-actions-detail {
            padding: 14px !important;
        }
        
        .btn-back {
            padding: 6px 10px !important;
            font-size: 0.8rem !important;
        }
        
        .review-meta {
            font-size: 0.75rem !important;
        }
        
        /* ========== PAGE PADDING MOBILE EKSTRA KECIL ========== */
        .review-detail-page {
            padding: 0 0 20px 0 !important;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .reviewer-info-detail {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }

        .product-info-detail {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }

        .media-grid {
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        }

        .review-actions-detail {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .back-buttons {
            width: 100%;
            justify-content: center;
        }
    }

    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .media-item:hover {
            transform: none;
        }
        
        .media-item:active {
            transform: scale(0.98);
        }
        
        .btn-back:hover {
            background: transparent;
            color: var(--maroon);
            transform: none;
        }
        
        .btn-back:active {
            background: var(--maroon);
            color: white;
        }
        
        .breadcrumb-item a:hover {
            text-decoration: none;
            color: var(--maroon);
        }
        
        .breadcrumb-item a:active {
            color: var(--maroon-dark);
            text-decoration: underline;
        }
    }
</style>
@endsection

@section('content')
<div class="review-detail-page">
    <div class="container">
        {{-- Page Header --}}
        <div class="page-header">
            <div class="container">
                {{-- Breadcrumb --}}
<div class="breadcrumb-section">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">Beranda</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('product.index') }}">Produk</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('product.detail', $review->product->id) }}">{{ Str::limit($review->product->nama_produk, 20) }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('product.reviews', $review->product->id) }}">Ulasan</a>
            </li>
            <li class="breadcrumb-item active">Detail Ulasan</li>
        </ol>
    </nav>
</div>
            </div>
        </div>

        <div class="review-detail-container">
            <div class="review-detail-card">
                {{-- Review Header --}}
                <div class="review-header-detail">
                    <div class="reviewer-info-detail">
                        <div class="reviewer-avatar-detail">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div class="reviewer-details-detail">
                            <h2 class="reviewer-name-detail">{{ $review->user->name }}</h2>
                            <div class="review-date-detail">{{ $review->created_at->format('d F Y \\p\\a\\d\\a H:i') }}</div>
                        </div>
                    </div>

                    <div class="review-rating-detail">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                                ⭐
                            @else
                                ☆
                            @endif
                        @endfor
                        <span class="ms-2">{{ $review->rating }}/5</span>
                    </div>

                    {{-- Product Info --}}
                    <div class="product-info-detail">
                        @if($review->product->photos->count())
                            <img src="{{ asset('storage/'.$review->product->photos->first()->path_gambar) }}" 
                                 class="product-image-detail" 
                                 alt="{{ $review->product->nama_produk }}">
                        @else
                            <img src="https://via.placeholder.com/60/FFF8F0/8B0000?text=Poppy+Craft" 
                                 class="product-image-detail" 
                                 alt="No image">
                        @endif
                        <div class="product-details-detail">
                            <h4 class="product-title-detail">{{ $review->product->nama_produk }}</h4>
                            <div class="product-category-detail">{{ $review->product->kategori }}</div>
                        </div>
                    </div>
                </div>

                {{-- Review Content --}}
                <div class="review-content-detail">
                    <div class="review-text-detail">
                        {{ $review->ulasan }}
                    </div>

                    {{-- Review Media --}}
                    @if($review->media && count($review->media) > 0)
                        <div class="review-media-detail">
                            <h5 class="mb-3">
                                <i class="fas fa-images me-2"></i>
                                Media Ulasan ({{ count($review->media) }})
                            </h5>
                            <div class="media-grid">
                                @foreach($review->media as $mediaPath)
                                    @php
                                        $fullPath = asset('storage/' . $mediaPath);
                                        $isVideo = in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']);
                                    @endphp
                                    
                                    <div class="media-item" onclick="openZoomModal('{{ $fullPath }}')">
                                        @if($isVideo)
                                            <video class="media-video">
                                                <source src="{{ $fullPath }}" type="video/mp4">
                                                Browser Anda tidak mendukung pemutaran video.
                                            </video>
                                            <div class="media-type-badge">VIDEO</div>
                                        @else
                                            <img src="{{ $fullPath }}" 
                                                 alt="Review media" 
                                                 class="media-image">
                                            <div class="media-type-badge">FOTO</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Review Actions --}}
<div class="review-actions-detail">
    <div class="back-buttons">
        <a href="{{ route('product.reviews', $review->product->id) }}" class="btn-back">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Ulasan
        </a>
        <a href="{{ route('product.detail', $review->product->id) }}" class="btn-back">
            <i class="fas fa-shopping-bag me-1"></i>Ke Produk
        </a>
    </div>
    <div class="review-meta">
        ID Ulasan: #{{ $review->id }}
    </div>
</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar -->
<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen">
        <div class="modal-content border-0 bg-black bg-opacity-90">
            <div class="modal-header border-0 position-absolute top-0 end-0 z-3">
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal">
                    <span class="close-icon">×</span>
                </button>
            </div>
            <div class="modal-body p-0 d-flex align-items-center justify-content-center w-100 h-100">
                <div class="image-container position-relative">
                    <img id="zoomedImage" src="" class="zoomed-image" alt="Zoomed Image">
                    <video id="zoomedVideo" src="" controls class="zoomed-image" style="display: none;"></video>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openZoomModal(mediaUrl) {
    const isVideo = mediaUrl.toLowerCase().endsWith('.mp4') || 
                   mediaUrl.toLowerCase().endsWith('.mov') || 
                   mediaUrl.toLowerCase().endsWith('.avi');
    
    if (isVideo) {
        document.getElementById('zoomedImage').style.display = 'none';
        document.getElementById('zoomedVideo').style.display = 'block';
        document.getElementById('zoomedVideo').src = mediaUrl;
    } else {
        document.getElementById('zoomedImage').style.display = 'block';
        document.getElementById('zoomedVideo').style.display = 'none';
        document.getElementById('zoomedImage').src = mediaUrl;
    }
    
    const zoomModal = new bootstrap.Modal(document.getElementById('zoomModal'));
    zoomModal.show();
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Review detail page loaded');
    
    // Pause video when modal closes
    const zoomModal = document.getElementById('zoomModal');
    zoomModal.addEventListener('hidden.bs.modal', function () {
        const video = document.getElementById('zoomedVideo');
        video.pause();
        video.currentTime = 0;
    });
});
</script>
@endsection