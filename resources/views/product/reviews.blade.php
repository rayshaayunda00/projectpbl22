@extends('layouts.app')

@section('title', 'Ulasan Produk - ' . $product->nama_produk)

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

    .reviews-page {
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

    .product-info-mini {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        padding: 20px;
        background: var(--gray-light);
        border-radius: 12px;
        border-left: 4px solid var(--maroon);
    }

    .product-image-mini {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid var(--border);
    }

    .product-details-mini {
        flex: 1;
    }

    .product-title-mini {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 5px;
    }

    .product-price-mini {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--maroon);
        margin-bottom: 5px;
    }

    .reviews-summary {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 30px;
        padding: 25px;
        background: white;
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .average-rating {
        text-align: center;
        min-width: 100px;
    }

    .rating-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--maroon);
        line-height: 1;
    }

    .rating-stars {
        color: var(--gold);
        font-size: 1.1rem;
        margin: 5px 0;
    }

    .reviews-count {
        color: var(--gray-medium);
        font-size: 0.9rem;
    }

    .rating-distribution {
        flex: 1;
    }

    .rating-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .rating-label {
        width: 60px;
        font-size: 0.9rem;
        color: var(--gray-medium);
    }

    .rating-progress {
        flex: 1;
        height: 8px;
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }

    .rating-progress-bar {
        height: 100%;
        background: var(--gold);
        border-radius: 4px;
    }

    .rating-count {
        width: 40px;
        font-size: 0.85rem;
        color: var(--gray-medium);
        text-align: right;
    }

    .review-item {
        padding: 25px 0;
        border-bottom: 1px solid var(--border);
        transition: all 0.3s ease;
    }

    .review-item:hover {
        background: rgba(139, 0, 0, 0.02);
        margin: 0 -20px;
        padding: 25px 20px;
        border-radius: 8px;
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 12px;
    }

    .reviewer-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .reviewer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--maroon);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .reviewer-details {
        flex: 1;
    }

    .reviewer-name {
        font-weight: 600;
        color: var(--gray-dark);
        margin: 0;
        font-size: 1rem;
    }

    .review-date {
        color: var(--gray-medium);
        font-size: 0.8rem;
    }

    .review-rating {
        color: var(--gold);
        font-size: 0.95rem;
        margin: 8px 0 12px 0;
    }

    .review-text {
        color: var(--gray-dark);
        line-height: 1.7;
        font-size: 0.95rem;
        margin-bottom: 15px;
    }

    .review-photos {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .review-photo {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid var(--border);
        transition: transform 0.3s ease;
    }

    .review-photo:hover {
        transform: scale(1.05);
    }

    .review-media-item {
        position: relative;
    }

    .review-media-item video.review-photo {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
    }

    .review-actions {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn-review-detail {
        background: transparent;
        color: var(--maroon);
        border: 1px solid var(--maroon);
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-review-detail:hover {
        background: var(--maroon);
        color: white;
    }

    .empty-reviews {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray-medium);
    }

    .empty-reviews i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.3;
    }

    .back-to-product {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--maroon);
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .back-to-product:hover {
        color: var(--maroon-dark);
        transform: translateX(-5px);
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
            padding: 0 10px !important;
            margin-bottom: 10px !important;
            text-align: left !important;
        }
        
        .breadcrumb {
            font-size: 0.7rem !important;
            flex-wrap: wrap !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">" !important;
            padding: 0 4px !important;
            font-size: 0.6rem !important;
            color: var(--gray-medium) !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.7rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.7rem !important;
        }
        
        /* ========== BACK TO PRODUCT MOBILE ========== */
        .back-to-product {
            margin: 0 10px 15px !important;
            font-size: 0.85rem !important;
        }
        
        .back-to-product:hover {
            transform: translateX(-3px);
        }
        
        /* ========== PRODUCT INFO MINI MOBILE ========== */
        .product-info-mini {
            flex-direction: column !important;
            text-align: center;
            gap: 10px !important;
            margin: 0 10px 20px !important;
            padding: 15px !important;
            border-radius: 10px;
            border-left-width: 3px;
        }
        
        .product-image-mini {
            width: 70px !important;
            height: 70px !important;
            border-radius: 6px;
        }
        
        .product-title-mini {
            font-size: 1rem !important;
            margin-bottom: 3px;
        }
        
        .product-price-mini {
            font-size: 0.95rem !important;
        }
        
        /* ========== REVIEWS SUMMARY MOBILE ========== */
        .reviews-summary {
            flex-direction: column !important;
            gap: 20px !important;
            text-align: center;
            margin: 0 10px 20px !important;
            padding: 20px !important;
            border-radius: 10px;
            box-shadow: 0 1px 8px rgba(0,0,0,0.04);
        }
        
        .average-rating {
            min-width: auto;
            width: 100%;
        }
        
        .rating-number {
            font-size: 2rem !important;
        }
        
        .rating-stars {
            font-size: 1rem !important;
            margin: 3px 0;
        }
        
        .reviews-count {
            font-size: 0.8rem !important;
        }
        
        .rating-distribution {
            width: 100%;
        }
        
        .rating-bar {
            gap: 8px !important;
            margin-bottom: 6px;
        }
        
        .rating-label {
            width: 50px !important;
            font-size: 0.8rem !important;
        }
        
        .rating-progress {
            height: 6px !important;
        }
        
        .rating-count {
            width: 35px !important;
            font-size: 0.75rem !important;
        }
        
        /* ========== REVIEW ITEM MOBILE ========== */
        .review-item {
            padding: 20px 0 !important;
            margin: 0 10px !important;
        }
        
        .review-item:hover {
            margin: 0 -10px !important;
            padding: 20px 10px !important;
            border-radius: 6px;
        }
        
        .review-header {
            flex-direction: column !important;
            gap: 10px !important;
            margin-bottom: 10px;
        }
        
        .reviewer-info {
            width: 100%;
        }
        
        .reviewer-avatar {
            width: 35px !important;
            height: 35px !important;
            font-size: 0.8rem !important;
        }
        
        .reviewer-name {
            font-size: 0.9rem !important;
        }
        
        .review-date {
            font-size: 0.75rem !important;
        }
        
        .review-rating {
            font-size: 0.85rem !important;
            margin: 6px 0 10px 0;
        }
        
        .review-text {
            font-size: 0.85rem !important;
            line-height: 1.6;
            margin-bottom: 12px;
        }
        
        /* ========== REVIEW PHOTOS MOBILE ========== */
        .review-photos {
            gap: 8px !important;
            margin-bottom: 12px;
        }
        
        .review-photo {
            width: 60px !important;
            height: 60px !important;
            border-radius: 6px;
        }
        
        .review-photo:hover {
            transform: scale(1.03);
        }
        
        .review-media-item video.review-photo {
            width: 60px !important;
            height: 60px !important;
        }
        
        /* ========== REVIEW ACTIONS MOBILE ========== */
        .review-actions {
            flex-direction: column !important;
            gap: 10px !important;
            align-items: flex-start;
        }
        
        .btn-review-detail {
            padding: 5px 10px !important;
            font-size: 0.75rem !important;
            border-radius: 5px;
            width: 100%;
            text-align: center;
        }
        
        /* ========== EMPTY REVIEWS MOBILE ========== */
        .empty-reviews {
            padding: 40px 15px !important;
            margin: 0 10px;
        }
        
        .empty-reviews i {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .empty-reviews h3 {
            font-size: 1.2rem !important;
            margin-bottom: 8px;
        }
        
        .empty-reviews p {
            font-size: 0.9rem !important;
            line-height: 1.5;
        }
        
        /* ========== PAGE PADDING MOBILE ========== */
        .reviews-page {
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
            padding: 0 8px !important;
            margin-bottom: 8px !important;
        }
        
        .breadcrumb {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 3px !important;
            font-size: 0.55rem !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.65rem !important;
        }
        
        /* ========== PRODUCT INFO MINI MOBILE KECIL ========== */
        .product-info-mini {
            margin: 0 8px 15px !important;
            padding: 12px !important;
            border-radius: 8px;
        }
        
        .product-image-mini {
            width: 60px !important;
            height: 60px !important;
            border-radius: 5px;
        }
        
        .product-title-mini {
            font-size: 0.9rem !important;
        }
        
        .product-price-mini {
            font-size: 0.85rem !important;
        }
        
        /* ========== REVIEWS SUMMARY MOBILE KECIL ========== */
        .reviews-summary {
            margin: 0 8px 15px !important;
            padding: 16px !important;
            border-radius: 8px;
            gap: 15px !important;
        }
        
        .rating-number {
            font-size: 1.8rem !important;
        }
        
        .rating-stars {
            font-size: 0.9rem !important;
        }
        
        .rating-bar {
            gap: 6px !important;
            margin-bottom: 5px;
        }
        
        .rating-label {
            width: 45px !important;
            font-size: 0.75rem !important;
        }
        
        .rating-progress {
            height: 5px !important;
        }
        
        .rating-count {
            width: 30px !important;
            font-size: 0.7rem !important;
        }
        
        /* ========== REVIEW ITEM MOBILE KECIL ========== */
        .review-item {
            padding: 18px 0 !important;
            margin: 0 8px !important;
        }
        
        .review-item:hover {
            margin: 0 -8px !important;
            padding: 18px 8px !important;
        }
        
        .reviewer-avatar {
            width: 32px !important;
            height: 32px !important;
            font-size: 0.75rem !important;
        }
        
        .reviewer-name {
            font-size: 0.85rem !important;
        }
        
        .review-date {
            font-size: 0.7rem !important;
        }
        
        .review-text {
            font-size: 0.8rem !important;
            line-height: 1.5;
        }
        
        /* ========== REVIEW PHOTOS MOBILE KECIL ========== */
        .review-photos {
            gap: 6px !important;
        }
        
        .review-photo {
            width: 50px !important;
            height: 50px !important;
            border-radius: 5px;
        }
        
        .review-media-item video.review-photo {
            width: 50px !important;
            height: 50px !important;
        }
        
        /* ========== BACK TO PRODUCT MOBILE KECIL ========== */
        .back-to-product {
            margin: 0 8px 12px !important;
            font-size: 0.8rem !important;
        }
        
        /* ========== EMPTY REVIEWS MOBILE KECIL ========== */
        .empty-reviews {
            padding: 30px 12px !important;
            margin: 0 8px;
        }
        
        .empty-reviews i {
            font-size: 2rem !important;
            margin-bottom: 10px;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL ========== */
        .breadcrumb-section {
            padding: 0 6px !important;
            margin-bottom: 6px !important;
        }
        
        .breadcrumb {
            font-size: 0.6rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 2px !important;
            font-size: 0.5rem !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.6rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.6rem !important;
        }
        
        /* ========== PRODUCT INFO MINI MOBILE EKSTRA KECIL ========== */
        .product-info-mini {
            margin: 0 6px 12px !important;
            padding: 10px !important;
            border-radius: 6px;
            border-left-width: 2px;
        }
        
        .product-image-mini {
            width: 50px !important;
            height: 50px !important;
            border-radius: 4px;
        }
        
        .product-title-mini {
            font-size: 0.85rem !important;
        }
        
        .product-price-mini {
            font-size: 0.8rem !important;
        }
        
        /* ========== REVIEWS SUMMARY MOBILE EKSTRA KECIL ========== */
        .reviews-summary {
            margin: 0 6px 12px !important;
            padding: 14px !important;
            border-radius: 6px;
            gap: 12px !important;
        }
        
        .rating-number {
            font-size: 1.6rem !important;
        }
        
        .rating-bar {
            gap: 5px !important;
            margin-bottom: 4px;
        }
        
        .rating-label {
            width: 40px !important;
            font-size: 0.7rem !important;
        }
        
        .rating-progress {
            height: 4px !important;
        }
        
        .rating-count {
            width: 25px !important;
            font-size: 0.65rem !important;
        }
        
        /* ========== REVIEW ITEM MOBILE EKSTRA KECIL ========== */
        .review-item {
            padding: 15px 0 !important;
            margin: 0 6px !important;
        }
        
        .review-item:hover {
            margin: 0 -6px !important;
            padding: 15px 6px !important;
        }
        
        .reviewer-avatar {
            width: 28px !important;
            height: 28px !important;
            font-size: 0.7rem !important;
        }
        
        .reviewer-name {
            font-size: 0.8rem !important;
        }
        
        .review-date {
            font-size: 0.65rem !important;
        }
        
        .review-text {
            font-size: 0.75rem !important;
        }
        
        /* ========== REVIEW PHOTOS MOBILE EKSTRA KECIL ========== */
        .review-photo {
            width: 45px !important;
            height: 45px !important;
            border-radius: 4px;
        }
        
        .review-media-item video.review-photo {
            width: 45px !important;
            height: 45px !important;
        }
        
        /* ========== BACK TO PRODUCT MOBILE EKSTRA KECIL ========== */
        .back-to-product {
            margin: 0 6px 10px !important;
            font-size: 0.75rem !important;
        }
        
        /* ========== EMPTY REVIEWS MOBILE EKSTRA KECIL ========== */
        .empty-reviews {
            padding: 25px 10px !important;
            margin: 0 6px;
        }
        
        .empty-reviews i {
            font-size: 1.8rem !important;
            margin-bottom: 8px;
        }
        
        /* ========== PAGE PADDING MOBILE EKSTRA KECIL ========== */
        .reviews-page {
            padding: 0 0 25px 0 !important;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .reviews-summary {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .rating-distribution {
            width: 100%;
        }

        .review-header {
            flex-direction: column;
            gap: 10px;
        }

        .reviewer-info {
            width: 100%;
        }

        .product-info-mini {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }

        .review-photo {
            width: 60px;
            height: 60px;
        }
    }
</style>
@endsection

@section('content')
<div class="reviews-page">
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
                                <a href="{{ route('product.detail', $product->id) }}">{{ Str::limit($product->nama_produk, 20) }}</a>
                            </li>
                            <li class="breadcrumb-item active">Ulasan</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        {{-- Back to Product --}}
        <a href="{{ route('product.detail', $product->id) }}" class="back-to-product">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Detail Produk
        </a>

        {{-- Product Info Mini --}}
        <div class="product-info-mini">
            @if($product->photos->count())
                <img src="{{ asset('storage/'.$product->photos->first()->path_gambar) }}" 
                     class="product-image-mini" 
                     alt="{{ $product->nama_produk }}">
            @else
                <img src="https://via.placeholder.com/80/FFF8F0/8B0000?text=Poppy+Craft" 
                     class="product-image-mini" 
                     alt="No image">
            @endif
            <div class="product-details-mini">
                <h3 class="product-title-mini">{{ $product->nama_produk }}</h3>
                <div class="product-price-mini">Rp {{ number_format($product->minPrice(), 0, ',', '.') }}</div>
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($avgRating))
                            ⭐
                        @else
                            ☆
                        @endif
                    @endfor
                    <span class="ms-2">{{ number_format($avgRating, 1) }} • {{ $totalReview }} Ulasan</span>
                </div>
            </div>
        </div>

        {{-- Reviews Summary --}}
        <div class="reviews-summary">
            <div class="average-rating">
                <div class="rating-number">{{ number_format($avgRating, 1) }}</div>
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($avgRating))
                            ⭐
                        @else
                            ☆
                        @endif
                    @endfor
                </div>
                <div class="reviews-count">{{ $totalReview }} Ulasan</div>
            </div>

            <div class="rating-distribution">
                @for($rating = 5; $rating >= 1; $rating--)
                    @php
                        $count = $product->reviews->where('rating', $rating)->count();
                        $percentage = $totalReview > 0 ? ($count / $totalReview) * 100 : 0;
                    @endphp
                    <div class="rating-bar">
                        <span class="rating-label">{{ $rating }} ⭐</span>
                        <div class="rating-progress">
                            <div class="rating-progress-bar" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="rating-count">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Reviews List --}}
        <div class="reviews-list">
            @if($totalReview > 0)
                @foreach($product->reviews as $review)
                    <div class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                </div>
                                <div class="reviewer-details">
                                    <h6 class="reviewer-name">{{ $review->user->name }}</h6>
                                    <span class="review-date">{{ $review->created_at->format('d F Y') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                            <span class="ms-2">{{ $review->rating }}/5</span>
                        </div>
                        
                        <div class="review-text">
                            {{ $review->ulasan }}
                        </div>

                        @if($review->media && count($review->media) > 0)
                            <div class="review-photos">
                                @foreach($review->media as $mediaPath)
                                    @php
                                        $fullPath = asset('storage/' . $mediaPath);
                                        $isVideo = in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']);
                                    @endphp
                                    
                                    @if($isVideo)
                                        <div class="review-media-item">
                                            <video src="{{ $fullPath }}" controls class="review-photo">
                                                Browser Anda tidak mendukung pemutaran video.
                                            </video>
                                        </div>
                                    @else
                                        <img src="{{ $fullPath }}"
                                             alt="Review photo"
                                             class="review-photo"
                                             onclick="openZoomModal('{{ $fullPath }}')">
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <div class="review-actions">
    <a href="{{ route('product.review.detail', $review->id) }}" class="btn-review-detail">
        <i class="fas fa-external-link-alt me-1"></i>Detail Ulasan
    </a>
</div>
                    </div>
                @endforeach
            @else
                <div class="empty-reviews">
                    <i class="fas fa-comment"></i>
                    <h4 class="mb-3">Belum Ada Ulasan</h4>
                    <p class="text-muted">Jadilah yang pertama memberikan ulasan untuk produk ini</p>
                </div>
            @endif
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openZoomModal(imageUrl) {
    document.getElementById('zoomedImage').src = imageUrl;
    const zoomModal = new bootstrap.Modal(document.getElementById('zoomModal'));
    zoomModal.show();
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Reviews page loaded');
});
</script>
@endsection