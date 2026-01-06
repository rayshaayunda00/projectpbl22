@extends('layouts.app')

@section('title', 'Produk - Poppy Suhaimi Craft')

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

    /* Global Styles */
    .products-page {
        background: #ffffff;
        min-height: 100vh;
    }

    .page-header {
        padding: 25px 0 20px;
        margin-bottom: 30px;
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border);
    }

    .page-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 8px;
        font-size: 2rem;
    }

    .page-subtitle {
        color: var(--gray-medium);
        font-size: 1rem;
    }

    /* Breadcrumb Styles */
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

    /* Filter Section Minimalis */
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid var(--border);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 15px;
        align-items: end;
    }

    .filter-inputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 12px;
    }

    .form-control, .form-select {
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.9rem;
        background: white;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--maroon);
        box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.08);
        outline: none;
    }

    /* Product Card Minimalis */
    .product-card {
        border: none;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(139, 0, 0, 0.15);
    }

    /* Image Container yang Fleksibel dengan Foto */
    .image-container {
        position: relative;
        width: 100%;
        overflow: hidden;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 200px;
        max-height: 250px;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
        padding: 10px;
    }

    .product-card:hover .product-image {
        transform: scale(1.03);
    }

    .card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .product-category {
        font-size: 0.7rem;
        color: var(--maroon);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(139, 0, 0, 0.08);
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
    }

    .product-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gray-dark);
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.6em;
        margin: 0;
    }

    .product-price {
        color: var(--maroon);
        font-weight: 800;
        font-size: 1.1rem;
        margin: 0;
    }

    .product-stock {
        font-size: 0.75rem;
        color: var(--gray-medium);
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 0;
    }

    .product-stock i {
        font-size: 0.7rem;
    }

    /* Tombol yang Lebih Rapi dan Minimalis */
    .btn-group {
        margin-top: 12px;
        display: flex;
        gap: 8px;
    }

    .btn-buy {
        flex: 1;
        background: var(--maroon);
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-height: 36px;
    }

    .btn-buy:hover {
        background: var(--maroon-dark);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.3);
    }

    .btn-cart {
        flex: 1;
        background: transparent;
        color: var(--maroon);
        border: 1px solid var(--maroon);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-height: 36px;
    }

    .btn-cart:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.2);
    }

    .btn-icon {
        font-size: 0.7rem;
        opacity: 0.9;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--gray-medium);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state h4 {
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--gray-dark);
        font-size: 1.2rem;
    }

    /* Pagination Minimalis */
    .pagination .page-link {
        border: 1.5px solid var(--border);
        color: var(--maroon);
        padding: 8px 14px;
        margin: 0 2px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background: rgba(139, 0, 0, 0.05);
        border-color: var(--maroon);
    }

    .pagination .page-item.active .page-link {
        background: var(--maroon);
        border-color: var(--maroon);
        color: white;
    }

    /* Results Info Minimalis */
    .results-info {
        background: rgba(139, 0, 0, 0.03);
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-left: 3px solid var(--maroon);
    }

    .results-info p {
        margin: 0;
        color: var(--maroon-dark);
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* ========== STYLING MODAL BELI ========== */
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
    .thumbnail-container {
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

    /* Custom close button untuk modal zoom */
    .btn-close-custom {
        background: none;
        border: none;
        color: white;
        font-size: 2.5rem;
        font-weight: 300;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin: 20px;
        opacity: 0.8;
    }

    .btn-close-custom:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    .close-icon {
        line-height: 1;
    }

    /* Modal zoom styling */
    #zoomModal .modal-content {
        background: transparent;
        border: none;
    }

    .image-container {
        max-width: 90vw;
        max-height: 90vh;
    }

    .zoomed-image {
        max-width: 100%;
        max-height: 90vh;
        object-fit: contain;
        border-radius: 8px;
        cursor: grab;
    }

    .zoomed-image:active {
        cursor: grabbing;
    }

    /* Animation untuk product cards */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-card {
        animation: fadeInUp 0.5s ease forwards;
    }

    /* Stagger animation */
    .product-card:nth-child(1) { animation-delay: 0.1s; }
    .product-card:nth-child(2) { animation-delay: 0.15s; }
    .product-card:nth-child(3) { animation-delay: 0.2s; }
    .product-card:nth-child(4) { animation-delay: 0.25s; }
    .product-card:nth-child(5) { animation-delay: 0.3s; }
    .product-card:nth-child(6) { animation-delay: 0.35s; }

    /* Auto-submit styling */
    .auto-submit {
        cursor: pointer;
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
        
        .page-title {
            font-size: 1.4rem !important;
            line-height: 1.2;
            margin-bottom: 5px;
        }
        
        .page-subtitle {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        /* ========== BREADCRUMB MOBILE - TETAP DI KIRI ========== */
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
            padding: 0 4px !important;
            font-size: 0.6rem !important;
        }
        
        /* ========== FILTER SECTION MOBILE - FORM PANJANG ========== */
        .filter-section {
            padding: 12px !important;
            margin: 0 10px 20px !important;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }
        
        .filter-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
        
        .filter-inputs {
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 100%;
        }
        
        .form-control, .form-select {
            padding: 8px 12px !important;
            font-size: 0.8rem !important;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.1);
            height: 38px;
            width: 100% !important;
            margin: 0 !important;
        }
        
        .btn-maroon {
            padding: 8px 16px !important;
            font-size: 0.8rem !important;
            border-radius: 8px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100% !important;
            margin-top: 0 !important;
        }
        
        /* ========== RESULTS INFO MOBILE ========== */
        .results-info {
            padding: 8px 12px !important;
            margin: 0 10px 15px !important;
            border-radius: 8px;
            border-left-width: 2px;
        }
        
        .results-info p {
            font-size: 0.75rem !important;
            line-height: 1.3;
        }
        
        /* ========== PRODUCT CARD MOBILE ========== */
        /* Grid mobile: 2 kolom */
        .row-cols-md-3 {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin: 0 8px !important;
        }
        
        .col {
            padding: 4px !important;
        }
        
        .product-card {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 0;
            height: auto;
            min-height: 240px;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.12);
        }
        
        .image-container {
            min-height: 120px !important;
            max-height: 140px !important;
            border-bottom: 1px solid rgba(0,0,0,0.03);
            padding: 5px;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
            max-width: 100%;
            max-height: 100%;
        }
        
        .card-body {
            padding: 8px !important;
            gap: 4px;
        }
        
        .product-category {
            font-size: 0.5rem !important;
            padding: 2px 4px;
            border-radius: 4px;
            margin-bottom: 2px;
        }
        
        .product-title {
            font-size: 0.65rem !important;
            line-height: 1.2;
            min-height: 1.8em;
            margin: 0;
        }
        
        .product-price {
            font-size: 0.7rem !important;
            margin: 2px 0;
        }
        
        .product-stock {
            font-size: 0.55rem !important;
            gap: 2px;
        }
        
        .product-stock i {
            font-size: 0.5rem;
        }
        
        .btn-group {
            margin-top: 6px;
            flex-direction: column;
            gap: 4px;
        }
        
        .btn-buy, .btn-cart {
            padding: 5px 8px !important;
            font-size: 0.6rem !important;
            min-height: 26px;
            border-radius: 6px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
        }
        
        .btn-icon {
            font-size: 0.55rem;
        }
        
        /* ========== PAGINATION MOBILE ========== */
        .pagination {
            margin: 20px 10px !important;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .page-link {
            padding: 6px 10px !important;
            font-size: 0.7rem !important;
            margin: 2px;
            border-radius: 6px;
            min-width: 32px;
            text-align: center;
        }
        
        /* ========== EMPTY STATE MOBILE ========== */
        .empty-state {
            padding: 30px 15px !important;
            margin: 20px 10px;
        }
        
        .empty-state i {
            font-size: 2rem !important;
            margin-bottom: 8px;
        }
        
        .empty-state h4 {
            font-size: 0.9rem !important;
            margin-bottom: 5px;
        }
        
        .empty-state p {
            font-size: 0.75rem !important;
            line-height: 1.3;
        }
        
        /* ========== MODAL BELI & KERANJANG MOBILE ========== */
        /* Modal dialog mobile */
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
            height: 180px !important;
            min-height: 180px !important;
            max-height: 180px !important;
        }
        
        /* Info produk mobile */
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            height: calc(100% - 180px) !important;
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
        #beliModal .thumbnail-container,
        #cartModal .thumbnail-container {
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
            background: rgba(0, 0, 0, 0.9) !important;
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
            font-size: 1.8rem !important;
            width: 40px !important;
            height: 40px !important;
            margin: 0 !important;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* ========== NOTIFIKASI MOBILE ========== */
        .alert {
            font-size: 0.75rem !important;
            padding: 8px 12px !important;
            margin-bottom: 10px !important;
            border-radius: 6px !important;
            line-height: 1.3;
            border-width: 1px !important;
            margin: 0 10px 10px !important;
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
        
        /* ========== BREADCRUMB MOBILE KECIL - TETAP DI KIRI ========== */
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
        
        /* ========== PRODUCT CARD MOBILE KECIL ========== */
        .row-cols-md-3 {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 6px !important;
            margin: 0 6px !important;
        }
        
        .product-card {
            min-height: 220px;
        }
        
        .image-container {
            min-height: 110px !important;
            max-height: 130px !important;
        }
        
        .card-body {
            padding: 6px !important;
        }
        
        .product-title {
            font-size: 0.6rem !important;
        }
        
        .product-price {
            font-size: 0.65rem !important;
        }
        
        .btn-buy, .btn-cart {
            padding: 4px 6px !important;
            font-size: 0.55rem !important;
            min-height: 24px;
        }
        
        /* ========== FILTER MOBILE KECIL - FORM PANJANG ========== */
        .filter-section {
            margin: 0 8px 15px !important;
            padding: 10px !important;
        }
        
        .form-control, .form-select {
            padding: 7px 10px !important;
            height: 36px;
            width: 100% !important;
        }
        
        .btn-maroon {
            padding: 7px 14px !important;
            font-size: 0.75rem !important;
            height: 36px;
            width: 100% !important;
        }
        
        /* ========== PAGE HEADER MOBILE KECIL ========== */
        .page-title {
            font-size: 1.2rem !important;
        }
        
        .page-subtitle {
            font-size: 0.75rem !important;
        }
        
        /* ========== MODAL MOBILE KECIL ========== */
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 160px !important;
            min-height: 160px !important;
            max-height: 160px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            height: calc(100% - 160px) !important;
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
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL - TETAP DI KIRI ========== */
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
        
        /* ========== PRODUCT CARD MOBILE EKSTRA KECIL ========== */
        .row-cols-md-3 {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 4px !important;
            margin: 0 4px !important;
        }
        
        .product-card {
            min-height: 200px;
            border-radius: 8px;
        }
        
        .image-container {
            min-height: 100px !important;
            max-height: 120px !important;
        }
        
        .product-title {
            font-size: 0.55rem !important;
        }
        
        .product-price {
            font-size: 0.6rem !important;
        }
        
        .btn-buy, .btn-cart {
            padding: 3px 5px !important;
            font-size: 0.5rem !important;
            min-height: 22px;
        }
        
        /* ========== FILTER MOBILE EKSTRA KECIL - FORM PANJANG ========== */
        .filter-section {
            margin: 0 6px 12px !important;
            padding: 8px !important;
        }
        
        .form-control, .form-select {
            padding: 6px 8px !important;
            height: 34px;
            width: 100% !important;
        }
        
        .btn-maroon {
            padding: 6px 12px !important;
            font-size: 0.7rem !important;
            height: 34px;
            width: 100% !important;
        }
        
        /* ========== PAGE HEADER MOBILE EKSTRA KECIL ========== */
        .page-title {
            font-size: 1.1rem !important;
        }
        
        /* ========== PAGINATION MOBILE EKSTRA KECIL ========== */
        .page-link {
            padding: 5px 8px !important;
            font-size: 0.65rem !important;
            min-width: 28px;
        }
        
        /* ========== MODAL MOBILE EKSTRA KECIL ========== */
        #beliModal .modal-dialog,
        #cartModal .modal-dialog {
            margin: 3px !important;
            max-width: calc(100% - 6px) !important;
        }
        
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 150px !important;
            min-height: 150px !important;
            max-height: 150px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            padding: 8px !important;
            height: calc(100% - 150px) !important;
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
    }
</style>
@endsection

@section('content')
<div class="products-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <!-- Breadcrumb di kiri atas - Updated position and spacing -->
            <div class="breadcrumb-section">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active">Produk</li>
                    </ol>
                </nav>
            </div>
            
            <div class="text-center">
                <h1 class="page-title">📦 Semua Produk</h1>
                <p class="page-subtitle">Koleksi handmade premium dari Poppy Suhaimi Craft</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Results Info -->
        @if(request()->has('search') || request()->has('kategori') || request()->has('sort'))
        <div class="results-info">
            <p>
                <i class="fas fa-filter me-2"></i>
                Menampilkan 
                @if(request('search')) "<strong>{{ request('search') }}</strong>" @endif
                @if(request('kategori')) dalam <strong>{{ request('kategori') }}</strong> @endif
                @if(request('sort')) • {{ request('sort') == 'terbaru' ? 'Terbaru' : 'Terlama' }} @endif
            </p>
        </div>
        @endif

        <!-- Filter Section Minimalis -->
        <div class="filter-section">
            <form method="GET" action="{{ route('product.index') }}">
                <div class="filter-grid">
                    <div class="filter-inputs">
                        <!-- Search Input -->
                        <div>
                            <label class="form-label small fw-semibold mb-2">Cari Produk</label>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Cari produk..."
                                   value="{{ request('search') }}">
                        </div>

                        <!-- Category Select -->
                        <div>
                            <label class="form-label small fw-semibold mb-2">Kategori</label>
                            <select name="kategori" class="form-select auto-submit">
                                <option value="">Semua</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('kategori') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sort Select -->
                        <div>
                            <label class="form-label small fw-semibold mb-2">Urutkan</label>
                            <select name="sort" class="form-select auto-submit">
                                <option value="">Default</option>
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="lama" {{ request('sort') == 'lama' ? 'selected' : '' }}>Terlama</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="row">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="product-card">
                        <!-- Image Container yang Fleksibel -->
                        <div class="image-container">
                            <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none">
                                <img src="{{ $product->photos->first()
                                    ? asset('storage/' . $product->photos->first()->path_gambar)
                                    : 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft' }}"
                                    class="product-image"
                                    alt="{{ $product->nama_produk }}"
                                    loading="lazy"
                                    onerror="this.src='https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft'">
                            </a>
                        </div>

                        <div class="card-body">
                            <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none text-dark">
                                <div class="product-category">{{ $product->kategori }}</div>
                                <h5 class="product-title">{{ $product->nama_produk }}</h5>
                                <p class="product-price">Rp {{ number_format($product->minPrice(), 0, ',', '.') }}</p>
                                <div class="product-stock">
                                    <i class="fas fa-box"></i>
                                    Stok: {{ $product->stokTotal() }}
                                </div>
                            </a>

                            <div class="btn-group">
                                @auth
                                    <!-- Tombol Beli dengan modal -->
                                    <button type="button" onclick="openBeliModal({{ $product->id }})" class="btn-buy">
                                        <i class="fas fa-shopping-bag btn-icon"></i>
                                        <span>Beli</span>
                                    </button>
                                    <!-- Tombol Keranjang dengan modal -->
                                    <button type="button" onclick="openCartModal({{ $product->id }})" class="btn-cart w-100">
                                        <i class="fas fa-cart-plus btn-icon"></i>
                                        <span>Keranjang</span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn-buy">
                                        <i class="fas fa-shopping-bag btn-icon"></i>
                                        <span>Beli</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="btn-cart">
                                        <i class="fas fa-cart-plus btn-icon"></i>
                                        <span>Keranjang</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h4>Produk tidak ditemukan</h4>
                        <p class="mb-3">Coba ubah filter pencarian Anda</p>
                        <a href="{{ route('product.index') }}" class="btn-buy" style="display: inline-block; width: auto; padding: 10px 20px;">
                            Tampilkan Semua Produk
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="mt-5">
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
        @endif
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
                            <div class="thumbnail-container" id="modalThumbnailContainer">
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
                            <div class="thumbnail-container" id="cartModalThumbnailContainer">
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
                                    <!-- PERBAIKAN: Pastikan id cartModalStokInfo sudah benar -->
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

                            <!-- Tombol -->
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
                            <div class="thumbnail-container" id="cartModalThumbnailContainer">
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
@endsection

@section('scripts')
<script>
// Data produk yang sudah ada di halaman
let productsData = {!! json_encode($products->keyBy('id')) !!};

// Debug: Cek struktur data produk
console.log('Products Data:', productsData);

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
    console.log('Products Data:', productsData);
    
    try {
        // Cari produk dari data yang ada
        let product = null;
        for (let key in productsData) {
            console.log('Checking key:', key, 'value:', productsData[key]);
            if (productsData[key].id == productId) {
                product = productsData[key];
                break;
            }
        }
        
        if (!product) {
            console.error('Produk tidak ditemukan di data lokal');
            alert('Produk tidak ditemukan');
            return;
        }

        console.log('Data produk ditemukan:', product);
        populateBeliModalWithProductData(product);
        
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
    console.log('Products Data:', productsData);
    
    try {
        // Cari produk dari data yang ada
        let product = null;
        for (let key in productsData) {
            console.log('Checking key:', key, 'value:', productsData[key]);
            if (productsData[key].id == productId) {
                product = productsData[key];
                break;
            }
        }
        
        if (!product) {
            console.error('Produk tidak ditemukan di data lokal');
            alert('Produk tidak ditemukan');
            return;
        }

        console.log('Data produk ditemukan:', product);
        populateCartModalWithProductData(product);
        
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

// Setup event listeners ketika DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log('Products page loaded');
    
    // Auto submit form ketika select berubah
    const autoSubmitSelects = document.querySelectorAll('.auto-submit');
    autoSubmitSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Debounce untuk search input
    let searchTimeout;
    const searchInput = document.querySelector('input[name="search"]');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    }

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

    // Animasi untuk product cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Terapkan animasi pada semua product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(15px)';
        observer.observe(card);
    });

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