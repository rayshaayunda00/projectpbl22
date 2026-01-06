@extends('layouts.app')

@section('styles')
<style>
    :root {
        --maroon: #8B0000;
        --maroon-dark: #5a0000;
        --maroon-light: #a52a2a;
        --gold: #D4AF37;
        --gold-light: #f4e4a9;
        --cream: #FFF8F0;
        --gray-light: #f8f9fa;
        --gray-medium: #6c757d;
        --gray-dark: #343a40;
        --border: rgba(139, 0, 0, 0.08);
        --font-scale-mobile: 0.85;
    }

    /* Global Styles */
    .section-title {
        font-weight: 800;
        color: var(--maroon-dark);
        margin-bottom: 1rem;
        font-size: 2.2rem;
    }

    .section-subtitle {
        color: var(--gray-medium);
        font-size: 1.1rem;
        margin-bottom: 3rem;
    }

    /* Custom button */
    .btn-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
    }
    
    .btn-maroon:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 0, 0, 0.3);
    }
    
    .btn-outline-maroon {
        border: 2px solid var(--maroon);
        color: var(--maroon);
        background: transparent;
        padding: 10px 28px;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    
    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.2);
    }

    /* ========== HERO SECTION ========== */
    .hero {
        padding: 120px 0 100px;
        background: 
            linear-gradient(135deg, 
                rgba(212, 175, 55, 0.15) 0%, 
                rgba(139, 0, 0, 0.08) 50%,
                rgba(255, 248, 240, 0.9) 100%),
            url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path fill="rgba(139, 0, 0, 0.03)" d="M30,30 Q50,10 70,30 T90,50 T70,70 T50,90 T30,70 T10,50 T30,30 Z"/></svg>'),
            linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        background-size: cover, 120px 120px, cover;
        position: relative;
        overflow: hidden;
        text-align: center;
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .hero:before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
        top: -250px;
        right: -250px;
        z-index: 1;
    }
    
    .hero:after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(139, 0, 0, 0.06) 0%, transparent 70%);
        bottom: -200px;
        left: -200px;
        z-index: 1;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 50vh;
        width: 100%;
        padding-top: 0;
        margin-top: -5px;
    }
    
    .hero .badge {
        font-weight: 700;
        letter-spacing: 3px;
        padding: 12px 24px;
        border-radius: 30px;
        background: linear-gradient(135deg, var(--maroon-light), var(--maroon)) !important;
        color: white;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 30px;
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.25);
        text-transform: uppercase;
        text-align: center;
    }
    
    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin: 20px 0;
        line-height: 1.1;
        color: var(--maroon-dark);
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .hero h1 .poppy {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        display: inline;
    }
    
    .hero h1 .craft {
        color: var(--gray-dark);
        font-weight: 700;
        display: inline;
    }
    
    .hero p {
        font-size: 1.25rem;
        margin-bottom: 40px;
        color: var(--gray-medium);
        line-height: 1.7;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        font-weight: 400;
        text-align: center;
        width: 100%;
    }
    
    .hero-cta {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 20px;
        width: 100%;
    }

    /* Section Backgrounds */
    .section-white {
        background: linear-gradient(135deg, #ffffff 0%, var(--cream) 100%);
        position: relative;
        overflow: hidden;
    }

    .section-light {
        background: linear-gradient(135deg, var(--gray-light) 0%, #ffffff 100%);
        position: relative;
        overflow: hidden;
    }

    .section-white::before,
    .section-light::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(139, 0, 0, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    /* Pattern overlay untuk efek rajutan */
    .knit-pattern {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.1;
        background-image: 
            radial-gradient(circle at 25% 25%, var(--maroon) 1px, transparent 1px),
            radial-gradient(circle at 75% 75%, var(--maroon) 1px, transparent 1px);
        background-size: 40px 40px;
        z-index: 1;
    }
    
    /* ========== RESPONSIVE ADJUSTMENTS ========== */
    
    /* Responsive Adjustments - Desktop Only */
    @media (max-width: 992px) {
        .hero h1 {
            font-size: 3rem;
        }
        
        .hero {
            padding: 100px 0 80px;
        }
        
        .hero p {
            font-size: 1.1rem;
        }
        
        .hero-content {
            padding-top: 30px;
        }
    }
    
    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== HERO SECTION MOBILE ========== */
        .hero {
            padding: 100px 0 100px;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }
        
        .hero-content {
            min-height: 80vh;
            justify-content: center;
            align-items: center;
            padding: 0 15px;
            padding-top: 0;
        }
        
        .hero h1 {
            font-size: 2.2rem !important;
            margin: 15px 0;
            line-height: 1.2;
            text-align: center;
        }
        
        .hero p {
            font-size: 1rem !important;
            margin-bottom: 30px;
            line-height: 1.6;
            text-align: center;
        }
        
        .hero .badge {
            padding: 8px 18px;
            font-size: 0.7rem;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }
        
        .hero-cta {
            gap: 15px;
            margin-top: 25px;
            justify-content: center;
            width: 100%;
        }
        
        .hero-cta .btn {
            padding: 10px 24px;
            font-size: 0.9rem;
            border-radius: 25px;
            min-width: 160px;
        }
        
        /* ========== BEST SELLER SECTION MOBILE ========== */
        /* Hanya tampilkan versi mobile, sembunyikan desktop */
        .best-seller-desktop {
            display: none !important;
        }
        
        .best-seller-mobile {
            display: block;
        }
        
        .products-scroll-container {
            position: relative;
            margin: 0 -10px;
            padding: 0 10px;
        }
        
        .products-scroll-wrapper {
            display: flex;
            overflow-x: auto;
            gap: 8px;
            padding: 4px 0 12px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }
        
        .products-scroll-wrapper::-webkit-scrollbar {
            display: none;
        }
        
        /* ========== PERBAIKAN UTAMA: CARD PRODUK MOBILE ========== */
        .product-card-mobile {
            flex: 0 0 150px;
            scroll-snap-align: start;
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            border: none;
            width: 150px;
            position: relative;
            border: 1px solid rgba(0,0,0,0.03);
        }
        
        .product-card-mobile:active {
            transform: scale(0.98);
        }
        
        /* ========== PERBAIKAN UTAMA: CONTAINER GAMBAR ========== */
        .image-container-mobile {
            position: relative;
            width: 100%;
            overflow: hidden;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            /* PERUBAHAN: Hilangkan min-height dan max-height yang fixed */
            height: 110px; /* Gunakan height tetap, bukan min/max */
            border-bottom: 1px solid rgba(0,0,0,0.02);
            /* PERUBAHAN: Padding dihilangkan agar gambar memenuhi container */
            padding: 0;
        }
        
        /* ========== PERBAIKAN UTAMA: GAMBAR PRODUK ========== */
        .product-card-mobile .product-image {
            /* PERUBAHAN: Gunakan width dan height 100% untuk memenuhi container */
            width: 100%;
            height: 100%;
            object-fit: contain; /* Tetap maintain proporsi */
            object-position: center;
            /* PERUBAHAN: Tambahkan padding di dalam gambar jika perlu */
            padding: 8px;
            /* Pastikan gambar tidak melebihi container */
            max-width: 100%;
            max-height: 100%;
            display: block;
        }
        
        /* PERBAIKAN: Untuk gambar yang lebih tinggi dari lebar */
        .product-card-mobile .product-image.portrait {
            object-fit: cover;
            padding: 0;
        }
        
        /* PERBAIKAN: Untuk gambar yang lebih lebar dari tinggi */
        .product-card-mobile .product-image.landscape {
            object-fit: contain;
            width: 95%;
            height: 95%;
        }
        
        /* Card body */
        .product-card-mobile .card-body {
            padding: 10px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        
        .product-card-mobile .product-category {
            font-size: 0.55rem;
            padding: 2px 4px;
            border-radius: 2px;
            background: rgba(139, 0, 0, 0.04);
            margin-bottom: 1px;
            color: var(--maroon);
            font-weight: 600;
        }
        
        .product-card-mobile .product-title {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--gray-dark);
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 1.6em;
            margin: 0;
        }
        
        .product-card-mobile .product-price {
            font-size: 0.75rem;
            color: var(--maroon);
            font-weight: 700;
            margin: 2px 0;
        }
        
        .product-card-mobile .product-stock {
            font-size: 0.55rem;
            color: var(--gray-medium);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 2px;
        }
        
        .product-card-mobile .product-stock i {
            font-size: 0.5rem;
        }
        
        /* Button group */
        .product-card-mobile .btn-group {
            margin-top: 6px;
            gap: 3px;
            display: flex;
        }
        
        .product-card-mobile .btn-buy, 
        .product-card-mobile .btn-cart {
            padding: 4px 6px;
            font-size: 0.6rem;
            min-height: 24px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }
        
        .product-card-mobile .btn-buy {
            background: var(--maroon);
            color: white;
            border: none;
            flex: 1.5;
        }
        
        .product-card-mobile .btn-cart {
            background: white;
            color: var(--maroon);
            border: 1px solid var(--maroon);
            flex: 1;
        }
        
        /* HAPUS badge best seller dari card */
        .best-seller-card-badge,
        .best-seller-card-badge-mobile {
            display: none !important;
        }
        
        /* Scroll indicator */
        .scroll-indicator {
            text-align: center;
            margin-top: 6px;
            color: var(--gray-medium);
            font-size: 0.6rem;
            font-weight: 500;
            padding: 3px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            opacity: 0.7;
        }
        
        .scroll-indicator::before {
            content: "←";
        }
        
        .scroll-indicator::after {
            content: "→";
        }
        
        /* ========== WHY CHOOSE US SECTION ========== */
        /* Feature Cards */
        .hover-card {
            padding: 12px !important;
            border-radius: 10px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .icon-wrapper {
            height: 40px !important;
            margin-bottom: 0.6rem !important;
        }
        
        .knit-icon, .quality-icon, .design-icon {
            font-size: 1.6rem !important;
        }
        
        .hover-card h5 {
            font-size: 0.85rem !important;
            margin-bottom: 0.4rem !important;
            font-weight: 600;
        }
        
        .hover-card p {
            font-size: 0.7rem !important;
            line-height: 1.3;
            margin-bottom: 0 !important;
            color: var(--gray-medium);
        }
        
        /* ========== CUSTOM ORDER SECTION ========== */
        .custom-order-section {
            padding: 50px 0 !important;
        }
        
        .custom-order-buttons {
            flex-direction: column !important;
            align-items: center !important;
            gap: 8px !important;
            margin-top: 15px !important;
        }
        
        .custom-order-buttons .btn {
            width: 180px !important;
            padding: 8px 14px !important;
            font-size: 0.8rem !important;
            border-radius: 8px;
            min-height: 38px;
        }
        
        /* ========== NOTIFIKASI ========== */
        .alert {
            font-size: 0.75rem;
            padding: 8px 12px;
            margin-bottom: 10px;
            border-radius: 6px;
            line-height: 1.3;
            border-width: 1px;
        }
        
        .alert-dismissible {
            padding-right: 30px;
        }
        
        .alert-dismissible .btn-close {
            padding: 6px;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
        }
        
        .alert-success {
            background-color: rgba(25, 135, 84, 0.08);
            border-color: rgba(25, 135, 84, 0.15);
            color: #198754;
        }
        
        .alert-warning {
            background-color: rgba(255, 193, 7, 0.08);
            border-color: rgba(255, 193, 7, 0.15);
            color: #d39e00;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.08);
            border-color: rgba(220, 53, 69, 0.15);
            color: #c82333;
        }
        
        .alert-info {
            background-color: rgba(13, 110, 253, 0.08);
            border-color: rgba(13, 110, 253, 0.15);
            color: #0c63e4;
        }
        
        /* ========== SECTION LAINNYA ========== */
        /* Section headers */
        .section-title {
            font-size: 1.5rem !important;
            margin-bottom: 0.7rem !important;
        }
        
        .section-subtitle {
            font-size: 0.85rem !important;
            margin-bottom: 1.5rem !important;
            line-height: 1.4;
        }
        
        /* Badge */
        .badge {
            padding: 5px 10px !important;
            font-size: 0.65rem !important;
        }
        
        .best-seller-badge {
            padding: 5px 12px !important;
            font-size: 0.6rem !important;
            margin-bottom: 8px !important;
        }
        
        /* Empty state */
        .empty-state {
            padding: 25px 12px !important;
        }
        
        .empty-state i {
            font-size: 2rem !important;
            margin-bottom: 8px !important;
            opacity: 0.5;
        }
        
        .empty-state h4 {
            font-size: 0.9rem !important;
            margin-bottom: 4px !important;
            color: var(--gray-dark);
        }
        
        .empty-state p {
            font-size: 0.75rem !important;
            line-height: 1.3;
            color: var(--gray-medium);
        }
        
        /* View all button */
        .view-all-btn {
            padding: 6px 14px !important;
            font-size: 0.75rem !important;
            border-radius: 6px;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-decoration: none;
            min-height: 32px;
        }
        
        /* Section padding */
        .best-seller-section {
            padding: 35px 0 !important;
        }
        
        .section-light {
            padding: 35px 0 !important;
        }
        
        .section-header {
            margin-bottom: 20px !important;
        }
    }
    
    /* Mobile sangat kecil */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        /* ========== HERO SECTION MOBILE KECIL ========== */
        .hero {
            min-height: 95vh;
            padding: 80px 0 80px;
        }
        
        .hero-content {
            min-height: 70vh;
            padding: 0 12px;
        }
        
        .hero h1 {
            font-size: 1.8rem !important;
            margin: 12px 0;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 0.9rem !important;
            line-height: 1.5;
            margin-bottom: 25px;
        }
        
        .hero .badge {
            padding: 6px 14px;
            font-size: 0.65rem;
            margin-bottom: 15px;
        }
        
        .hero-cta .btn {
            padding: 8px 20px;
            font-size: 0.8rem;
            min-width: 140px;
        }
        
        /* ========== PERBAIKAN: CARD PRODUK MOBILE KECIL ========== */
        .product-card-mobile {
            flex: 0 0 140px;
            width: 140px;
        }
        
        /* PERBAIKAN: Container gambar untuk mobile kecil */
        .image-container-mobile {
            height: 100px; /* Height lebih kecil untuk mobile kecil */
        }
        
        .product-card-mobile .card-body {
            padding: 8px;
        }
        
        .product-card-mobile .product-title {
            font-size: 0.65rem;
        }
        
        .product-card-mobile .product-price {
            font-size: 0.7rem;
        }
        
        .product-card-mobile .btn-buy, 
        .product-card-mobile .btn-cart {
            padding: 3px 5px;
            font-size: 0.55rem;
            min-height: 22px;
        }
        
        /* Feature Cards */
        .hover-card {
            padding: 10px !important;
            border-radius: 8px;
        }
        
        .icon-wrapper {
            height: 35px !important;
        }
        
        .knit-icon, .quality-icon, .design-icon {
            font-size: 1.4rem !important;
        }
        
        .hover-card h5 {
            font-size: 0.8rem !important;
        }
        
        .hover-card p {
            font-size: 0.65rem !important;
        }
        
        /* Custom order buttons */
        .custom-order-buttons .btn {
            width: 160px !important;
            padding: 7px 12px !important;
            font-size: 0.75rem !important;
            min-height: 36px;
        }
        
        /* Notifikasi */
        .alert {
            font-size: 0.7rem;
            padding: 6px 10px;
            margin-bottom: 8px;
            border-radius: 5px;
        }
        
        .alert-dismissible .btn-close {
            padding: 5px;
            font-size: 0.65rem;
            width: 16px;
            height: 16px;
        }
        
        /* Scroll indicator */
        .scroll-indicator {
            font-size: 0.55rem;
        }
    }
    
    /* Mobile ekstra kecil */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== HERO SECTION MOBILE EKSTRA KECIL ========== */
        .hero {
            min-height: 100vh;
            padding: 70px 0 70px;
        }
        
        .hero h1 {
            font-size: 1.6rem !important;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        .hero-cta {
            gap: 8px;
        }
        
        .hero-cta .btn {
            padding: 7px 16px;
            font-size: 0.75rem;
            width: 140px;
        }
        
        /* ========== PERBAIKAN: CARD PRODUK EKSTRA KECIL ========== */
        .product-card-mobile {
            flex: 0 0 130px;
            width: 130px;
        }
        
        /* PERBAIKAN: Container gambar untuk mobile ekstra kecil */
        .image-container-mobile {
            height: 90px; /* Height lebih kecil lagi */
        }
        
        .product-card-mobile .card-body {
            padding: 7px;
        }
        
        .product-card-mobile .product-title {
            font-size: 0.6rem;
        }
        
        .product-card-mobile .product-price {
            font-size: 0.65rem;
        }
        
        .product-card-mobile .btn-buy, 
        .product-card-mobile .btn-cart {
            padding: 2px 4px;
            font-size: 0.5rem;
            min-height: 20px;
        }
        
        /* Custom order buttons */
        .custom-order-buttons .btn {
            width: 150px !important;
            padding: 6px 10px !important;
            font-size: 0.7rem !important;
        }
        
        /* Notifikasi */
        .alert {
            font-size: 0.65rem;
            padding: 5px 8px;
            margin-bottom: 6px;
        }
        
        .scroll-indicator {
            font-size: 0.5rem;
        }
    }

    /* ========== STYLING KHUSUS UNTUK BEST SELLER SECTION ========== */
    
    .best-seller-section {
        background: linear-gradient(135deg, #ffffff 0%, var(--cream) 100%);
        padding: 60px 0;
        position: relative;
        overflow: hidden;
    }

    .best-seller-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(139, 0, 0, 0.05) 0%, transparent 50%);
        pointer-events: none;
    }

    .section-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }

    .best-seller-badge {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 15px;
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.25);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Desktop Layout - Grid - SEMBUNYIKAN DI MOBILE */
    .best-seller-desktop {
        display: block;
    }

    @media (max-width: 768px) {
        .best-seller-desktop {
            display: none !important;
        }
        
        .best-seller-mobile {
            display: block;
        }
    }

    /* Desktop Product Card */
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
        width: 100%;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(139, 0, 0, 0.15);
    }

    /* Image Container Desktop */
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

    /* Best Seller Badge untuk Card Desktop */
    .best-seller-card-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        z-index: 2;
        box-shadow: 0 3px 8px rgba(139, 0, 0, 0.3);
    }

    /* Tombol Desktop */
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

    .product-card-mobile {
        animation: fadeInUp 0.5s ease forwards;
    }

    /* Stagger animation */
    .product-card:nth-child(1) { animation-delay: 0.1s; }
    .product-card:nth-child(2) { animation-delay: 0.15s; }
    .product-card:nth-child(3) { animation-delay: 0.2s; }
    .product-card:nth-child(4) { animation-delay: 0.25s; }

    /* View All Button */
    .view-all-btn {
        background: transparent;
        color: var(--maroon);
        border: 1.5px solid var(--maroon);
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .view-all-btn:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.2);
    }

    /* Feature Cards Styling */
    .hover-card {
        transition: all 0.4s ease;
        background: white;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(139, 0, 0, 0.12);
    }

    /* Ikon styling */
    .icon-wrapper {
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }

    .knit-icon, .quality-icon, .design-icon {
        font-size: 3.5rem;
        filter: grayscale(0.3);
        transition: all 0.4s ease;
    }

    .hover-card:hover .knit-icon,
    .hover-card:hover .quality-icon,
    .hover-card:hover .design-icon {
        filter: grayscale(0);
        transform: scale(1.1) rotate(5deg);
    }

    /* Badge styling */
    .badge.bg-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark)) !important;
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.25);
    }

    /* Custom Order Section */
    .custom-order-section {
        background: linear-gradient(135deg, var(--gray-light) 0%, #ffffff 100%);
        position: relative;
        overflow: hidden;
        padding: 80px 0;
    }

    .custom-order-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 90% 80%, rgba(139, 0, 0, 0.05) 0%, transparent 50%);
        pointer-events: none;
    }

    .custom-order-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .custom-order-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .custom-order-buttons .btn {
        padding: 14px 32px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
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

    /* ========== NOTIFIKASI RESPONSIVE ========== */
    .alert {
        font-size: 0.85rem;
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 8px;
    }
    
    .alert-success {
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid rgba(25, 135, 84, 0.2);
        color: #198754;
    }
    
    .alert-warning {
        background-color: rgba(255, 193, 7, 0.1);
        border: 1px solid rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }
    
    .alert-danger {
        background-color: rgba(220, 53, 69, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #dc3545;
    }
    
    .alert-info {
        background-color: rgba(13, 110, 253, 0.1);
        border: 1px solid rgba(13, 110, 253, 0.2);
        color: #0d6efd;
    }
    
    /* ========== MODAL RESPONSIVE ========== */
    /* Modal beli dan keranjang */
    @media (max-width: 768px) {
        #beliModal .modal-dialog,
        #cartModal .modal-dialog {
            margin: 5px !important;
            max-width: calc(100% - 10px) !important;
            max-height: 90vh !important;
        }
        
        #beliModal .modal-content,
        #cartModal .modal-content {
            border-radius: 12px !important;
            height: auto !important;
            max-height: 90vh !important;
            font-size: 0.85rem !important;
        }
        
        /* Single column layout */
        #beliModal .row,
        #cartModal .row {
            flex-direction: column !important;
            margin: 0 !important;
        }
        
        #beliModal .col-md-6,
        #cartModal .col-md-6 {
            width: 100% !important;
            padding: 0 !important;
        }
        
        /* Gambar produk */
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 160px !important;
            min-height: 160px !important;
        }
        
        /* Info produk */
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            padding: 12px !important;
            height: auto !important;
            overflow-y: visible !important;
        }
        
        /* Modal Header */
        #beliModal .modal-header,
        #cartModal .modal-header {
            padding: 10px 12px !important;
        }
        
        #beliModal .modal-title,
        #cartModal .modal-title {
            font-size: 0.85rem !important;
        }
        
        .btn-close {
            width: 20px !important;
            height: 20px !important;
            font-size: 0.8rem !important;
        }
        
        /* Konten info produk */
        #beliModal h6,
        #cartModal h6 {
            font-size: 0.65rem !important;
            margin-bottom: 2px !important;
        }
        
        #beliModal h5,
        #cartModal h5 {
            font-size: 0.8rem !important;
            margin-bottom: 5px !important;
            font-weight: 600 !important;
            line-height: 1.2;
        }
        
        /* Harga */
        #beliModal h3,
        #cartModal h3 {
            font-size: 0.9rem !important;
            margin-bottom: 3px !important;
        }
        
        /* Label form */
        #beliModal .form-label,
        #cartModal .form-label {
            font-size: 0.7rem !important;
            margin-bottom: 4px !important;
            font-weight: 500 !important;
        }
        
        /* Ukuran options */
        #beliModal .size-option,
        #cartModal .size-option {
            min-width: 40px !important;
            padding: 4px 6px !important;
            font-size: 0.65rem !important;
            border-radius: 6px !important;
            margin: 1px !important;
            border-width: 1px !important;
        }
        
        .size-badge {
            font-size: 0.45rem !important;
            padding: 1px 3px !important;
            top: -4px !important;
            right: -4px !important;
        }
        
        /* Quantity controls */
        #beliModal .quantity-btn,
        #cartModal .quantity-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 0.7rem !important;
        }
        
        #beliModal .quantity-input,
        #cartModal .quantity-input {
            width: 35px !important;
            height: 26px !important;
            font-size: 0.75rem !important;
            padding: 0 !important;
        }
        
        /* Stok info */
        #beliModal .modalStokInfo,
        #cartModal .modalStokInfo {
            font-size: 0.65rem !important;
        }
        
        /* Total harga */
        #beliModal .bg-maroon-light,
        #cartModal .bg-maroon-light {
            padding: 6px 8px !important;
            margin: 8px 0 !important;
            border-radius: 6px !important;
        }
        
        #beliModal .h5,
        #cartModal .h5 {
            font-size: 0.85rem !important;
        }
        
        /* Tombol beli/keranjang */
        #beliModal .btn-lg,
        #cartModal .btn-lg {
            padding: 7px 10px !important;
            font-size: 0.75rem !important;
            border-radius: 8px !important;
            margin-top: 5px !important;
        }
        
        /* Thumbnail hidden */
        #beliModal .thumbnail-container,
        #cartModal .thumbnail-container {
            display: none !important;
        }
        
        /* Carousel controls */
        #beliModal .carousel-control-custom,
        #cartModal .carousel-control-custom {
            width: 26px !important;
            height: 26px !important;
        }
        
        #beliModal .carousel-control-prev-icon,
        #beliModal .carousel-control-next-icon,
        #cartModal .carousel-control-prev-icon,
        #cartModal .carousel-control-next-icon {
            width: 0.9rem !important;
            height: 0.9rem !important;
        }
        
        /* Panduan ukuran button */
        #beliModal .btn-outline-maroon.btn-sm,
        #cartModal .btn-outline-maroon.btn-sm {
            padding: 3px 6px !important;
            font-size: 0.65rem !important;
            border-radius: 5px !important;
        }
        
        /* Margin compact */
        .mb-3 { margin-bottom: 0.4rem !important; }
        .mb-4 { margin-bottom: 0.6rem !important; }
        .mb-2 { margin-bottom: 0.2rem !important; }
        .mb-1 { margin-bottom: 0.1rem !important; }
        
        /* Padding compact */
        .p-4 { padding: 12px !important; }
        .p-3 { padding: 6px !important; }
        .mx-3 { margin-left: 0.4rem !important; margin-right: 0.4rem !important; }
        .ms-3 { margin-left: 0.4rem !important; }
        
        /* Gap compact */
        .gap-2 { gap: 3px !important; }
        
        /* Flex wrap untuk ukuran options */
        #beliModal .d-flex.flex-wrap,
        #cartModal .d-flex.flex-wrap {
            gap: 3px !important;
        }
    }
    
    @media (max-width: 576px) {
        /* Ukuran lebih kecil */
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 150px !important;
            min-height: 150px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            padding: 10px !important;
        }
        
        #beliModal .modal-header,
        #cartModal .modal-header {
            padding: 8px 10px !important;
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
        }
        
        .carousel-control-custom {
            width: 24px !important;
            height: 24px !important;
        }
        
        /* Label form */
        #beliModal .form-label,
        #cartModal .form-label {
            font-size: 0.65rem !important;
        }
    }
    
    @media (max-width: 400px) {
        /* Ukuran ekstra kecil */
        #beliModal .modal-dialog,
        #cartModal .modal-dialog {
            margin: 3px !important;
            max-width: calc(100% - 6px) !important;
        }
        
        #beliModal .col-md-6:first-child,
        #cartModal .col-md-6:first-child {
            height: 140px !important;
            min-height: 140px !important;
        }
        
        #beliModal .col-md-6:last-child,
        #cartModal .col-md-6:last-child {
            padding: 8px !important;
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
        }
        
        #beliModal .modal-title,
        #cartModal .modal-title {
            font-size: 0.75rem !important;
        }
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
        background-color: rgba(128, 0, 0, 0.1);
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

    /* Responsive Design untuk Modal Panduan dan Zoom */
    @media (max-width: 768px) {
        #panduanModal .modal-dialog {
            margin: 10px;
        }
        
        #zoomModal .btn-close-custom {
            font-size: 2rem;
            width: 40px;
            height: 40px;
            margin: 15px;
        }
    }

    @media (max-width: 576px) {
        #panduanModal .modal-dialog {
            margin: 5px;
        }
        
        #zoomModal .btn-close-custom {
            font-size: 1.8rem;
            width: 35px;
            height: 35px;
            margin: 10px;
        }
    }

    /* ========== DESKTOP STYLES ========== */
    @media (min-width: 769px) {
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 0 100px;
        }
        
        .hero p {
            font-size: 1.25rem;
        }
        
        .section-title {
            font-size: 2.2rem !important;
        }
        
        .section-subtitle {
            font-size: 1.1rem !important;
        }
        
        .hero .badge {
            font-size: 0.85rem;
            padding: 12px 24px;
        }
        
        .hero-cta .btn {
            font-size: 1rem;
            padding: 12px 30px;
        }
        
        .product-card .product-title {
            font-size: 0.95rem;
        }
        
        .product-card .product-price {
            font-size: 1.1rem;
        }
        
        .hover-card h5 {
            font-size: 1.25rem !important;
        }
        
        .hover-card p {
            font-size: 1rem !important;
        }
        
        .best-seller-desktop {
            display: block !important;
        }
        
        .best-seller-mobile {
            display: none !important;
        }
        
        /* Notifikasi desktop */
        .alert {
            font-size: 0.85rem;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        
        .alert-dismissible .btn-close {
            padding: 8px;
            font-size: 0.8rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section dengan Background Rajutan -->
<section class="hero">
    <div class="knit-pattern"></div>
    <div class="container">
        <div class="hero-content">
            <span class="badge">HANDMADE PREMIUM</span>
            <h1>
                <span class="poppy">Poppy Suhaimi</span> 
                <span class="craft">Craft</span>
            </h1>
            <p>
                Karya rajut handmade lokal yang memadukan keindahan tradisi dengan elegannya tren masa kini. 
                Setiap helai benang dianyam dengan penuh cinta oleh pengrajin UMKM untuk menciptakan karya yang abadi.
            </p>
            <div class="hero-cta">
                <a href="{{ route('product.index') }}" class="btn btn-maroon btn-lg">
                    Jelajahi Koleksi
                </a>
                <a href="{{ route('tentang') }}" class="btn btn-outline-maroon btn-lg">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Section Best Seller --}}
<section class="best-seller-section">
    <div class="container">
        <div class="section-header">
            <span class="best-seller-badge">🔥 Best Seller</span>
            <p class="section-subtitle">Koleksi terfavorit yang paling banyak dicari pelanggan kami</p>
        </div>

        {{-- Desktop Layout --}}
        <div class="best-seller-desktop">
            <div class="row justify-content-center">
                @forelse($bestSellers as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="product-card">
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
                                <div class="best-seller-card-badge">BEST SELLER</div>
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

                                {{-- Tombol-tombol TANPA link parent --}}
                                <div class="btn-group">
                                    @auth
                                        <button type="button" onclick="openBeliModal({{ $product->id }})" class="btn-buy">
                                            <i class="fas fa-shopping-bag btn-icon"></i>
                                            <span>Beli</span>
                                        </button>
                                        <button type="button" onclick="openCartModal({{ $product->id }})" class="btn-cart w-100">
                                            <i class="fas fa-cart-plus btn-icon"></i>
                                            <span>Keranjang</span>
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="btn-buy">
                                            <i class="fas fa-shopping-bag btn-icon"></i>
                                            <span>Beli</span>
                                        </a>
                                        <a href="{{ route('login') }}" class="btn-cart w-100">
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
                            <i class="fas fa-crown"></i>
                            <h4>Belum ada produk best seller</h4>
                            <p class="mb-3">Produk best seller akan muncul di sini</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Mobile Layout - Horizontal Scroll --}}
        <div class="best-seller-mobile">
            <div class="products-scroll-container">
                <div class="products-scroll-wrapper">
                    @forelse($bestSellers as $product)
                        <div class="product-card-mobile">
                            <div class="image-container-mobile">
                                <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none">
                                    <img src="{{ $product->photos->first()
                                        ? asset('storage/' . $product->photos->first()->path_gambar)
                                        : 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft' }}"
                                        class="product-image"
                                        alt="{{ $product->nama_produk }}"
                                        loading="lazy"
                                        onerror="this.src='https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft'">
                                </a>
                                <div class="best-seller-card-badge-mobile">BEST SELLER</div>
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

                                {{-- Tombol-tombol TANPA link parent --}}
                                <div class="btn-group">
                                    @auth
                                        <button type="button" onclick="openBeliModal({{ $product->id }})" class="btn-buy">
                                            <i class="fas fa-shopping-bag btn-icon"></i>
                                            <span>Beli</span>
                                        </button>
                                        <button type="button" onclick="openCartModal({{ $product->id }})" class="btn-cart w-100">
                                            <i class="fas fa-cart-plus btn-icon"></i>
                                            <span>Keranjang</span>
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="btn-buy">
                                            <i class="fas fa-shopping-bag btn-icon"></i>
                                            <span>Beli</span>
                                        </a>
                                        <a href="{{ route('login') }}" class="btn-cart w-100">
                                            <i class="fas fa-cart-plus btn-icon"></i>
                                            <span>Keranjang</span>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="fas fa-crown"></i>
                                <h4>Belum ada produk best seller</h4>
                                <p class="mb-3">Produk best seller akan muncul di sini</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="scroll-indicator">
                    ← Geser untuk melihat lebih banyak →
                </div>
            </div>
        </div>

        @if($bestSellers->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ route('product.index') }}" class="view-all-btn">
                Lihat Semua Produk
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

{{-- Section Custom Order --}}
<section class="custom-order-section">
    <div class="container">
        <div class="custom-order-content">
            <span class="badge bg-maroon text-white mb-3">CUSTOM ORDER</span>
            <h2 class="section-title">
                Pesan Sesuai Keinginan Anda
            </h2>
            <p class="section-subtitle">
                Buat produk kerajinan tangan yang sesuai dengan kebutuhan dan selera Anda.<br>
                Dikerjakan oleh pengrajin berpengalaman dengan kualitas terjamin.
            </p>

               <div class="custom-order-buttons">
                @auth
                    <a href="{{ route('custom.order') }}" class="btn btn-maroon">
                        <i class="fas fa-palette me-2"></i>Mulai Custom Order
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-maroon">
                        <i class="fas fa-palette me-2"></i>Mulai Custom Order
                    </a>
                @endauth
                <a href="{{ route('product.index') }}" class="btn btn-outline-maroon">
                    <i class="fas fa-shopping-bag me-2"></i>Lihat Koleksi
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section Mengapa Memilih Kami -->
<section class="py-5 section-light">
    <div class="container text-center">
        <span class="badge bg-maroon text-white mb-3">KEUNGGULAN</span>
        <h2 class="section-title">
            Mengapa Memilih Kami
        </h2>
        <p class="section-subtitle">Keunggulan yang membuat kami berbeda</p>

        <div class="row justify-content-center">
            <!-- Handmade Premium -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 p-4 hover-card">
                    <div class="icon-wrapper">
                        <div class="knit-icon">🧶</div>
                    </div>
                    <h5 class="fw-bold mb-3">Handmade Premium</h5>
                    <p class="text-muted">
                        Setiap produk dibuat dengan tangan oleh pengrajin berpengalaman
                        dengan perhatian penuh pada detail dan kualitas.
                    </p>
                </div>
            </div>

            <!-- Kualitas Terjamin -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 p-4 hover-card">
                    <div class="icon-wrapper">
                        <div class="quality-icon">⭐</div>
                    </div>
                    <h5 class="fw-bold mb-3">Kualitas Terjamin</h5>
                    <p class="text-muted">
                        Menggunakan bahan terbaik dan proses kontrol kualitas yang ketat
                        di setiap tahap produksi untuk hasil maksimal.
                    </p>
                </div>
            </div>

            <!-- Desain Autentik -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 p-4 hover-card">
                    <div class="icon-wrapper">
                        <div class="design-icon">🎨</div>
                    </div>
                    <h5 class="fw-bold mb-3">Desain Autentik</h5>
                    <p class="text-muted">
                        Memadukan keindahan tradisional dengan sentuhan modern yang elegan
                        dan timeless dalam setiap karya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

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
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
let productsData = {!! json_encode($bestSellers->keyBy('id')) !!};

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

// Fungsi untuk menangani error gambar
function handleImageError(img) {
    console.warn('Gagal memuat gambar:', img.src);
    img.src = 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft';
    img.alt = 'Gambar tidak tersedia';
}

// Fungsi untuk format angka ke Rupiah
function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

// Fungsi untuk validasi stok real-time
function validateStock(modalType) {
    const qtyInput = document.getElementById(`${modalType}Qty`);
    const stokText = document.getElementById(`${modalType === 'modal' ? 'modalStokInfo' : 'cartModalStokInfo'}`).textContent;
    const stok = parseInt(stokText.replace(/[^\d]/g, '')) || 0;
    const currentQty = parseInt(qtyInput.value) || 1;
    
    if (currentQty > stok) {
        qtyInput.value = stok;
        showStokWarning(stok);
        return false;
    }
    return true;
}

// Enhanced error handling untuk modal
function handleModalError(error, modalType) {
    console.error(`Error pada modal ${modalType}:`, error);
    
    const errorMessage = `Terjadi kesalahan saat memuat ${modalType === 'modal' ? 'modal beli' : 'modal keranjang'}. Silakan refresh halaman dan coba lagi.`;
    
    // Tampilkan pesan error kepada user
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
    errorDiv.style.cssText = 'top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 400px;';
    errorDiv.innerHTML = `
        <strong>Error!</strong> ${errorMessage}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(errorDiv);
    
    // Auto remove setelah 5 detik
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 5000);
}

// Fungsi untuk cleanup modal ketika ditutup
function setupModalCleanup() {
    const beliModal = document.getElementById('beliModal');
    const cartModal = document.getElementById('cartModal');
    
    if (beliModal) {
        beliModal.addEventListener('hidden.bs.modal', function() {
            // Reset values ketika modal ditutup
            document.getElementById('modalQty').value = 1;
        });
    }
    
    if (cartModal) {
        cartModal.addEventListener('hidden.bs.modal', function() {
            // Reset values ketika modal ditutup
            document.getElementById('cartModalQty').value = 1;
        });
    }
}

// Utility function untuk debounce (mencegah multiple rapid calls)
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Enhanced quantity update dengan debounce
const debouncedUpdateBeliTotal = debounce(updateBeliModalTotalHarga, 300);
const debouncedUpdateCartTotal = debounce(updateCartModalTotalHarga, 300);

// Fungsi untuk mengecek ketersediaan produk
function checkProductAvailability(product) {
    if (!product) return false;
    
    // Cek jika produk memiliki ukuran
    if (product.sizes && product.sizes.length > 0) {
        return product.sizes.some(size => size.stok > 0);
    }
    
    // Cek stok produk utama
    return (product.stok || 0) > 0;
}

// Fungsi untuk mendapatkan stok tersedia
function getAvailableStock(product) {
    if (!product) return 0;
    
    // Jika produk memiliki ukuran, jumlahkan stok semua ukuran
    if (product.sizes && product.sizes.length > 0) {
        return product.sizes.reduce((total, size) => total + (size.stok || 0), 0);
    }
    
    // Return stok produk utama
    return product.stok || 0;
}

// Enhanced product data validation
function validateProductData(product) {
    if (!product) {
        throw new Error('Data produk tidak valid');
    }
    
    if (!product.id) {
        throw new Error('ID produk tidak ditemukan');
    }
    
    if (!product.nama_produk) {
        throw new Error('Nama produk tidak ditemukan');
    }
    
    return true;
}

// ========== EVENT LISTENERS UTAMA ==========

// Setup event listeners ketika DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log('Home page loaded');
    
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

    // Pastikan navbar home aktif
    setTimeout(() => {
        const currentPath = window.location.pathname;
        const homeNavItem = document.querySelector('.nav-link[data-page="home"]');
        
        if ((currentPath === '/' || currentPath === '/home') && homeNavItem) {
            document.querySelectorAll('.nav-link').forEach(item => {
                item.classList.remove('active');
            });
            homeNavItem.classList.add('active');
        }
    }, 200);
    
    // Animasi fade in untuk elemen
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.hover-card, .product-card, .product-card-mobile').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        observer.observe(card);
    });

    // Inisialisasi carousel
    initializeCarousels();

    // Setup modal cleanup
    setupModalCleanup();

    // Debugging
    debugCartModal();
});

// Fungsi debugging untuk modal keranjang
function debugCartModal() {
    console.log('=== DEBUG CART MODAL ===');
    console.log('Modal element:', document.getElementById('cartModal'));
    console.log('Bootstrap Modal instance:', bootstrap.Modal.getInstance(document.getElementById('cartModal')));
    console.log('Products data available:', Object.keys(productsData).length);
    
    // Test dengan product ID pertama yang ada
    const firstProductId = Object.keys(productsData)[0];
    if (firstProductId) {
        console.log('First product ID:', firstProductId);
        console.log('First product data:', productsData[firstProductId]);
    }
}

// Enhanced version functions
function openBeliModalEnhanced(productId) {
    try {
        console.log('Opening beli modal for product:', productId);
        
        // Validasi productId
        if (!productId) {
            throw new Error('ID produk tidak valid');
        }
        
        // Cari produk
        let product = null;
        for (let key in productsData) {
            if (productsData[key].id == productId) {
                product = productsData[key];
                break;
            }
        }
        
        if (!product) {
            throw new Error('Produk tidak ditemukan');
        }
        
        // Validasi data produk
        validateProductData(product);
        
        // Cek ketersediaan stok
        if (!checkProductAvailability(product)) {
            alert('Maaf, produk ini sedang tidak tersedia');
            return;
        }
        
        // Populate modal dengan data produk
        populateBeliModalWithProductData(product);
        
        // Tampilkan modal
        const beliModal = new bootstrap.Modal(document.getElementById('beliModal'));
        beliModal.show();
        
    } catch (error) {
        console.error('Error opening beli modal:', error);
        handleModalError(error, 'modal');
    }
}

function openCartModalEnhanced(productId) {
    try {
        console.log('Opening cart modal for product:', productId);
        
        // Validasi productId
        if (!productId) {
            throw new Error('ID produk tidak valid');
        }
        
        // Cari produk
        let product = null;
        for (let key in productsData) {
            if (productsData[key].id == productId) {
                product = productsData[key];
                break;
            }
        }
        
        if (!product) {
            throw new Error('Produk tidak ditemukan');
        }
        
        // Validasi data produk
        validateProductData(product);
        
        // Cek ketersediaan stok
        if (!checkProductAvailability(product)) {
            alert('Maaf, produk ini sedang tidak tersedia');
            return;
        }
        
        // Populate modal dengan data produk
        populateCartModalWithProductData(product);
        
        // Tampilkan modal
        const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
        cartModal.show();
        
    } catch (error) {
        console.error('Error opening cart modal:', error);
        handleModalError(error, 'cartModal');
    }
}

// Override fungsi original dengan enhanced version
const originalOpenBeliModal = openBeliModal;
const originalOpenCartModal = openCartModal;

openBeliModal = openBeliModalEnhanced;
openCartModal = openCartModalEnhanced;

// Export functions untuk testing (jika diperlukan)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        openBeliModal,
        openCartModal,
        populateBeliModalWithProductData,
        populateCartModalWithProductData,
        updateHargaDanStok,
        validateStock,
        checkProductAvailability,
        getAvailableStock
    };
}
</script>
@endsection