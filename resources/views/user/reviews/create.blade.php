<!-- resources/views/user/reviews/create.blade.php -->
@extends('layouts.app')
@php
    use Illuminate\Support\Str;
@endphp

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

    .review-page {
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 40px 0;
    }

    .review-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
    }

    .review-header {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        padding: 30px;
        text-align: center;
        color: white;
    }

    .review-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 1.8rem;
    }

    .review-body {
        padding: 40px;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 25px;
        background: var(--gray-light);
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .product-image {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .product-image.regular {
        background: white;
    }

    .product-image.custom {
        background: linear-gradient(135deg, var(--maroon-light), var(--maroon));
        color: white;
    }

    .product-image.custom i {
        font-size: 2rem;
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
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 8px;
    }

    .product-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .type-regular {
        background: rgba(34, 197, 94, 0.1);
        color: #16a34a;
    }

    .type-custom {
        background: rgba(139, 0, 0, 0.1);
        color: var(--maroon);
    }

    .product-description {
        color: var(--gray-medium);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 8px;
    }

    .product-size {
        color: var(--gray-medium);
        font-size: 0.95rem;
    }

    .custom-details {
        margin-top: 10px;
        padding: 10px;
        background: rgba(139, 0, 0, 0.05);
        border-radius: 8px;
        border-left: 3px solid var(--maroon);
    }

    .custom-label {
        font-size: 0.8rem;
        color: var(--maroon);
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .custom-value {
        font-size: 0.9rem;
        color: var(--gray-dark);
        line-height: 1.4;
    }

    .rating-section {
        margin-bottom: 30px;
    }

    .rating-label {
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .star-rating {
        display: flex;
        gap: 8px;
        margin-bottom: 10px;
        justify-content: center;
    }

    .star {
        font-size: 2.5rem;
        color: #ddd;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .star:hover,
    .star.active {
        color: var(--gold);
        transform: scale(1.1);
    }

    .rating-text {
        color: var(--gray-medium);
        font-size: 0.9rem;
        text-align: center;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 10px;
        display: block;
        font-size: 0.95rem;
    }

    .form-control {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control:focus {
        border-color: var(--maroon);
        box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        outline: none;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .char-count {
        text-align: right;
        font-size: 0.85rem;
        color: var(--gray-medium);
        margin-top: 5px;
    }

    .char-count.warning {
        color: #dc3545;
    }

    .file-upload {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-upload:hover {
        border-color: var(--maroon);
        background: rgba(139, 0, 0, 0.02);
    }

    .file-upload i {
        font-size: 3rem;
        color: var(--maroon);
        margin-bottom: 15px;
    }

    .file-upload-text {
        color: var(--gray-medium);
        margin-bottom: 10px;
        font-size: 0.95rem;
    }

    .file-upload-hint {
        font-size: 0.85rem;
        color: var(--gray-medium);
        line-height: 1.4;
    }

    #file-preview {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .preview-item {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .preview-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid var(--border);
    }

    .preview-video {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--border);
    }

    .remove-file {
        position: absolute;
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #dc3545;
        color: white;
        border: none;
        font-size: 0.8rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 54px;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3);
    }

    .btn-submit:disabled {
        background: var(--gray-medium);
        transform: none;
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.7;
    }

    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .btn-submit.loading {
        position: relative;
        color: transparent;
    }

    .btn-submit.loading .loading-spinner {
        display: inline-block;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE LAYOUT MOBILE ========== */
        .review-page {
            padding: 20px 15px !important;
            min-height: calc(100vh - 40px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* ========== REVIEW CARD MOBILE ========== */
        .review-card {
            border-radius: 16px !important;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            max-width: 100% !important;
            width: 100%;
            margin: 0 auto !important;
        }
        
        /* ========== REVIEW HEADER MOBILE ========== */
        .review-header {
            padding: 25px 20px !important;
        }
        
        .review-header h2 {
            font-size: 1.5rem !important;
        }
        
        /* ========== REVIEW BODY MOBILE ========== */
        .review-body {
            padding: 25px 20px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE ========== */
        .product-info {
            flex-direction: column !important;
            text-align: center !important;
            padding: 20px !important;
            margin-bottom: 25px !important;
            border-radius: 10px;
            gap: 15px !important;
        }
        
        .product-image {
            width: 85px !important;
            height: 85px !important;
            border-radius: 10px;
        }
        
        .product-image.custom i {
            font-size: 1.8rem !important;
        }
        
        .product-name {
            font-size: 1.15rem !important;
            margin-bottom: 6px;
        }
        
        .product-type {
            padding: 3px 10px !important;
            font-size: 0.75rem !important;
        }
        
        .product-description {
            font-size: 0.9rem !important;
            line-height: 1.4;
        }
        
        .product-size {
            font-size: 0.9rem !important;
        }
        
        .custom-details {
            padding: 8px !important;
            border-radius: 6px;
            border-left-width: 2px;
            margin-top: 8px;
        }
        
        .custom-label {
            font-size: 0.75rem !important;
        }
        
        .custom-value {
            font-size: 0.85rem !important;
        }
        
        /* ========== RATING SECTION MOBILE ========== */
        .rating-section {
            margin-bottom: 25px !important;
        }
        
        .rating-label {
            font-size: 1rem !important;
            margin-bottom: 12px;
            text-align: center;
        }
        
        .star-rating {
            gap: 6px !important;
        }
        
        .star {
            font-size: 2rem !important;
        }
        
        .star:hover,
        .star.active {
            transform: scale(1.08);
        }
        
        .rating-text {
            font-size: 0.85rem !important;
        }
        
        /* ========== FORM GROUP MOBILE ========== */
        .form-group {
            margin-bottom: 20px !important;
        }
        
        .form-label {
            font-size: 0.9rem !important;
            margin-bottom: 8px;
        }
        
        .form-control {
            padding: 12px 14px !important;
            font-size: 0.95rem !important;
            border-radius: 10px !important;
            border-width: 1.5px;
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
        }
        
        textarea.form-control {
            min-height: 100px !important;
        }
        
        .char-count {
            font-size: 0.8rem !important;
        }
        
        /* ========== FILE UPLOAD MOBILE ========== */
        .file-upload {
            padding: 20px !important;
            border-radius: 10px;
            border-width: 1.5px dashed;
        }
        
        .file-upload:hover {
            background: rgba(139, 0, 0, 0.01);
        }
        
        .file-upload i {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .file-upload-text {
            font-size: 0.9rem !important;
            margin-bottom: 8px;
        }
        
        .file-upload-hint {
            font-size: 0.8rem !important;
            line-height: 1.3;
        }
        
        /* ========== FILE PREVIEW MOBILE ========== */
        #file-preview {
            margin-top: 15px !important;
            gap: 8px !important;
        }
        
        .preview-image,
        .preview-video {
            width: 70px !important;
            height: 70px !important;
            border-radius: 6px;
            border-width: 1.5px;
        }
        
        .remove-file {
            width: 22px !important;
            height: 22px !important;
            top: -6px;
            right: -6px;
            font-size: 0.75rem !important;
        }
        
        /* ========== SUBMIT BUTTON MOBILE ========== */
        .btn-submit {
            padding: 14px 30px !important;
            font-size: 1rem !important;
            border-radius: 10px;
            margin-top: 15px !important;
            min-height: 50px;
        }
        
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.25);
        }
        
        .loading-spinner {
            width: 18px !important;
            height: 18px !important;
            border-width: 1.5px;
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
        
        /* ========== REVIEW PAGE MOBILE KECIL ========== */
        .review-page {
            padding: 15px 12px !important;
        }
        
        /* ========== REVIEW CARD MOBILE KECIL ========== */
        .review-card {
            border-radius: 14px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }
        
        /* ========== REVIEW HEADER MOBILE KECIL ========== */
        .review-header {
            padding: 20px 16px !important;
        }
        
        .review-header h2 {
            font-size: 1.3rem !important;
        }
        
        /* ========== REVIEW BODY MOBILE KECIL ========== */
        .review-body {
            padding: 20px 16px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE KECIL ========== */
        .product-info {
            padding: 16px !important;
            margin-bottom: 20px !important;
            border-radius: 8px;
            gap: 12px !important;
        }
        
        .product-image {
            width: 75px !important;
            height: 75px !important;
            border-radius: 8px;
        }
        
        .product-name {
            font-size: 1.05rem !important;
        }
        
        .product-description {
            font-size: 0.85rem !important;
        }
        
        .product-size {
            font-size: 0.85rem !important;
        }
        
        /* ========== STAR RATING MOBILE KECIL ========== */
        .star {
            font-size: 1.8rem !important;
        }
        
        /* ========== FORM CONTROLS MOBILE KECIL ========== */
        .form-control {
            padding: 10px 12px !important;
            font-size: 0.9rem !important;
            border-radius: 8px !important;
        }
        
        textarea.form-control {
            min-height: 90px !important;
        }
        
        /* ========== FILE UPLOAD MOBILE KECIL ========== */
        .file-upload {
            padding: 16px !important;
        }
        
        .file-upload i {
            font-size: 2.2rem !important;
        }
        
        /* ========== FILE PREVIEW MOBILE KECIL ========== */
        .preview-image,
        .preview-video {
            width: 65px !important;
            height: 65px !important;
        }
        
        /* ========== SUBMIT BUTTON MOBILE KECIL ========== */
        .btn-submit {
            padding: 12px 25px !important;
            font-size: 0.95rem !important;
            min-height: 46px;
            border-radius: 8px;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== REVIEW PAGE MOBILE EKSTRA KECIL ========== */
        .review-page {
            padding: 10px 10px !important;
        }
        
        /* ========== REVIEW CARD MOBILE EKSTRA KECIL ========== */
        .review-card {
            border-radius: 12px !important;
        }
        
        /* ========== REVIEW HEADER MOBILE EKSTRA KECIL ========== */
        .review-header {
            padding: 18px 14px !important;
        }
        
        .review-header h2 {
            font-size: 1.2rem !important;
        }
        
        /* ========== REVIEW BODY MOBILE EKSTRA KECIL ========== */
        .review-body {
            padding: 18px 14px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE EKSTRA KECIL ========== */
        .product-info {
            padding: 14px !important;
            border-radius: 6px;
        }
        
        .product-image {
            width: 65px !important;
            height: 65px !important;
            border-radius: 6px;
        }
        
        .product-name {
            font-size: 1rem !important;
        }
        
        /* ========== STAR RATING MOBILE EKSTRA KECIL ========== */
        .star {
            font-size: 1.6rem !important;
        }
        
        /* ========== FORM CONTROLS MOBILE EKSTRA KECIL ========== */
        .form-control {
            padding: 8px 10px !important;
            font-size: 0.85rem !important;
            border-radius: 6px !important;
            border-width: 1px;
        }
        
        /* ========== FILE UPLOAD MOBILE EKSTRA KECIL ========== */
        .file-upload {
            padding: 14px !important;
        }
        
        .file-upload i {
            font-size: 2rem !important;
        }
        
        /* ========== FILE PREVIEW MOBILE EKSTRA KECIL ========== */
        .preview-image,
        .preview-video {
            width: 60px !important;
            height: 60px !important;
        }
        
        /* ========== SUBMIT BUTTON MOBILE EKSTRA KECIL ========== */
        .btn-submit {
            padding: 10px 20px !important;
            font-size: 0.9rem !important;
            min-height: 44px;
            border-radius: 6px;
        }
        
        .loading-spinner {
            width: 16px !important;
            height: 16px !important;
        }
    }

    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .star:hover {
            transform: none;
        }
        
        .star:active,
        .star.active {
            transform: scale(1.1);
        }
        
        .file-upload:hover {
            border-color: var(--border);
            background: transparent;
        }
        
        .file-upload:active {
            border-color: var(--maroon);
            background: rgba(139, 0, 0, 0.02);
        }
        
        .btn-submit:hover {
            transform: none;
            box-shadow: none;
        }
        
        .btn-submit:active {
            transform: scale(0.98);
        }
        
        .preview-item:active .preview-image {
            transform: scale(0.95);
        }
    }

    /* Landscape mobile optimization */
    @media (max-height: 600px) and (orientation: landscape) {
        .review-page {
            padding: 10px 15px !important;
            min-height: auto;
            align-items: flex-start;
            padding-top: 15px !important;
        }
        
        .review-card {
            margin: 10px auto !important;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .review-body {
            padding: 20px !important;
        }
        
        .product-info {
            padding: 15px !important;
            margin-bottom: 15px !important;
        }
        
        .form-group {
            margin-bottom: 15px !important;
        }
        
        textarea.form-control {
            min-height: 80px !important;
        }
        
        /* Reduce spacing in landscape */
        .mb-3 { margin-bottom: 0.3rem !important; }
        .mb-4 { margin-bottom: 0.4rem !important; }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .review-body {
            padding: 25px;
        }

        .product-info {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }

        .star {
            font-size: 2rem;
        }

        .file-upload {
            padding: 20px;
        }
    }
</style>
@endsection

@section('content')
<div class="review-page">
    <div class="container">
        <!-- Notifikasi -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="review-card">
            <div class="review-header">
                <h2><i class="fas fa-star me-2"></i>Beri Ulasan</h2>
            </div>

            <div class="review-body">
                <!-- Informasi Produk -->
                <div class="product-info">
                   <!-- Tampilan untuk Custom Order -->
@if($orderItem->order->jenis_pesanan === 'custom')
<div class="product-details">
    <h3 class="product-name">{{ $orderItem->jenis_produk ?? 'Produk Custom' }}</h3>
    <span class="product-type type-custom">
        <i class="fas fa-palette me-1"></i>Custom Order
    </span>
    
    @if($orderItem->deskripsi_custom)
    <div class="custom-details">
        <div class="custom-label">Deskripsi Custom:</div>
        <div class="custom-value">{{ $orderItem->deskripsi_custom }}</div>
    </div>
    @endif

    <div class="product-size">
        <!-- PERUBAHAN DI SINI: Gunakan quantity -->
        <strong>Quantity:</strong> {{ $orderItem->quantity > 0 ? $orderItem->quantity : 1 }} pcs | 
        <strong>Harga:</strong> Rp {{ number_format($orderItem->harga ?? 0, 0, ',', '.') }}
    </div>
</div>
@else
<!-- Tampilan untuk Regular Order -->
<div class="product-details">
    <h3 class="product-name">{{ $orderItem->product->nama_produk ?? 'Produk tidak ditemukan' }}</h3>
    <span class="product-type type-regular">
        <i class="fas fa-box me-1"></i>Regular Order
    </span>
    
    @if($orderItem->product && $orderItem->product->deskripsi)
    <div class="product-description">
        {{ Str::limit($orderItem->product->deskripsi, 100) }}
    </div>
    @endif

    <div class="product-size">
        <!-- PERUBAHAN DI SINI: Gunakan quantity -->
        <strong>Quantity:</strong> {{ $orderItem->quantity > 0 ? $orderItem->quantity : 1 }} pcs | 
        <strong>Harga:</strong> Rp {{ number_format($orderItem->harga ?? 0, 0, ',', '.') }}
    </div>
</div>
@endif
                </div>

                <form action="{{ route('user.reviews.store', $orderItem->id) }}" method="POST" enctype="multipart/form-data" id="reviewForm">
                    @csrf

                    <!-- Rating Section -->
                    <div class="rating-section">
                        <label class="rating-label">Nilai Produk <span class="text-danger">*</span></label>
                        <div class="star-rating" id="starRating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star" data-rating="{{ $i }}">
                                    <i class="far fa-star"></i>
                                </span>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 0) }}" required>
                        <div class="rating-text" id="ratingText">Klik bintang untuk memberikan rating</div>
                        @error('rating')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload Foto/Video -->
                    <div class="form-group">
                        <label class="form-label">Foto dan Video (Opsional)</label>
                        <div class="file-upload" onclick="document.getElementById('mediaInput').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div class="file-upload-text">Klik untuk mengunggah foto atau video</div>
                            <div class="file-upload-hint">
                                Format: JPG, PNG, MP4, MOV, AVI | Maksimal 10MB per file
                            </div>
                        </div>
                        <input type="file" id="mediaInput" name="media[]" multiple accept="image/*,video/*" style="display: none;" onchange="previewFiles(this.files)">
                        
                        <div id="file-preview" class="mt-3">
                            @if(old('media_preview'))
                                <!-- Preview files from old input -->
                            @endif
                        </div>
                        @error('media.*')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Ulasan Text -->
                    <div class="form-group">
                        <label class="form-label">Tulis Ulasan (Opsional)</label>
                        <textarea name="review_text" class="form-control" placeholder="Bagikan pengalaman Anda tentang produk ini..." id="reviewText">{{ old('review_text') }}</textarea>
                        <div class="char-count text-muted small mt-1" id="charCount">
                            {{ strlen(old('review_text', '')) }} karakter
                        </div>
                        @error('review_text')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit" id="submitBtn" disabled>
                        <span class="loading-spinner"></span>
                        <span class="btn-text">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Ulasan
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const starRating = document.getElementById('starRating');
        const ratingInput = document.getElementById('ratingInput');
        const ratingText = document.getElementById('ratingText');
        const reviewText = document.getElementById('reviewText');
        const charCount = document.getElementById('charCount');
        const submitBtn = document.getElementById('submitBtn');
        const filePreview = document.getElementById('file-preview');
        const reviewForm = document.getElementById('reviewForm');

        // Set initial rating from old input if exists
        const oldRating = {{ old('rating', 0) }};
        if (oldRating > 0) {
            setRating(oldRating);
        }

        // Set initial character count from old input
        const oldReviewText = '{{ old('review_text', '') }}';
        if (oldReviewText) {
            updateCharCount(oldReviewText.length);
        }

        // Star Rating System
        const stars = starRating.querySelectorAll('.star');
        const ratingTexts = {
            0: 'Klik bintang untuk memberikan rating',
            1: 'Tidak Puas',
            2: 'Kurang Puas',
            3: 'Cukup Puas',
            4: 'Puas',
            5: 'Sangat Puas'
        };

        function setRating(rating) {
            ratingInput.value = rating;
            
            // Update stars display
            stars.forEach((s, index) => {
                const starIcon = s.querySelector('i');
                if (index < rating) {
                    starIcon.className = 'fas fa-star';
                    s.classList.add('active');
                } else {
                    starIcon.className = 'far fa-star';
                    s.classList.remove('active');
                }
            });
            
            // Update rating text
            ratingText.textContent = ratingTexts[rating];
            validateForm();
        }

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                setRating(rating);
            });

            // Hover effect
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                stars.forEach((s, index) => {
                    const starIcon = s.querySelector('i');
                    if (index < rating) {
                        starIcon.className = 'fas fa-star';
                    } else {
                        starIcon.className = 'far fa-star';
                    }
                });
            });

            star.addEventListener('mouseleave', function() {
                const currentRating = parseInt(ratingInput.value);
                stars.forEach((s, index) => {
                    const starIcon = s.querySelector('i');
                    if (index < currentRating) {
                        starIcon.className = 'fas fa-star';
                    } else {
                        starIcon.className = 'far fa-star';
                    }
                });
            });
        });

        // Character count for review text
        function updateCharCount(length) {
            charCount.textContent = `${length} karakter`;
        }

        reviewText.addEventListener('input', function() {
            const length = this.value.length;
            updateCharCount(length);
        });

        // File preview function
        window.previewFiles = function(files) {
            filePreview.innerHTML = '';
            
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    
                    if (file.type.startsWith('image/')) {
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" class="preview-image" alt="Preview">
                            <button type="button" class="remove-file" onclick="removeFile(this)">×</button>
                        `;
                    } else if (file.type.startsWith('video/')) {
                        previewItem.innerHTML = `
                            <div class="preview-video">
                                <i class="fas fa-video"></i>
                                <small class="mt-1">${file.name}</small>
                            </div>
                            <button type="button" class="remove-file" onclick="removeFile(this)">×</button>
                        `;
                    }
                    
                    filePreview.appendChild(previewItem);
                };
                reader.readAsDataURL(file);
            });
        };

        // Remove file from preview
        window.removeFile = function(button) {
            button.parentElement.remove();
        };

        // Form validation - HANYA PERLU RATING SAJA
        function validateForm() {
            const hasRating = ratingInput.value > 0;
            submitBtn.disabled = !hasRating;
        }

        // Form submission handler
        reviewForm.addEventListener('submit', function(e) {
            if (!submitBtn.disabled) {
                // Show loading state
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            } else {
                e.preventDefault();
                alert('Silakan beri rating terlebih dahulu sebelum mengirim ulasan.');
            }
        });

        // Initial validation
        validateForm();
    });
</script>
@endsection