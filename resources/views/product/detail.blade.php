@extends('layouts.app')
@php
    use Illuminate\Support\Str;
@endphp

@section('styles')
<style>
    /* CSS yang sudah ada tetap dipertahankan */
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

    .product-detail-container {
        background: white;
        min-height: 100vh;
        padding: 0 0 40px 0;
    }

    /* Product Gallery Minimalis */
    .product-gallery {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        padding-bottom: 25px;
    }

    .main-image {
        width: 100%;
        height: 400px;
        object-fit: contain;
        background: var(--gray-light);
        padding: 30px;
        border-radius: 12px;
        border: 1px solid var(--border);
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .main-image:hover {
        transform: scale(1.02);
    }

    .thumbnail-container {
        display: flex;
        gap: 8px;
        margin-top: 25px;
        padding-top: 15px;
        justify-content: center;
        flex-wrap: wrap;
        border-top: 1px solid var(--border);
    }

    .thumbnail {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid transparent;
        background: var(--gray-light);
        padding: 4px;
        transition: all 0.2s ease;
    }

    .thumbnail.active,
    .thumbnail:hover {
        border-color: var(--maroon);
    }

    /* Product Info Minimalis */
    .product-info {
        padding: 0;
        background: transparent;
    }

    .product-category {
        color: var(--maroon);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        display: block;
    }

    .product-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gray-dark);
        line-height: 1.3;
        margin-bottom: 16px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .rating-stars {
        color: var(--gold);
    }

    .rating-text {
        color: var(--gray-medium);
        font-size: 0.9rem;
    }

    .product-price {
        font-size: 2rem;
        font-weight: 800;
        color: var(--maroon);
        margin-bottom: 24px;
    }

    /* PreOrder Styles */
    .pre-order-info {
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(139, 0, 0, 0.05);
        border-radius: 10px;
        border-left: 4px solid var(--maroon);
    }

    .pre-order-badge {
        display: inline-flex;
        align-items: center;
        background: var(--maroon);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .pre-order-details {
        font-size: 0.85rem;
    }

    /* Cart and Chat Group */
    .cart-chat-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .cart-form {
        flex: 1;
    }

    .btn-chat-icon {
        background: #25D366;
        color: white;
        border: none;
        width: 46px;
        height: 46px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(37, 211, 102, 0.3);
    }

    .btn-chat-icon:hover {
        background: #128C7E;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
    }

    /* Product Specs */
    .product-specs {
        margin: 24px 0;
        padding: 20px 0;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .spec-item:last-child {
        border-bottom: none;
    }

    .spec-label {
        color: var(--gray-medium);
        font-size: 0.9rem;
    }

    .spec-value {
        color: var(--gray-dark);
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* Action Buttons Minimalis */
    .action-buttons {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        margin-top: 30px;
        align-items: center;
    }

    .btn-buy-now {
        background: var(--maroon);
        color: white;
        border: none;
        padding: 14px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-buy-now:hover {
        background: var(--maroon-dark);
        color: white;
        transform: translateY(-1px);
    }

    .btn-add-cart {
        background: transparent;
        color: var(--maroon);
        border: 1px solid var(--maroon);
        padding: 14px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
    }

    .btn-add-cart:hover {
        background: var(--maroon);
        color: white;
    }

    /* Size Guide Section */
    .size-guide-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
    }

    .size-guide-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .size-guide-image {
        width: 100%;
        max-width: 400px;
        border-radius: 8px;
        border: 1px solid var(--border);
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .size-guide-image:hover {
        transform: scale(1.02);
    }

    /* Tabs Minimalis */
    .detail-tabs {
        margin-top: 50px;
    }

    .nav-tabs-minimal {
        border-bottom: 1px solid var(--border);
        gap: 0;
    }

    .nav-tabs-minimal .nav-link {
        border: none;
        padding: 16px 24px;
        font-weight: 500;
        color: var(--gray-medium);
        background: transparent;
        border-bottom: 2px solid transparent;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }

    .nav-tabs-minimal .nav-link.active {
        color: var(--maroon);
        border-bottom-color: var(--maroon);
        background: transparent;
    }

    .nav-tabs-minimal .nav-link:hover {
        color: var(--maroon);
        background: rgba(139, 0, 0, 0.02);
    }

    .tab-content-minimal {
        padding: 30px 0;
    }

    /* Description */
    .description-content {
        line-height: 1.7;
        color: var(--gray-dark);
        font-size: 0.95rem;
    }

    /* Reviews */
    .reviews-summary {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .average-rating {
        text-align: center;
        min-width: 80px;
    }

    .rating-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--maroon);
        line-height: 1;
    }

    .review-item {
        padding: 20px 0;
        border-bottom: 1px solid var(--border);
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 8px;
    }

    .reviewer-name {
        font-weight: 600;
        color: var(--gray-dark);
        margin: 0;
        font-size: 0.95rem;
    }

    .review-date {
        color: var(--gray-medium);
        font-size: 0.8rem;
    }

    .review-rating {
        color: var(--gold);
        font-size: 0.9rem;
        margin: 4px 0 8px 0;
    }

    .review-text {
        color: var(--gray-dark);
        line-height: 1.6;
        font-size: 0.9rem;
        margin-bottom: 12px;
    }

    .review-photos {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .review-photo {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid var(--border);
        transition: transform 0.3s ease;
    }

    .review-photo:hover {
        transform: scale(1.05);
    }

    .empty-reviews {
        text-align: center;
        padding: 40px 20px;
        color: var(--gray-medium);
    }

    .empty-reviews i {
        font-size: 2rem;
        margin-bottom: 12px;
        opacity: 0.3;
    }

    /* ========== STYLING MODAL BELI & KERANJANG ========== */
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5) !important;
        opacity: 1 !important;
    }

    .modal-backdrop.show {
        opacity: 0.5 !important;
    }

    .modal {
        z-index: 1060;
    }

    .modal-backdrop {
        z-index: 1050;
    }

    body.modal-open {
        overflow: hidden;
        background-color: #f5f5f5 !important;
    }

    .modal-dialog {
        z-index: 1060;
    }

    .btn-maroon {
        background-color: var(--maroon);
        color: white;
        border: 1px solid var(--maroon);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-maroon:hover {
        background-color: var(--maroon-dark);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(128, 0, 0, 0.3);
    }

    .btn-outline-maroon {
        color: var(--maroon);
        border: 2px solid var(--maroon);
        background-color: transparent;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-maroon:hover,
    .btn-outline-maroon.active {
        background-color: var(--maroon);
        color: white;
    }

    /* Style untuk pilihan ukuran */
    .size-option {
        background-color: white;
        border: 2px solid #dee2e6;
        color: #495057;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        min-width: 70px;
    }

    .size-option:hover:not(.disabled) {
        border-color: var(--maroon);
        color: var(--maroon);
        transform: translateY(-1px);
    }

    .size-option.active {
        background-color: rgba(139, 0, 0, 0.1);
        border-color: var(--maroon);
        color: var(--maroon);
        font-weight: 600;
    }

    .size-option.disabled {
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .size-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #dc3545;
        color: white;
        border-radius: 10px;
        padding: 2px 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .text-maroon {
        color: var(--maroon) !important;
    }

    .bg-maroon {
        background-color: var(--maroon) !important;
    }

    .border-maroon {
        border-color: var(--maroon) !important;
    }

    .bg-maroon-light {
        background-color: #fff5f5 !important;
    }

    /* Style untuk carousel dan gambar */
    .modal-product-image {
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .modal-product-image:hover {
        transform: scale(1.02);
    }

    .carousel-control-custom {
        width: 50px;
        height: 50px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.8;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-size: 1rem;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
    }

    /* Thumbnail container */
    .thumbnail-container-modal {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        z-index: 2;
    }

    .thumbnail-scroll {
        display: flex;
        justify-content: center;
        gap: 8px;
        padding: 0 20px;
        overflow-x: auto;
    }

    .thumbnail-item {
        width: 60px;
        height: 60px;
        border: 2px solid transparent;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .thumbnail-item:hover,
    .thumbnail-item.active-thumbnail {
        border-color: var(--maroon);
        transform: scale(1.1);
    }

    .thumbnail-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Quantity controls */
    .quantity-btn {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--maroon);
    }

    .quantity-input {
        border: 2px solid var(--maroon);
        font-weight: 600;
        height: 40px;
    }

    /* Zoom Modal Styles */
    .zoom-modal {
        z-index: 1060;
    }

    .zoom-modal .modal-dialog {
        max-width: 95vw;
        max-height: 95vh;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }

    .zoom-modal .modal-content {
        background: rgba(0, 0, 0, 0.95);
        border: none;
        border-radius: 0;
        width: 100%;
        height: 100%;
    }

    .zoom-modal .modal-header {
        border-bottom: none;
        position: absolute;
        top: 0;
        right: 0;
        z-index: 10;
        padding: 15px;
    }

    .zoom-modal .modal-body {
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        width: 100%;
    }

    .zoom-image-container {
        position: relative;
        max-width: 100%;
        max-height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .zoom-image {
        max-width: 100%;
        max-height: 90vh;
        object-fit: contain;
        transition: transform 0.3s ease;
        cursor: grab;
    }

    .zoom-image:active {
        cursor: grabbing;
    }

    .zoom-controls {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        background: rgba(255, 255, 255, 0.2);
        padding: 10px;
        border-radius: 25px;
        backdrop-filter: blur(10px);
        z-index: 5;
    }

    .zoom-btn {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .zoom-btn:hover {
        background: white;
        transform: scale(1.1);
    }

    /* Custom close button untuk modal zoom */
    .btn-close-custom {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 1.8rem;
        font-weight: 300;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 50%;
        backdrop-filter: blur(10px);
    }

    .btn-close-custom:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    /* Utilities */
    .text-maroon {
        color: var(--maroon);
    }

    .border-light {
        border-color: var(--border) !important;
    }

    /* Page Header - Same as other pages */
    .page-header {
        padding: 25px 0 20px;
        margin-bottom: 30px;
        background: #ffffff;
        border-bottom: 1px solid var(--border);
    }

    /* Breadcrumb Styles - Same as other pages */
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

    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: var(--gray-medium);
        padding: 0 8px;
        font-weight: normal;
    }

    /* Additional Styles for Reviews */
    .reviews-list {
        max-height: 600px;
        overflow-y: auto;
    }

    .review-photo-more {
        width: 60px;
        height: 60px;
        background: rgba(139, 0, 0, 0.8);
        color: white;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        border: 1px solid var(--border);
    }

    .review-photo-more:hover {
        background: var(--maroon);
        transform: scale(1.05);
    }

    .review-media-item {
        position: relative;
    }

    .review-media-item video.review-photo {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid var(--border);
    }

    /* Ensure active tab has red border */
    .nav-tabs-minimal .nav-link.active {
        color: var(--maroon);
        border-bottom-color: var(--maroon);
        background: transparent;
    }

    /* Tab animation */
    .nav-tabs-minimal .nav-link {
        transition: all 0.3s ease;
    }

    /* PERBAIKAN: Force active tab styling */
    .nav-tabs-minimal .nav-link.active {
        color: var(--maroon) !important;
        border-bottom-color: var(--maroon) !important;
        background: transparent !important;
        font-weight: 600;
    }

    /* Pastikan tab non-active tidak memiliki border merah */
    .nav-tabs-minimal .nav-link:not(.active) {
        border-bottom-color: transparent !important;
    }

    /* Animation untuk tab transition */
    .nav-tabs-minimal .nav-link {
        transition: all 0.3s ease-in-out;
    }

    /* Hover effect untuk tab */
    .nav-tabs-minimal .nav-link:hover:not(.active) {
        color: var(--maroon);
        border-bottom-color: rgba(139, 0, 0, 0.3);
    }

    /* ========== MOBILE RESPONSIVE DETAIL PAGE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE HEADER MOBILE ========== */
        .page-header {
            padding: 15px 0 10px !important;
            margin-bottom: 15px !important;
            text-align: center;
        }
        
        /* ========== FIXED: BREADCRUMB MOBILE - SEJAJAR DENGAN PRODUK ========== */
        .breadcrumb-section {
            padding: 0 15px !important;
            margin-bottom: 10px !important;
            text-align: left !important;
            width: 100%;
            box-sizing: border-box;
        }
        
        .breadcrumb {
            font-size: 0.7rem !important;
            flex-wrap: wrap !important;
            justify-content: flex-start !important;
            text-align: left !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100%;
            display: flex !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 4px !important;
            font-size: 0.6rem !important;
        }
        
        /* ========== PRODUCT GALLERY MOBILE ========== */
        .product-gallery {
            padding-bottom: 15px;
            margin: 0 15px;
        }
        
        .main-image {
            height: 250px !important;
            padding: 15px !important;
            border-radius: 10px;
        }
        
        .thumbnail-container {
            margin-top: 15px !important;
            padding-top: 12px !important;
            gap: 6px !important;
        }
        
        .thumbnail {
            width: 45px !important;
            height: 45px !important;
            padding: 2px !important;
            border-radius: 6px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE ========== */
        .product-info {
            padding: 0 15px !important;
            margin-top: 15px !important;
        }
        
        .product-category {
            font-size: 0.65rem !important;
            margin-bottom: 6px !important;
        }
        
        .product-title {
            font-size: 1.2rem !important;
            line-height: 1.2 !important;
            margin-bottom: 10px !important;
        }
        
        .product-rating {
            margin-bottom: 15px !important;
            padding-bottom: 12px !important;
            gap: 6px !important;
        }
        
        .rating-stars {
            font-size: 0.8rem !important;
        }
        
        .rating-text {
            font-size: 0.75rem !important;
        }
        
        .product-price {
            font-size: 1.4rem !important;
            margin-bottom: 15px !important;
        }
        
        /* ========== PREORDER INFO MOBILE ========== */
        .pre-order-info {
            margin-bottom: 15px !important;
            padding: 10px !important;
            border-radius: 8px !important;
            border-left-width: 3px !important;
        }
        
        .pre-order-badge {
            font-size: 0.7rem !important;
            padding: 4px 8px !important;
            margin-bottom: 6px !important;
        }
        
        .pre-order-details {
            font-size: 0.75rem !important;
            line-height: 1.3 !important;
        }
        
        /* ========== PRODUCT SPECS MOBILE ========== */
        .product-specs {
            margin: 18px 0 !important;
            padding: 15px 0 !important;
        }
        
        .spec-item {
            padding: 6px 0 !important;
        }
        
        .spec-label {
            font-size: 0.75rem !important;
        }
        
        .spec-value {
            font-size: 0.8rem !important;
        }
        
        /* ========== FIXED: ACTION BUTTONS MOBILE - LEBIH KECIL UNTUK SEJAJAR ========== */
        .action-buttons {
            margin-top: 20px !important;
            gap: 6px !important;
            grid-template-columns: 1fr auto !important;
            align-items: center;
        }
        
        /* FIXED: Button beli lebih kecil */
        .btn-buy-now {
            flex: 0 1 auto !important;
            min-width: 120px !important;
            max-width: 180px !important;
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
        }
        
        /* FIXED: Button tambah ke keranjang kecil */
        .btn-add-cart {
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            width: auto !important;
        }
        
        .btn-buy-now i, .btn-add-cart i {
            font-size: 0.8rem !important;
        }
        
        /* ========== CART & CHAT GROUP MOBILE - SEJAJAR ========== */
        .cart-chat-group {
            gap: 6px !important;
            flex-wrap: nowrap !important;
        }
        
        .cart-form {
            flex: 1;
        }
        
        /* FIXED: Button chat kecil */
        .btn-chat-icon {
            width: 40px !important;
            height: 40px !important;
            border-radius: 6px !important;
            flex-shrink: 0;
        }
        
        .btn-chat-icon i {
            font-size: 0.9rem !important;
        }
        
        /* ========== SIZE GUIDE MOBILE ========== */
        .size-guide-section {
            margin-top: 20px !important;
            padding-top: 15px !important;
        }
        
        .size-guide-title {
            font-size: 0.9rem !important;
            margin-bottom: 10px !important;
        }
        
        .size-guide-title i {
            font-size: 0.8rem !important;
        }
        
        .size-guide-image {
            max-width: 300px !important;
            border-radius: 6px !important;
        }
        
        /* ========== DETAIL TABS MOBILE ========== */
        .detail-tabs {
            margin-top: 30px !important;
            padding: 0 15px !important;
        }
        
        .nav-tabs-minimal {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        
        .nav-tabs-minimal::-webkit-scrollbar {
            display: none;
        }
        
        .nav-tabs-minimal .nav-link {
            padding: 10px 14px !important;
            font-size: 0.75rem !important;
            white-space: nowrap;
        }
        
        .tab-content-minimal {
            padding: 20px 0 !important;
        }
        
        /* ========== DESCRIPTION CONTENT MOBILE ========== */
        .description-content {
            font-size: 0.8rem !important;
            line-height: 1.6 !important;
        }
        
        /* ========== REVIEWS MOBILE ========== */
        .reviews-summary {
            flex-direction: column !important;
            gap: 15px !important;
            margin-bottom: 20px !important;
            padding-bottom: 15px !important;
            text-align: center;
        }
        
        .average-rating {
            min-width: 70px !important;
        }
        
        .rating-number {
            font-size: 1.6rem !important;
        }
        
        .review-item {
            padding: 15px 0 !important;
        }
        
        .review-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 4px !important;
            margin-bottom: 6px !important;
        }
        
        .reviewer-name {
            font-size: 0.8rem !important;
        }
        
        .review-date {
            font-size: 0.7rem !important;
        }
        
        .review-rating {
            font-size: 0.75rem !important;
            margin: 3px 0 6px 0 !important;
        }
        
        .review-text {
            font-size: 0.75rem !important;
            line-height: 1.5 !important;
            margin-bottom: 8px !important;
        }
        
        .review-photos {
            gap: 6px !important;
        }
        
        .review-photo, 
        .review-media-item video.review-photo,
        .review-photo-more {
            width: 50px !important;
            height: 50px !important;
            border-radius: 5px !important;
        }
        
        .empty-reviews {
            padding: 30px 15px !important;
        }
        
        .empty-reviews i {
            font-size: 1.5rem !important;
            margin-bottom: 8px !important;
        }
        
        .empty-reviews h5 {
            font-size: 0.9rem !important;
            margin-bottom: 4px !important;
        }
        
        .empty-reviews p {
            font-size: 0.75rem !important;
            line-height: 1.3 !important;
        }
        
        /* ========== MODAL BELI & KERANJANG MOBILE ========== */
        #beliModal .modal-dialog,
        #cartModal .modal-dialog {
            margin: 5px !important;
            max-width: calc(100% - 10px) !important;
            max-height: 90vh !important;
            height: 90vh;
        }
        
        #beliModal .modal-content,
        #cartModal .modal-content {
            border-radius: 12px !important;
            height: 100% !important;
            font-size: 0.85rem !important;
        }
        
        /* Single column layout */
        #beliModal .row,
        #cartModal .row {
            flex-direction: column !important;
            margin: 0 !important;
            height: 100%;
        }
        
        #beliModal .col-md-6,
        #cartModal .col-md-6 {
            width: 100% !important;
            padding: 0 !important;
            flex: none;
        }
        
        /* Gambar produk mobile */
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 200px !important;
            min-height: 200px !important;
            max-height: 200px !important;
        }
        
        /* Info produk mobile */
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            height: calc(100% - 200px) !important;
            overflow-y: auto !important;
            padding: 12px !important;
        }
        
        /* Modal Header mobile */
        #beliModal .modal-header,
        #cartModal .modal-header {
            padding: 10px 12px !important;
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            border-bottom: 1px solid var(--border);
        }
        
        #beliModal .modal-title,
        #cartModal .modal-title {
            font-size: 0.85rem !important;
            font-weight: 600;
        }
        
        .btn-close {
            width: 20px !important;
            height: 20px !important;
            font-size: 0.8rem !important;
            padding: 5px;
        }
        
        /* Konten info produk mobile */
        #beliModal h6,
        #cartModal h6 {
            font-size: 0.65rem !important;
            margin-bottom: 2px !important;
            color: var(--gray-medium);
        }
        
        #beliModal h5,
        #cartModal h5 {
            font-size: 0.8rem !important;
            margin-bottom: 5px !important;
            font-weight: 600 !important;
            line-height: 1.2;
            color: var(--gray-dark);
        }
        
        /* Harga mobile */
        #beliModal h3,
        #cartModal h3 {
            font-size: 0.9rem !important;
            margin-bottom: 3px !important;
            color: var(--maroon);
            font-weight: 700;
        }
        
        /* Label form mobile */
        #beliModal .form-label,
        #cartModal .form-label {
            font-size: 0.7rem !important;
            margin-bottom: 4px !important;
            font-weight: 500 !important;
            color: var(--gray-dark);
        }
        
        /* Ukuran options mobile */
        #beliModal .size-option,
        #cartModal .size-option {
            min-width: 40px !important;
            padding: 4px 6px !important;
            font-size: 0.65rem !important;
            border-radius: 6px !important;
            margin: 2px !important;
            border-width: 1.5px !important;
        }
        
        .size-badge {
            font-size: 0.45rem !important;
            padding: 1px 3px !important;
            top: -4px !important;
            right: -4px !important;
        }
        
        /* Quantity controls mobile */
        #beliModal .quantity-btn,
        #cartModal .quantity-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 0.7rem !important;
            border-width: 1.5px;
        }
        
        #beliModal .quantity-input,
        #cartModal .quantity-input {
            width: 35px !important;
            height: 26px !important;
            font-size: 0.75rem !important;
            padding: 0 !important;
            text-align: center;
            border-width: 1.5px;
        }
        
        /* Stok info mobile */
        #beliModal .modalStokInfo,
        #cartModal .modalStokInfo {
            font-size: 0.65rem !important;
            color: var(--gray-medium);
        }
        
        /* Total harga mobile */
        #beliModal .bg-maroon-light,
        #cartModal .bg-maroon-light {
            padding: 6px 8px !important;
            margin: 8px 0 !important;
            border-radius: 6px !important;
            background-color: rgba(139, 0, 0, 0.05) !important;
        }
        
        #beliModal .h5,
        #cartModal .h5 {
            font-size: 0.85rem !important;
            font-weight: 600;
            color: var(--maroon-dark);
        }
        
        /* Tombol beli/keranjang mobile */
        #beliModal .btn-lg,
        #cartModal .btn-lg {
            padding: 7px 10px !important;
            font-size: 0.75rem !important;
            border-radius: 8px !important;
            margin-top: 5px !important;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Thumbnail hidden di mobile */
        #beliModal .thumbnail-container-modal,
        #cartModal .thumbnail-container-modal {
            display: none !important;
        }
        
        /* Carousel controls mobile */
        #beliModal .carousel-control-custom,
        #cartModal .carousel-control-custom {
            width: 26px !important;
            height: 26px !important;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
        }
        
        #beliModal .carousel-control-prev-icon,
        #beliModal .carousel-control-next-icon,
        #cartModal .carousel-control-prev-icon,
        #cartModal .carousel-control-next-icon {
            width: 0.9rem !important;
            height: 0.9rem !important;
            background-size: 0.9rem;
        }
        
        /* Panduan ukuran button mobile */
        #beliModal .btn-outline-maroon.btn-sm,
        #cartModal .btn-outline-maroon.btn-sm {
            padding: 3px 6px !important;
            font-size: 0.65rem !important;
            border-radius: 5px !important;
            border-width: 1.5px;
        }
        
        /* ========== MODAL ZOOM MOBILE ========== */
        #zoomModal .modal-dialog {
            margin: 0 !important;
            max-width: 100% !important;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #zoomModal .modal-content {
            background: rgba(0, 0, 0, 0.95) !important;
            border-radius: 0 !important;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #zoomModal .image-container {
            max-width: 100vw !important;
            max-height: 100vh !important;
            padding: 10px;
        }
        
        #zoomModal .zoomed-image {
            max-width: 100% !important;
            max-height: calc(100vh - 80px) !important;
            object-fit: contain;
        }
        
        #zoomModal .btn-close-custom {
            position: fixed !important;
            top: 10px;
            right: 10px;
            font-size: 1.5rem !important;
            width: 35px !important;
            height: 35px !important;
            margin: 0 !important;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .zoom-controls {
            bottom: 10px !important;
            padding: 8px !important;
            border-radius: 20px !important;
        }
        
        .zoom-btn {
            width: 35px !important;
            height: 35px !important;
            font-size: 0.9rem !important;
        }
        
        /* ========== NOTIFIKASI MOBILE ========== */
        .alert {
            font-size: 0.75rem !important;
            padding: 8px 12px !important;
            margin-bottom: 10px !important;
            border-radius: 6px !important;
            line-height: 1.3;
            border-width: 1px !important;
            margin: 0 15px 10px !important;
        }
        
        .alert-dismissible {
            padding-right: 30px !important;
        }
        
        .alert-dismissible .btn-close {
            padding: 6px !important;
            font-size: 0.7rem !important;
            width: 18px !important;
            height: 18px !important;
        }
        
        .alert-success {
            background-color: rgba(25, 135, 84, 0.08) !important;
            border-color: rgba(25, 135, 84, 0.15) !important;
            color: #198754 !important;
        }
        
        .alert-warning {
            background-color: rgba(255, 193, 7, 0.08) !important;
            border-color: rgba(255, 193, 7, 0.15) !important;
            color: #d39e00 !important;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.08) !important;
            border-color: rgba(220, 53, 69, 0.15) !important;
            color: #c82333 !important;
        }
        
        .alert-info {
            background-color: rgba(13, 110, 253, 0.08) !important;
            border-color: rgba(13, 110, 253, 0.15) !important;
            color: #0c63e4 !important;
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
        
        /* Flex wrap untuk ukuran options */
        #beliModal .d-flex.flex-wrap,
        #cartModal .d-flex.flex-wrap {
            gap: 3px !important;
        }
    }
    
    /* Mobile kecil (max-width: 576px) */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        /* ========== FIXED: BREADCRUMB MOBILE KECIL ========== */
        .breadcrumb-section {
            padding: 0 12px !important;
        }
        
        .breadcrumb {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 3px !important;
            font-size: 0.55rem !important;
        }
        
        /* ========== PRODUCT GALLERY MOBILE KECIL ========== */
        .product-gallery {
            margin: 0 12px !important;
        }
        
        .main-image {
            height: 220px !important;
            padding: 12px !important;
        }
        
        .thumbnail {
            width: 40px !important;
            height: 40px !important;
            border-radius: 5px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE KECIL ========== */
        .product-info {
            padding: 0 12px !important;
        }
        
        .product-title {
            font-size: 1.1rem !important;
        }
        
        .product-price {
            font-size: 1.3rem !important;
        }
        
        /* ========== FIXED: ACTION BUTTONS MOBILE KECIL - LEBIH KECIL LAGI ========== */
        .action-buttons {
            gap: 4px !important;
        }
        
        .btn-buy-now {
            min-width: 100px !important;
            max-width: 150px !important;
            padding: 7px 10px !important;
            font-size: 0.7rem !important;
            min-height: 36px;
            gap: 3px;
        }
        
        .btn-add-cart {
            padding: 7px 10px !important;
            font-size: 0.7rem !important;
            min-height: 36px;
            gap: 3px;
        }
        
        .btn-buy-now i, .btn-add-cart i {
            font-size: 0.75rem !important;
        }
        
        /* ========== CART & CHAT GROUP MOBILE KECIL ========== */
        .btn-chat-icon {
            width: 36px !important;
            height: 36px !important;
        }
        
        .btn-chat-icon i {
            font-size: 0.85rem !important;
        }
        
        /* ========== TABS MOBILE KECIL ========== */
        .nav-tabs-minimal .nav-link {
            padding: 8px 12px !important;
            font-size: 0.7rem !important;
        }
        
        /* ========== MODAL MOBILE KECIL ========== */
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 180px !important;
            min-height: 180px !important;
            max-height: 180px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            height: calc(100% - 180px) !important;
            padding: 10px !important;
        }
        
        #beliModal .modal-title,
        #cartModal .modal-title {
            font-size: 0.8rem !important;
        }
        
        #beliModal h5,
        #cartModal h5 {
            font-size: 0.75rem !important;
        }
        
        #beliModal h3,
        #cartModal h3 {
            font-size: 0.85rem !important;
        }
        
        #beliModal .size-option,
        #cartModal .size-option {
            min-width: 36px !important;
            padding: 3px 5px !important;
            font-size: 0.6rem !important;
        }
        
        #beliModal .quantity-btn,
        #cartModal .quantity-btn {
            width: 24px !important;
            height: 24px !important;
        }
        
        #beliModal .quantity-input,
        #cartModal .quantity-input {
            width: 32px !important;
            height: 24px !important;
            font-size: 0.7rem !important;
        }
        
        #beliModal .btn-lg,
        #cartModal .btn-lg {
            padding: 6px 8px !important;
            font-size: 0.7rem !important;
            height: 34px;
        }
        
        .carousel-control-custom {
            width: 24px !important;
            height: 24px !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== FIXED: BREADCRUMB MOBILE EKSTRA KECIL ========== */
        .breadcrumb-section {
            padding: 0 10px !important;
        }
        
        .breadcrumb {
            font-size: 0.6rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 2px !important;
            font-size: 0.5rem !important;
        }
        
        /* ========== PRODUCT GALLERY MOBILE EKSTRA KECIL ========== */
        .product-gallery {
            margin: 0 10px !important;
        }
        
        .main-image {
            height: 200px !important;
            padding: 10px !important;
        }
        
        .thumbnail-container {
            gap: 4px !important;
        }
        
        .thumbnail {
            width: 35px !important;
            height: 35px !important;
        }
        
        /* ========== PRODUCT INFO MOBILE EKSTRA KECIL ========== */
        .product-title {
            font-size: 1rem !important;
        }
        
        .product-price {
            font-size: 1.2rem !important;
        }
        
        /* ========== FIXED: ACTION BUTTONS MOBILE EKSTRA KECIL - SUPER KOMPAK ========== */
        .action-buttons {
            grid-template-columns: 1fr !important;
            gap: 6px !important;
        }
        
        /* FIXED: Layout untuk button di mobile ekstra kecil */
        .cart-chat-group {
            width: 100%;
            gap: 6px;
            justify-content: space-between;
        }
        
        .btn-buy-now {
            width: 100% !important;
            max-width: none !important;
            padding: 8px 10px !important;
            font-size: 0.75rem !important;
            min-height: 36px;
        }
        
        .btn-add-cart {
            width: calc(100% - 46px) !important;
            padding: 8px 10px !important;
            font-size: 0.75rem !important;
            min-height: 36px;
        }
        
        .btn-buy-now i, .btn-add-cart i {
            font-size: 0.8rem !important;
        }
        
        .btn-chat-icon {
            width: 36px !important;
            height: 36px !important;
        }
        
        .btn-chat-icon i {
            font-size: 0.8rem !important;
        }
        
        /* ========== TABS MOBILE EKSTRA KECIL ========== */
        .nav-tabs-minimal .nav-link {
            padding: 6px 10px !important;
            font-size: 0.65rem !important;
        }
        
        /* ========== MODAL MOBILE EKSTRA KECIL ========== */
        #beliModal .modal-dialog,
        #cartModal .modal-dialog {
            margin: 3px !important;
            max-width: calc(100% - 6px) !important;
        }
        
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 160px !important;
            min-height: 160px !important;
            max-height: 160px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            padding: 8px !important;
            height: calc(100% - 160px) !important;
        }
        
        #beliModal .size-option,
        #cartModal .size-option {
            min-width: 32px !important;
            padding: 2px 4px !important;
            font-size: 0.55rem !important;
        }
        
        #beliModal .btn-lg,
        #cartModal .btn-lg {
            padding: 5px 7px !important;
            font-size: 0.65rem !important;
            height: 32px;
        }
        
        #beliModal .modal-title,
        #cartModal .modal-title {
            font-size: 0.75rem !important;
        }
        
        /* ========== REVIEW PHOTOS EKSTRA KECIL ========== */
        .review-photo, 
        .review-media-item video.review-photo,
        .review-photo-more {
            width: 45px !important;
            height: 45px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="product-detail-container">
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
                            <li class="breadcrumb-item active">{{ Str::limit($product->nama_produk, 30) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Product Gallery --}}
            <div class="col-lg-6">
                <div class="product-gallery">
                    @if($product->photos->count())
                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($product->photos as $index => $photo)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/'.$photo->path_gambar) }}"
                                             class="main-image"
                                             alt="{{ $product->nama_produk }}"
                                             onclick="openZoomModal('{{ asset('storage/'.$photo->path_gambar) }}')">
                                    </div>
                                @endforeach
                                
                                {{-- Size Guide as Last Slide --}}
                                @if($product->panduan_ukuran)
                                <div class="carousel-item">
                                    <img src="{{ asset('storage/'.$product->panduan_ukuran) }}"
                                         class="main-image"
                                         alt="Panduan Ukuran"
                                         onclick="openZoomModal('{{ asset('storage/'.$product->panduan_ukuran) }}')">
                                </div>
                                @else
                                <div class="carousel-item">
                                    <img src="https://via.placeholder.com/500/FFF8F0/8B0000?text=Panduan+Ukuran+Tidak+Tersedia"
                                         class="main-image"
                                         alt="Panduan Ukuran Tidak Tersedia"
                                         onclick="openZoomModal('https://via.placeholder.com/500/FFF8F0/8B0000?text=Panduan+Ukuran+Tidak+Tersedia')">
                                </div>
                                @endif
                            </div>
                            @if($product->photos->count() > 0)
                                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark bg-opacity-25 rounded-circle p-2"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark bg-opacity-25 rounded-circle p-2"></span>
                                </button>
                            @endif
                        </div>

                        {{-- Thumbnails --}}
                        <div class="thumbnail-container">
                            @foreach($product->photos as $index => $photo)
                                <img src="{{ asset('storage/'.$photo->path_gambar) }}"
                                     class="thumbnail {{ $index == 0 ? 'active' : '' }}"
                                     data-bs-target="#productCarousel"
                                     data-bs-slide-to="{{ $index }}"
                                     alt="Thumbnail {{ $index + 1 }}">
                            @endforeach
                            
                            {{-- Size Guide Thumbnail --}}
                            @if($product->panduan_ukuran)
                            <img src="{{ asset('storage/'.$product->panduan_ukuran) }}"
                                 class="thumbnail"
                                 data-bs-target="#productCarousel"
                                 data-bs-slide-to="{{ $product->photos->count() }}"
                                 alt="Panduan Ukuran">
                            @else
                            <img src="https://via.placeholder.com/60/FFF8F0/8B0000?text=Size"
                                 class="thumbnail"
                                 data-bs-target="#productCarousel"
                                 data-bs-slide-to="{{ $product->photos->count() }}"
                                 alt="Panduan Ukuran">
                            @endif
                        </div>
                    @else
                        <img src="https://via.placeholder.com/500/FFF8F0/8B0000?text=Poppy+Craft"
                             class="main-image"
                             alt="No image"
                             onclick="openZoomModal('https://via.placeholder.com/500/FFF8F0/8B0000?text=Poppy+Craft')">
                    @endif
                </div>
            </div>

            {{-- Product Info --}}
            <div class="col-lg-6">
                <div class="product-info">
                    <span class="product-category">{{ $product->kategori }}</span>
                    <h1 class="product-title">{{ $product->nama_produk }}</h1>
                    
                    <div class="product-rating">
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($avgRating))
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        <span class="rating-text">
                            {{ number_format($avgRating, 1) }} • {{ $totalReview }} Ulasan
                        </span>
                    </div>

                    <div class="product-price">
                        Rp {{ number_format($product->minPrice(), 0, ',', '.') }}
                    </div>

                    {{-- PreOrder Info --}}
                    @if($product->pre_order)
                    <div class="pre-order-info">
                        <div class="pre-order-badge">
                            <i class="fas fa-clock me-2"></i>Pre-Order
                        </div>
                        <div class="pre-order-details">
                            <small class="text-muted">
                                <i class="fas fa-truck me-1"></i>
                                Estimasi Pengiriman: 
                                <strong>4 hari (Area Padang)</strong> • 
                                <strong>7 hari (Luar Padang)</strong>
                            </small>
                        </div>
                    </div>
                    @endif

                    {{-- Product Specs --}}
                    <div class="product-specs">
                        <div class="spec-item">
                            <span class="spec-label">Bahan</span>
                            <span class="spec-value">{{ $product->bahan }}</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Stok Tersedia</span>
                            <span class="spec-value">{{ $product->stokTotal() }} unit</span>
                        </div>
                        @if($product->pre_order)
                        <div class="spec-item">
                            <span class="spec-label">Status</span>
                            <span class="spec-value text-maroon">Pre-Order</span>
                        </div>
                        @endif
                        <div class="spec-item">
                            <span class="spec-label">Kualitas</span>
                            <span class="spec-value">Handmade Premium</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="action-buttons">
                        @auth
                            <button type="button" onclick="openBeliModal({{ $product->id }})" class="btn-buy-now">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Beli</span>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn-buy-now">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Beli</span>
                            </a>
                        @endauth
                        <div class="cart-chat-group">
                            @auth
                                <button type="button" onclick="openCartModal({{ $product->id }})" class="btn-add-cart">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Keranjang</span>
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn-add-cart">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Keranjang</span>
                                </a>
                            @endauth
                            {{-- Chat Button --}}
                            @auth
                            <a href="{{ route('chat.start', ['product_id' => $product->id]) }}" class="btn-chat-icon" title="Chat Admin">
                                <i class="fas fa-comments"></i>
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs Section --}}
        <div class="detail-tabs">
            <ul class="nav nav-tabs nav-tabs-minimal" id="detailTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="deskripsi-tab" data-bs-toggle="tab" data-bs-target="#deskripsi" type="button" role="tab" aria-controls="deskripsi" aria-selected="true">
                        Deskripsi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ulasan-tab" data-bs-toggle="tab" data-bs-target="#ulasan" type="button" role="tab" aria-controls="ulasan" aria-selected="false">
                        Ulasan ({{ $totalReview }})
                    </button>
                </li>
            </ul>

            <div class="tab-content tab-content-minimal" id="detailTabContent">
                {{-- Description Tab --}}
                <div class="tab-pane fade show active" id="deskripsi" role="tabpanel" aria-labelledby="deskripsi-tab">
                    <div class="description-content">
                        {!! nl2br(e($product->deskripsi)) !!}
                    </div>

                    {{-- Size Guide Section --}}
                    @if($product->panduan_ukuran)
                    <div class="size-guide-section">
                        <h5 class="size-guide-title">
                            <i class="fas fa-ruler-combined"></i>
                            Panduan Ukuran
                        </h5>
                        <p class="text-muted mb-3">Gunakan panduan ukuran berikut untuk memilih ukuran yang tepat:</p>
                        <img src="{{ asset('storage/'.$product->panduan_ukuran) }}" 
                             class="size-guide-image"
                             alt="Panduan Ukuran"
                             onclick="openZoomModal('{{ asset('storage/'.$product->panduan_ukuran) }}')">
                    </div>
                    @else
                    <div class="size-guide-section">
                        <h5 class="size-guide-title">
                            <i class="fas fa-ruler-combined"></i>
                            Panduan Ukuran
                        </h5>
                        <p class="text-muted mb-3">Panduan ukuran tidak tersedia untuk produk ini.</p>
                    </div>
                    @endif
                </div>

                {{-- Reviews Tab --}}
                <div class="tab-pane fade" id="ulasan" role="tabpanel" aria-labelledby="ulasan-tab">
                    @if($totalReview > 0)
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
                            </div>
                            <div>
                                <h5 class="mb-2">Ulasan Pelanggan</h5>
                                <p class="text-muted mb-0">Berdasarkan {{ $totalReview }} ulasan</p>
                            </div>
                        </div>

                        {{-- Reviews List dengan Limit 3 --}}
                        <div class="reviews-list">
                            @foreach($product->reviews->take(3) as $review)
                                <div class="review-item">
                                    <div class="review-header">
                                        <h6 class="reviewer-name">{{ $review->user->name }}</h6>
                                        <span class="review-date">{{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                    
                                    <div class="review-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                ⭐
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                        <span class="ms-1">{{ $review->rating }}/5</span>
                                    </div>
                                    
                                    <div class="review-text">
                                        {{ Str::limit($review->ulasan, 150) }}
                                        @if(strlen($review->ulasan) > 150)
    <a href="{{ route('product.review.detail', $review->id) }}" class="text-maroon text-decoration-none fw-semibold">
        Baca selengkapnya
    </a>
@endif
                                    </div>

                                    @if($review->review_text)
                                    <div class="review-text">
                                        {{ Str::limit($review->review_text, 150) }}
                                        @if(strlen($review->review_text) > 150)
                                    </div>
                                    <a href="#" class="read-more-link" data-review-id="{{ $review->id }}">
                                        Baca selengkapnya
                                    </a>
@endif
                                    </div>
                                    @endif

                                    {{-- FIX: Decode JSON media dulu --}}
                                    @php
                                        $mediaArray = $review->media ? json_decode($review->media, true) : [];
                                    @endphp
                                    @if(!empty($mediaArray))
                                        <div class="review-photos">
                                            @php
                                                // Ambil hanya 3 media pertama dari array
                                                $limitedMedia = array_slice($mediaArray, 0, 3);
                                            @endphp
                                            
                                            @foreach($limitedMedia as $media)
                                            @php
                                                $isVideo = in_array(pathinfo($media, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']);
                                            @endphp
                                            <div class="review-photo-item">
                                                @if($isVideo)
                                                    <div class="review-video-thumbnail">
                                                        <i class="fas fa-play"></i>
                                                    </div>
                                                @else
                                                    <img src="{{ asset('storage/' . $media) }}" 
                                                         alt="Review photo" 
                                                         class="review-photo">
                                                @endif
                                            </div>
                                            @endforeach

                                            @if(count($mediaArray) > 3)
                                                <div class="review-photo-more">
                                                    +{{ count($mediaArray) - 3 }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    
                                </div>
                            @endforeach
                        </div>

                        {{-- Tombol Lihat Semua Ulasan --}}
                        @if($totalReview > 3)
                        <div class="text-center mt-4">
                            <a href="{{ route('product.reviews', $product->id) }}" class="btn btn-outline-maroon">
                                <i class="fas fa-list me-2"></i>Lihat Semua Ulasan ({{ $totalReview }})
                            </a>
                        </div>
                        @endif

                    @else
                        <div class="empty-reviews">
                            <i class="fas fa-comment"></i>
                            <h6 class="mb-2">Belum Ada Ulasan</h6>
                            <p class="text-muted small">Jadilah yang pertama memberikan ulasan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ========== MODAL BELI PRODUK ========== -->
        <div class="modal fade" id="beliModal" tabindex="-1" aria-labelledby="beliModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-md-down">
                <div class="modal-content border-0 shadow-lg">
                    <!-- Header -->
                    <div class="modal-header bg-maroon text-white position-relative">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-shopping-cart me-2"></i>Pilih Varian
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <!-- Gambar Produk -->
                            <div class="col-md-6">
                                <div class="position-relative h-100">
                                    <div id="modalCarousel" class="carousel slide h-100" data-bs-ride="false">
                                        <div class="carousel-inner h-100" id="modalCarouselInner">
                                            <!-- Gambar akan diisi via JavaScript -->
                                        </div>

                                        <button class="carousel-control-prev carousel-control-custom" type="button" data-bs-target="#modalCarousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon bg-maroon rounded-circle"></span>
                                        </button>
                                        <button class="carousel-control-next carousel-control-custom" type="button" data-bs-target="#modalCarousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon bg-maroon rounded-circle"></span>
                                        </button>
                                    </div>

                                    <!-- Thumbnail -->
                                    <div class="thumbnail-container-modal" id="modalThumbnailContainer">
                                        <div class="thumbnail-scroll" id="modalThumbnailScroll">
                                            <!-- Thumbnail akan diisi via JavaScript -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Produk -->
                            <div class="col-md-6">
                                <div class="p-4 h-100 d-flex flex-column">
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-1" id="modalKategori">Produk</h6>
                                        <h5 class="fw-bold text-maroon mb-2" id="modalNamaProduk">Nama Produk</h5>
                                    </div>
                                    
                                    <!-- Harga -->
                                    <div class="mb-4">
                                        <h3 class="h4 text-danger fw-bold mb-1" id="modalHarga">
                                            Rp 0
                                        </h3>
                                        <div class="d-flex align-items-center" id="modalDiskonContainer" style="display: none !important;">
                                            <span class="text-muted text-decoration-line-through small me-2" id="modalHargaAsli">
                                                Rp 0
                                            </span>
                                            <span class="badge bg-success small" id="modalDiskonPercent">0% OFF</span>
                                        </div>
                                    </div>

                                    <!-- Panduan Ukuran -->
                                    <div class="mb-4" id="modalPanduanContainer">
                                        <button type="button" class="btn btn-outline-maroon btn-sm" id="modalPanduanBtn">
                                            <i class="fas fa-ruler me-1"></i>Panduan Ukuran
                                        </button>
                                    </div>

                                    <!-- Pilihan Ukuran -->
                                    <div class="mb-4" id="modalUkuranContainer">
                                        <label class="form-label fw-semibold text-dark mb-3">
                                            <i class="fas fa-arrows-alt-h me-1"></i>Pilih Ukuran:
                                        </label>
                                        <div class="d-flex flex-wrap gap-2" id="modalUkuranOptions">
                                            <!-- Pilihan ukuran akan diisi via JavaScript -->
                                        </div>
                                    </div>

                                    <!-- Jumlah -->
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold text-dark mb-3">
                                            <i class="fas fa-calculator me-1"></i>Jumlah:
                                        </label>
                                        <div class="d-flex align-items-center">
                                            <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="modalMinus">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" id="modalQty" class="form-control text-center mx-3 quantity-input" 
                                                   value="1" min="1" max="10">
                                            <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="modalPlus">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <small class="ms-3 text-muted" id="modalStokInfo">
                                                Stok: <span class="fw-bold">0</span>
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Total -->
                                    <div class="bg-maroon-light rounded p-3 mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-dark">Total Pembayaran:</span>
                                            <span class="h5 text-danger fw-bold mb-0" id="totalHarga">
                                                Rp 0
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Tombol Beli Sekarang - Diubah untuk redirect ke checkout -->
                                    <div class="mt-auto">
                                        <button type="button" onclick="proceedToCheckout()" class="btn btn-maroon btn-lg w-100 py-3">
                                            <i class="fas fa-bolt me-2"></i>Beli Sekarang
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== MODAL KERANJANG ========== -->
        <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-md-down">
                <div class="modal-content border-0 shadow-lg">
                    <!-- Header -->
                    <div class="modal-header bg-maroon text-white position-relative">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-cart-plus me-2"></i>Masukkan ke Keranjang
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <!-- Gambar Produk -->
                            <div class="col-md-6">
                                <div class="position-relative h-100">
                                    <div id="cartModalCarousel" class="carousel slide h-100" data-bs-ride="false">
                                        <div class="carousel-inner h-100" id="cartModalCarouselInner">
                                            <!-- Gambar akan diisi via JavaScript -->
                                        </div>

                                        <button class="carousel-control-prev carousel-control-custom" type="button" data-bs-target="#cartModalCarousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon bg-maroon rounded-circle"></span>
                                        </button>
                                        <button class="carousel-control-next carousel-control-custom" type="button" data-bs-target="#cartModalCarousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon bg-maroon rounded-circle"></span>
                                        </button>
                                    </div>

                                    <!-- Thumbnail -->
                                    <div class="thumbnail-container-modal" id="cartModalThumbnailContainer">
                                        <div class="thumbnail-scroll" id="cartModalThumbnailScroll">
                                            <!-- Thumbnail akan diisi via JavaScript -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Produk -->
                            <div class="col-md-6">
                                <div class="p-4 h-100 d-flex flex-column">
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-1" id="cartModalKategori">Produk</h6>
                                        <h5 class="fw-bold text-maroon mb-2" id="cartModalNamaProduk">Nama Produk</h5>
                                    </div>
                                    
                                    <!-- Harga -->
                                    <div class="mb-4">
                                        <h3 class="h4 text-danger fw-bold mb-1" id="cartModalHarga">
                                            Rp 0
                                        </h3>
                                        <div class="d-flex align-items-center" id="cartModalDiskonContainer" style="display: none !important;">
                                            <span class="text-muted text-decoration-line-through small me-2" id="cartModalHargaAsli">
                                                Rp 0
                                            </span>
                                            <span class="badge bg-success small" id="cartModalDiskonPercent">0% OFF</span>
                                        </div>
                                    </div>

                                    <!-- Panduan Ukuran -->
                                    <div class="mb-4" id="cartModalPanduanContainer">
                                        <button type="button" class="btn btn-outline-maroon btn-sm" id="cartModalPanduanBtn">
                                            <i class="fas fa-ruler me-1"></i>Panduan Ukuran
                                        </button>
                                    </div>

                                    <!-- Pilihan Ukuran -->
                                    <div class="mb-4" id="cartModalUkuranContainer">
                                        <label class="form-label fw-semibold text-dark mb-3">
                                            <i class="fas fa-arrows-alt-h me-1"></i>Pilih Ukuran:
                                        </label>
                                        <div class="d-flex flex-wrap gap-2" id="cartModalUkuranOptions">
                                            <!-- Pilihan ukuran akan diisi via JavaScript -->
                                        </div>
                                    </div>

                                    <!-- Jumlah -->
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold text-dark mb-3">
                                            <i class="fas fa-calculator me-1"></i>Jumlah:
                                        </label>
                                        <div class="d-flex align-items-center">
                                            <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="cartModalMinus">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" id="cartModalQty" class="form-control text-center mx-3 quantity-input" 
                                                   value="1" min="1" max="10">
                                            <button type="button" class="btn btn-outline-maroon quantity-btn rounded-circle" id="cartModalPlus">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <small class="ms-3 text-muted" id="cartModalStokInfo">
                                                Stok: <span class="fw-bold">0</span>
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Total -->
                                    <div class="bg-maroon-light rounded p-3 mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-dark">Total:</span>
                                            <span class="h5 text-danger fw-bold mb-0" id="cartModalTotalHarga">
                                                Rp 0
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Tombol Masukkan ke Keranjang -->
                                    <div class="mt-auto">
                                        <button type="button" onclick="addToCartFromModal()" class="btn btn-maroon btn-lg w-100 py-3">
                                            <i class="fas fa-cart-plus me-2"></i>Masukkan ke Keranjang
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Panduan Ukuran -->
        <div class="modal fade" id="panduanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-maroon text-white">
                        <h5 class="modal-title fw-bold"><i class="fas fa-ruler-combined me-2"></i>Panduan Ukuran</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-0">
                        <img id="panduanUkuranImage" src="" class="img-fluid rounded" alt="Panduan Ukuran" style="max-height: 80vh; object-fit: contain;">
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
                            <img id="zoomedImage" src="" class="zoomed-image" alt="Zoomed Product Image">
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
// Data produk untuk modal
let productData = {!! json_encode($product) !!};

// ========== FUNGSI UNTUK PROSES KE CHECKOUT ==========

// Fungsi untuk proses ke checkout
function proceedToCheckout() {
    try {
        console.log('=== DEBUG PROCEED TO CHECKOUT ===');
        
        // Ambil data dari modal
        const productId = document.getElementById('modalProductId').value;
        const sizeId = document.getElementById('modalSizeId') ? document.getElementById('modalSizeId').value : '';
        const quantity = document.getElementById('modalQty').value;
        
        console.log('Checkout Data:', {
            productId,
            sizeId,
            quantity
        });

        // Validasi data
        if (!productId) {
            alert('Produk tidak valid');
            return;
        }

        // Validasi stok
        const stokText = document.getElementById('modalStokInfo').textContent;
        const stok = parseInt(stokText.replace(/[^\d]/g, '')) || 0;
        if (parseInt(quantity) > stok) {
            alert(`Stok tidak mencukupi. Stok tersedia: ${stok}`);
            return;
        }

        if (parseInt(quantity) < 1) {
            alert('Jumlah produk harus minimal 1');
            return;
        }

        // Siapkan data untuk checkout
        const checkoutData = {
            product_id: productId,
            quantity: parseInt(quantity)
        };

        // Tambahkan size_id jika ada
        if (sizeId && sizeId !== '') {
            checkoutData.product_size_id = sizeId;
        }

        console.log('Data checkout yang akan dikirim:', checkoutData);

        // Tampilkan loading state
        const submitBtn = document.querySelector('#beliModal .btn-maroon');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        submitBtn.disabled = true;

        // Kirim data ke server untuk checkout
        fetch('{{ route("checkout.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify(checkoutData)
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || 'Terjadi kesalahan saat memproses checkout');
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Response checkout dari server:', data);
            
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            if (data.success) {
                // Redirect ke halaman checkout
                console.log('Redirecting to checkout...');
                window.location.href = data.redirect_url || '{{ route("checkout.index") }}';
                
            } else {
                alert(data.message || 'Gagal memproses checkout');
            }
        })
        .catch(error => {
            console.error('Error checkout:', error);
            
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            // Jika error, coba redirect langsung ke checkout dengan parameter
            console.log('Fallback: Redirect langsung ke checkout');
            redirectToCheckoutDirectly(productId, sizeId, quantity);
        });

    } catch (error) {
        console.error('Error dalam proceedToCheckout:', error);
        alert('Terjadi kesalahan saat memproses checkout: ' + error.message);
    }
}

// Fallback function untuk redirect langsung ke checkout
function redirectToCheckoutDirectly(productId, sizeId, quantity) {
    try {
        // Buat URL checkout dengan parameter
        let checkoutUrl = '{{ route("checkout.index") }}';
        
        // Tambahkan parameter ke URL
        const params = new URLSearchParams();
        params.append('product_id', productId);
        params.append('quantity', quantity);
        
        if (sizeId && sizeId !== '') {
            params.append('product_size_id', sizeId);
        }
        
        checkoutUrl += '?' + params.toString();
        
        console.log('Redirecting to:', checkoutUrl);
        window.location.href = checkoutUrl;
        
    } catch (error) {
        console.error('Error redirect langsung:', error);
        alert('Gagal mengarahkan ke halaman checkout. Silakan coba lagi.');
    }
}

// ========== FUNGSI MODAL BELI ==========

// FUNGSI MODAL BELI - DIPERBAIKI
function openBeliModal(productId) {
    console.log('=== DEBUG OPEN BELI MODAL ===');
    console.log('Product ID:', productId);
    console.log('Product Data:', productData);
    
    try {
        if (!productData) {
            console.error('Produk tidak ditemukan di data lokal');
            alert('Produk tidak ditemukan');
            return;
        }

        console.log('Data produk ditemukan:', productData);
        populateBeliModalWithProductData(productData);
        
        const beliModal = new bootstrap.Modal(document.getElementById('beliModal'));
        beliModal.show();

    } catch (error) {
        console.error('Error detail:', error);
        console.error('Error stack:', error.stack);
        alert('Terjadi kesalahan saat membuka modal beli: ' + error.message);
    }
}

// Fungsi untuk mengisi modal beli dengan data produk - DIPERBAIKI TOTAL
function populateBeliModalWithProductData(product) {
    try {
        console.log('Populating beli modal with product:', product);
        
        // Set informasi dasar produk
        document.getElementById('modalKategori').textContent = product.kategori || 'Produk';
        document.getElementById('modalNamaProduk').textContent = product.nama_produk || 'Nama Produk';
        
        // Buat hidden input untuk product_id jika belum ada
        if (!document.getElementById('modalProductId')) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = 'modalProductId';
            document.querySelector('#beliModal .modal-body').appendChild(hiddenInput);
        }
        document.getElementById('modalProductId').value = product.id;
        
        // Set gambar produk
        const carouselInner = document.getElementById('modalCarouselInner');
        const thumbnailScroll = document.getElementById('modalThumbnailScroll');
        
        carouselInner.innerHTML = '';
        thumbnailScroll.innerHTML = '';
        
        // Cek apakah product.photos ada dan merupakan array
        if (product.photos && Array.isArray(product.photos) && product.photos.length > 0) {
            product.photos.forEach((photo, index) => {
                const imageUrl = photo.path_gambar ? `/storage/${photo.path_gambar}` : 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
                
                // Carousel item
                const carouselItem = document.createElement('div');
                carouselItem.className = `carousel-item h-100 ${index === 0 ? 'active' : ''}`;
                carouselItem.innerHTML = `
                    <img src="${imageUrl}" 
                         class="d-block w-100 h-100 modal-product-image" 
                         alt="${product.nama_produk}"
                         style="object-fit: contain; background-color: #f8f9fa; cursor: pointer;"
                         onclick="openZoomModal('${imageUrl}')">
                `;
                carouselInner.appendChild(carouselItem);
                
                // Thumbnail item
                const thumbnailItem = document.createElement('div');
                thumbnailItem.className = `thumbnail-item ${index === 0 ? 'active-thumbnail' : ''}`;
                thumbnailItem.setAttribute('data-bs-target', '#modalCarousel');
                thumbnailItem.setAttribute('data-bs-slide-to', index);
                thumbnailItem.innerHTML = `
                    <img src="${imageUrl}" class="thumbnail-img" alt="Thumbnail ${index + 1}">
                `;
                thumbnailScroll.appendChild(thumbnailItem);
            });
            
            document.getElementById('modalThumbnailContainer').style.display = 'block';
        } else {
            // Default image jika tidak ada foto
            const defaultImage = 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
            carouselInner.innerHTML = `
                <div class="carousel-item active h-100">
                    <img src="${defaultImage}" 
                         class="d-block w-100 h-100 modal-product-image" 
                         alt="${product.nama_produk}"
                         style="object-fit: contain; background-color: #f8f9fa; cursor: pointer;"
                         onclick="openZoomModal('${defaultImage}')">
                </div>
            `;
            document.getElementById('modalThumbnailContainer').style.display = 'none';
        }
        
        // Set panduan ukuran
        setupPanduanUkuran(product, 'modal');
        
        // Set pilihan ukuran
        setupUkuranOptions(product, 'modal');
        
        // Reset quantity
        document.getElementById('modalQty').value = 1;
        
        // Update total harga
        updateBeliModalTotalHarga();
        
    } catch (error) {
        console.error('Error dalam populateBeliModal:', error);
        throw error;
    }
}

// ========== FUNGSI MODAL KERANJANG ==========

// Fungsi untuk membuka modal keranjang - DIPERBAIKI
function openCartModal(productId) {
    console.log('=== DEBUG OPEN CART MODAL ===');
    console.log('Product ID:', productId);
    
    try {
        if (!productData) {
            console.error('Produk tidak ditemukan di data lokal');
            alert('Produk tidak ditemukan');
            return;
        }

        console.log('Data produk ditemukan:', productData);
        populateCartModalWithProductData(productData);
        
        const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
        cartModal.show();

    } catch (error) {
        console.error('Error detail:', error);
        console.error('Error stack:', error.stack);
        alert('Terjadi kesalahan saat membuka modal keranjang: ' + error.message);
    }
}

// Fungsi untuk mengisi modal keranjang dengan data produk - DIPERBAIKI
function populateCartModalWithProductData(product) {
    try {
        console.log('Populating cart modal with product:', product);
        
        // Set informasi dasar produk
        document.getElementById('cartModalKategori').textContent = product.kategori || 'Produk';
        document.getElementById('cartModalNamaProduk').textContent = product.nama_produk || 'Nama Produk';
        
        // Buat hidden input untuk product_id jika belum ada
        if (!document.getElementById('cartModalProductId')) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = 'cartModalProductId';
            document.querySelector('#cartModal .modal-body').appendChild(hiddenInput);
        }
        document.getElementById('cartModalProductId').value = product.id;
        
        // Set gambar produk
        const carouselInner = document.getElementById('cartModalCarouselInner');
        const thumbnailScroll = document.getElementById('cartModalThumbnailScroll');
        
        carouselInner.innerHTML = '';
        thumbnailScroll.innerHTML = '';
        
        // Cek apakah product.photos ada dan merupakan array
        if (product.photos && Array.isArray(product.photos) && product.photos.length > 0) {
            product.photos.forEach((photo, index) => {
                const imageUrl = photo.path_gambar ? `/storage/${photo.path_gambar}` : 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
                
                // Carousel item
                const carouselItem = document.createElement('div');
                carouselItem.className = `carousel-item h-100 ${index === 0 ? 'active' : ''}`;
                carouselItem.innerHTML = `
                    <img src="${imageUrl}" 
                         class="d-block w-100 h-100 modal-product-image" 
                         alt="${product.nama_produk}"
                         style="object-fit: contain; background-color: #f8f9fa; cursor: pointer;"
                         onclick="openZoomModal('${imageUrl}')">
                `;
                carouselInner.appendChild(carouselItem);
                
                // Thumbnail item
                const thumbnailItem = document.createElement('div');
                thumbnailItem.className = `thumbnail-item ${index === 0 ? 'active-thumbnail' : ''}`;
                thumbnailItem.setAttribute('data-bs-target', '#cartModalCarousel');
                thumbnailItem.setAttribute('data-bs-slide-to', index);
                thumbnailItem.innerHTML = `
                    <img src="${imageUrl}" class="thumbnail-img" alt="Thumbnail ${index + 1}">
                `;
                thumbnailScroll.appendChild(thumbnailItem);
            });
            
            document.getElementById('cartModalThumbnailContainer').style.display = 'block';
        } else {
            // Default image jika tidak ada foto
            const defaultImage = 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
            carouselInner.innerHTML = `
                <div class="carousel-item active h-100">
                    <img src="${defaultImage}" 
                         class="d-block w-100 h-100 modal-product-image" 
                         alt="${product.nama_produk}"
                         style="object-fit: contain; background-color: #f8f9fa; cursor: pointer;"
                         onclick="openZoomModal('${defaultImage}')">
                </div>
            `;
            document.getElementById('cartModalThumbnailContainer').style.display = 'none';
        }
        
        // Set panduan ukuran
        setupPanduanUkuran(product, 'cartModal');
        
        // Set pilihan ukuran
        setupUkuranOptions(product, 'cartModal');
        
        // Reset quantity
        document.getElementById('cartModalQty').value = 1;
        
        // Update total harga
        updateCartModalTotalHarga();
        
    } catch (error) {
        console.error('Error dalam populateCartModal:', error);
        throw error;
    }
}

// ========== FUNGSI UMUM UNTUK KEDUA MODAL ==========

// Fungsi setup pilihan ukuran - DIPERBAIKI untuk modal beli
function setupUkuranOptions(product, modalType) {
    try {
        const ukuranOptions = document.getElementById(`${modalType}UkuranOptions`);
        ukuranOptions.innerHTML = '';
        
        // Buat hidden input untuk product_size_id jika belum ada
        if (!document.getElementById(`${modalType}SizeId`)) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = `${modalType}SizeId`;
            const modalBody = document.querySelector(`#${modalType === 'modal' ? 'beliModal' : 'cartModal'} .modal-body`);
            if (modalBody) {
                modalBody.appendChild(hiddenInput);
            }
        }
        
        // Cek apakah product.sizes ada dan merupakan array
        if (product.sizes && Array.isArray(product.sizes) && product.sizes.length > 0) {
            let selectedSize = null;
            let hasAvailableSize = false;
            
            product.sizes.forEach((size, index) => {
                // Pastikan size memiliki properti yang diperlukan
                if (!size.nama_ukuran) {
                    console.warn('Size data tidak valid:', size);
                    return;
                }
                
                const sizeOption = document.createElement('button');
                sizeOption.type = 'button';
                sizeOption.className = `size-option ${(size.stok > 0) ? '' : 'disabled'} ${index === 0 && size.stok > 0 ? 'active' : ''}`;
                sizeOption.textContent = size.nama_ukuran;
                
                if (size.stok > 0) {
                    sizeOption.onclick = function() {
                        // Hapus active dari semua ukuran
                        document.querySelectorAll(`#${modalType}UkuranOptions .size-option`).forEach(opt => {
                            opt.classList.remove('active');
                        });
                        
                        // Set active pada ukuran yang dipilih
                        this.classList.add('active');
                        selectedSize = size;
                        
                        // Update harga dan stok
                        updateHargaDanStok(size, modalType);
                    };
                    
                    // Set ukuran pertama yang tersedia sebagai default
                    if (index === 0 && !selectedSize) {
                        selectedSize = size;
                        sizeOption.classList.add('active');
                        hasAvailableSize = true;
                    }
                } else {
                    sizeOption.disabled = true;
                    const habisBadge = document.createElement('span');
                    habisBadge.className = 'size-badge';
                    habisBadge.textContent = 'Habis';
                    sizeOption.appendChild(habisBadge);
                }
                
                ukuranOptions.appendChild(sizeOption);
            });
            
            // Update harga dan stok untuk ukuran pertama yang tersedia
            if (selectedSize && hasAvailableSize) {
                updateHargaDanStok(selectedSize, modalType);
            } else {
                // Jika tidak ada ukuran yang tersedia, tampilkan stok 0
                document.getElementById(`${modalType}Harga`).textContent = 'Rp 0';
                document.getElementById(`${modalType}StokInfo`).innerHTML = `Stok: <strong>0</strong>`;
                document.getElementById(`${modalType}Qty`).max = 0;
                document.getElementById(`${modalType}Qty`).value = 0;
            }
            
            document.getElementById(`${modalType}UkuranContainer`).style.display = 'block';
        } else {
            // Jika tidak ada ukuran, gunakan harga produk utama
            const harga = product.harga || 0;
            const stok = product.stok || 0;
            document.getElementById(`${modalType}Harga`).textContent = 'Rp ' + Number(harga).toLocaleString('id-ID');
            document.getElementById(`${modalType}StokInfo`).innerHTML = `Stok: <strong>${stok}</strong>`;
            document.getElementById(`${modalType}Qty`).max = stok;
            document.getElementById(`${modalType}UkuranContainer`).style.display = 'none';
            if (document.getElementById(`${modalType}SizeId`)) {
                document.getElementById(`${modalType}SizeId`).value = '';
            }
        }
    } catch (error) {
        console.error('Error setup ukuran options:', error);
        document.getElementById(`${modalType}UkuranContainer`).style.display = 'none';
    }
}

// Fungsi update harga dan stok berdasarkan ukuran - DIPERBAIKI TOTAL
function updateHargaDanStok(size, modalType) {
    try {
        const harga = size.harga || 0;
        const stok = size.stok || 0;
        
        console.log(`Update ${modalType}: Harga ${harga}, Stok ${stok}`);
        
        document.getElementById(`${modalType}Harga`).textContent = 'Rp ' + Number(harga).toLocaleString('id-ID');
        
        // PERBAIKAN: Gunakan ID yang benar untuk masing-masing modal
        if (modalType === 'modal') {
            document.getElementById('modalStokInfo').innerHTML = `Stok: <strong>${stok}</strong>`;
        } else {
            document.getElementById('cartModalStokInfo').innerHTML = `Stok: <strong>${stok}</strong>`;
        }
        
        document.getElementById(`${modalType}Qty`).max = stok;
        
        // Reset quantity jika melebihi stok
        const currentQty = parseInt(document.getElementById(`${modalType}Qty`).value) || 1;
        if (currentQty > stok) {
            document.getElementById(`${modalType}Qty`).value = stok;
        }
        
        if (document.getElementById(`${modalType}SizeId`)) {
            document.getElementById(`${modalType}SizeId`).value = size.id;
        }
        
        // Update total harga
        if (modalType === 'modal') {
            updateBeliModalTotalHarga();
        } else {
            updateCartModalTotalHarga();
        }
    } catch (error) {
        console.error('Error update harga dan stok:', error);
    }
}

// Fungsi update total harga modal beli - DIPERBAIKI
function updateBeliModalTotalHarga() {
    try {
        const hargaText = document.getElementById('modalHarga').textContent;
        const harga = parseInt(hargaText.replace(/[^\d]/g, '')) || 0;
        const qty = parseInt(document.getElementById('modalQty').value) || 1;
        const total = harga * qty;
        document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    } catch (error) {
        console.error('Error update total beli:', error);
    }
}

// Fungsi update total harga modal keranjang - DIPERBAIKI
function updateCartModalTotalHarga() {
    try {
        const hargaText = document.getElementById('cartModalHarga').textContent;
        const harga = parseInt(hargaText.replace(/[^\d]/g, '')) || 0;
        const qty = parseInt(document.getElementById('cartModalQty').value) || 1;
        const total = harga * qty;
        document.getElementById('cartModalTotalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    } catch (error) {
        console.error('Error update total cart:', error);
    }
}

// Setup panduan ukuran (fungsi yang sudah ada)
function setupPanduanUkuran(product, modalType) {
    try {
        const panduanBtn = document.getElementById(`${modalType}PanduanBtn`);
        if (product.panduan_ukuran) {
            let panduanImageUrl = product.panduan_ukuran;
            if (!panduanImageUrl.startsWith('http') && !panduanImageUrl.startsWith('/storage/')) {
                panduanImageUrl = `/storage/${product.panduan_ukuran}`;
            }
            
            console.log('Panduan ukuran URL:', panduanImageUrl);
            
            // Hapus event listener sebelumnya jika ada
            const newPanduanBtn = panduanBtn.cloneNode(true);
            panduanBtn.parentNode.replaceChild(newPanduanBtn, panduanBtn);
            
            // Tambahkan event listener baru
            newPanduanBtn.addEventListener('click', function() {
                console.log('Membuka panduan ukuran:', panduanImageUrl);
                document.getElementById('panduanUkuranImage').src = panduanImageUrl;
                const panduanModal = new bootstrap.Modal(document.getElementById('panduanModal'));
                panduanModal.show();
            });
            
            document.getElementById(`${modalType}PanduanContainer`).style.display = 'block';
        } else {
            document.getElementById(`${modalType}PanduanContainer`).style.display = 'none';
        }
    } catch (error) {
        console.error('Error setup panduan ukuran:', error);
        document.getElementById(`${modalType}PanduanContainer`).style.display = 'none';
    }
}

// ========== FUNGSI TAMBAH KE KERANJANG ==========

// Fungsi untuk menambahkan ke keranjang dari modal - DIPERBAIKI
function addToCartFromModal() {
    try {
        const productId = document.getElementById('cartModalProductId').value;
        const sizeId = document.getElementById('cartModalSizeId') ? document.getElementById('cartModalSizeId').value : '';
        const quantity = document.getElementById('cartModalQty').value;
        
        console.log('=== DEBUG ADD TO CART ===');
        console.log('Product ID:', productId);
        console.log('Size ID:', sizeId);
        console.log('Quantity:', quantity);
        
        if (!productId) {
            alert('Produk tidak valid');
            return;
        }

        // Validasi stok sebelum mengirim
        const stokText = document.getElementById('cartModalStokInfo').textContent;
        const stok = parseInt(stokText.replace(/[^\d]/g, '')) || 0;
        if (parseInt(quantity) > stok) {
            alert(`Stok tidak mencukupi. Stok tersedia: ${stok}`);
            return;
        }

        if (parseInt(quantity) < 1) {
            alert('Jumlah produk harus minimal 1');
            return;
        }

        // Siapkan data untuk dikirim ke server
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        
        // PERBAIKAN: Gunakan product_size_id bukan size_id
        if (sizeId && sizeId !== '') {
            formData.append('product_size_id', sizeId);
        }

        // Gunakan URL yang benar untuk menambah ke keranjang
        const url = '{{ route("cart.add") }}';
        
        console.log('Mengirim data ke keranjang:', {
            productId,
            product_size_id: sizeId,
            quantity,
            stok,
            url
        });

        // Tampilkan loading state
        const submitBtn = document.querySelector('#cartModal .btn-maroon');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menambahkan...';
        submitBtn.disabled = true;

        // Kirim request ke server
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || 'Network response was not ok');
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Response dari server:', data);
            
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            if (data.success) {
                showSuccessMessage('Produk berhasil ditambahkan ke keranjang!');
                
                // Update badge keranjang jika ada
                updateCartBadge(data.cart_count);
                
                // Tutup modal
                const cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                if (cartModal) {
                    cartModal.hide();
                }
                
            } else {
                alert(data.message || 'Gagal menambahkan ke keranjang');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            alert('Terjadi kesalahan saat menambahkan ke keranjang: ' + error.message);
        });

    } catch (error) {
        console.error('Error menambahkan ke keranjang:', error);
        alert('Terjadi kesalahan saat menambahkan ke keranjang');
    }
}

// Fungsi untuk update badge keranjang
function updateCartBadge(count) {
    // Update cart count di navbar jika ada
    const cartBadge = document.querySelector('.cart-badge, .cart-count, #cart-count');
    if (cartBadge) {
        cartBadge.textContent = count;
        cartBadge.style.display = count > 0 ? 'inline' : 'none';
    }
    
    // Update cart count di halaman home jika ada
    const cartCountElements = document.querySelectorAll('[id*="cart-count"], [class*="cart-count"]');
    cartCountElements.forEach(element => {
        element.textContent = count;
    });
    
    console.log('Cart badge updated to:', count);
}

// Fungsi untuk menampilkan pesan sukses
function showSuccessMessage(message) {
    // Buat elemen toast/alert sederhana
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <div>
                <strong class="d-block">Sukses!</strong>
                <span class="d-block">${message}</span>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove setelah 3 detik
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 3000);
}

// ========== FUNGSI UMUM DAN UTILITY ==========

// Fungsi untuk zoom gambar
function openZoomModal(imageUrl) {
    try {
        document.getElementById('zoomedImage').src = imageUrl;
        const zoomModal = new bootstrap.Modal(document.getElementById('zoomModal'));
        zoomModal.show();
    } catch (error) {
        console.error('Error zoom modal:', error);
    }
}

// Fungsi untuk menampilkan peringatan stok
function showStokWarning(stok) {
    const warningDiv = document.createElement('div');
    warningDiv.className = 'alert alert-warning alert-dismissible fade show position-fixed';
    warningDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    warningDiv.innerHTML = `
        <strong>Peringatan!</strong> Stok maksimal: ${stok} pcs
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(warningDiv);
    
    // Auto remove setelah 2 detik
    setTimeout(() => {
        if (warningDiv.parentNode) {
            warningDiv.remove();
        }
    }, 2000);
}

// ========== INISIALISASI TAB DEFAULT ==========
function initializeDefaultTab() {
    const deskripsiTab = document.getElementById('deskripsi-tab');
    const ulasanTab = document.getElementById('ulasan-tab');
    const deskripsiContent = document.getElementById('deskripsi');
    const ulasanContent = document.getElementById('ulasan');
    
    if (deskripsiTab && ulasanTab && deskripsiContent && ulasanContent) {
        // Reset semua tab dan content
        deskripsiTab.classList.remove('active');
        ulasanTab.classList.remove('active');
        deskripsiContent.classList.remove('show', 'active');
        ulasanContent.classList.remove('show', 'active');
        
        // Set deskripsi sebagai default active
        deskripsiTab.classList.add('active');
        deskripsiContent.classList.add('show', 'active');
        
        console.log('Default tab initialized: Deskripsi');
    }
}

// Setup event listeners ketika DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log('Product detail page loaded');
    
    // Inisialisasi tab default
    initializeDefaultTab();
    
    // Setup events untuk modal beli quantity
    document.addEventListener('click', function(e) {
        if (e.target.closest('#modalPlus')) {
            const qtyInput = document.getElementById('modalQty');
            const max = parseInt(qtyInput.max) || 999;
            let value = parseInt(qtyInput.value) || 1;
            if (value < max) {
                value++;
                qtyInput.value = value;
                updateBeliModalTotalHarga();
            } else {
                // Tampilkan pesan stok habis
                const stokText = document.getElementById('modalStokInfo').textContent;
                const stok = parseInt(stokText.replace(/[^\d]/g, '')) || 0;
                showStokWarning(stok);
            }
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('#modalMinus')) {
            const qtyInput = document.getElementById('modalQty');
            let value = parseInt(qtyInput.value) || 1;
            if (value > 1) {
                value--;
                qtyInput.value = value;
                updateBeliModalTotalHarga();
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.id === 'modalQty') {
            const max = parseInt(e.target.max) || 999;
            let value = parseInt(e.target.value) || 1;
            
            if (value < 1) value = 1;
            if (value > max) {
                value = max;
                showStokWarning(max);
            }
            
            e.target.value = value;
            updateBeliModalTotalHarga();
        }
    });

    // Setup events untuk modal keranjang quantity
    document.addEventListener('click', function(e) {
        if (e.target.closest('#cartModalPlus')) {
            const qtyInput = document.getElementById('cartModalQty');
            const max = parseInt(qtyInput.max) || 999;
            let value = parseInt(qtyInput.value) || 1;
            if (value < max) {
                value++;
                qtyInput.value = value;
                updateCartModalTotalHarga();
            } else {
                // Tampilkan pesan stok habis
                const stokText = document.getElementById('cartModalStokInfo').textContent;
                const stok = parseInt(stokText.replace(/[^\d]/g, '')) || 0;
                showStokWarning(stok);
            }
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('#cartModalMinus')) {
            const qtyInput = document.getElementById('cartModalQty');
            let value = parseInt(qtyInput.value) || 1;
            if (value > 1) {
                value--;
                qtyInput.value = value;
                updateCartModalTotalHarga();
            }
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.id === 'cartModalQty') {
            const max = parseInt(e.target.max) || 999;
            let value = parseInt(e.target.value) || 1;
            
            if (value < 1) value = 1;
            if (value > max) {
                value = max;
                showStokWarning(max);
            }
            
            e.target.value = value;
            updateCartModalTotalHarga();
        }
    });

    // Event untuk carousel thumbnail click
    document.addEventListener('click', function(e) {
        if (e.target.closest('.thumbnail-item')) {
            const thumbnailItems = document.querySelectorAll('.thumbnail-item');
            thumbnailItems.forEach(item => item.classList.remove('active-thumbnail'));
            e.target.closest('.thumbnail-item').classList.add('active-thumbnail');
        }
    });

    // Thumbnail click handler untuk product gallery
    const thumbnails = document.querySelectorAll('.thumbnail');
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Carousel slide event untuk update thumbnail
    const productCarousel = document.getElementById('productCarousel');
    if (productCarousel) {
        productCarousel.addEventListener('slid.bs.carousel', function (event) {
            const activeIndex = event.to;
            const thumbnails = document.querySelectorAll('.thumbnail');
            thumbnails.forEach((thumb, index) => {
                if (index === activeIndex) {
                    thumb.classList.add('active');
                } else {
                    thumb.classList.remove('active');
                }
            });
        });
    }

    // Inisialisasi carousel
    initializeCarousels();
});

// Fungsi untuk inisialisasi carousel
function initializeCarousels() {
    // Inisialisasi carousel modal beli
    const modalCarousel = document.getElementById('modalCarousel');
    if (modalCarousel) {
        new bootstrap.Carousel(modalCarousel, {
            interval: false,
            wrap: false
        });
    }

    // Inisialisasi carousel modal keranjang
    const cartModalCarousel = document.getElementById('cartModalCarousel');
    if (cartModalCarousel) {
        new bootstrap.Carousel(cartModalCarousel, {
            interval: false,
            wrap: false
        });
    }
}
</script>
@endsection