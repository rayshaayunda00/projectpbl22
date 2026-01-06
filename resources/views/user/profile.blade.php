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

    .profile-page {
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 15px 0;
        font-size: 12px;
    }

    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.05);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 35px rgba(139, 0, 0, 0.08);
    }

    .profile-header {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        padding: 30px 20px 20px;
        text-align: center;
        color: white;
        position: relative;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 2px solid white;
        object-fit: cover;
        margin-bottom: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }

    .profile-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .profile-email {
        opacity: 0.9;
        font-size: 0.75rem;
    }

    /* Tab Navigation - Lebih Kompak */
    .nav-tabs-custom {
        border-bottom: 1px solid var(--border);
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        gap: 2px;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        padding: 8px 12px !important; /* Reduced padding */
        font-weight: 600;
        color: var(--gray-medium);
        background: transparent;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
        font-size: 0.75rem !important; /* Smaller font */
        text-align: center;
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .nav-tabs-custom .nav-link:hover {
        color: var(--maroon);
        background: rgba(139, 0, 0, 0.05);
    }

    .nav-tabs-custom .nav-link.active {
        color: var(--maroon);
        background: transparent;
        border-bottom: 2px solid var(--maroon);
        font-weight: 700;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--border);
        margin-bottom: 15px;
    }

    .info-card h5 {
        color: var(--maroon-dark);
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 1rem;
    }

    .info-card h5 i {
        color: var(--maroon);
        font-size: 0.85rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--border);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        background: rgba(139, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: var(--maroon);
        font-size: 0.85rem;
    }

    .info-content {
        flex: 1;
    }

    .info-label {
        font-size: 0.65rem;
        color: var(--gray-medium);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1px;
    }

    .info-value {
        font-size: 0.8rem;
        color: var(--gray-dark);
        font-weight: 500;
    }

    /* BUTTON GANTI PASSWORD - LEBIH MINIMALIS */
    .btn-change-password {
        background: linear-gradient(135deg, var(--gold), #b8941f);
        color: white;
        border: none;
        padding: 6px 12px !important; /* More minimal */
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 8px;
        font-size: 0.7rem !important; /* Smaller */
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .btn-change-password:hover {
        background: linear-gradient(135deg, #b8941f, var(--gold));
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(212, 175, 55, 0.2);
    }

    /* EDIT PROFILE & KELOUT BUTTONS - MORE SPACING */
    .btn-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 10px;
        font-size: 0.8rem;
        height: 36px;
    }

    .btn-maroon:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
    }

    .btn-outline-maroon {
        border: 1px solid var(--maroon);
        color: var(--maroon);
        background: transparent;
        padding: 7px 16px; /* Slightly adjusted */
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 12px !important; /* More spacing */
        font-size: 0.8rem;
        height: 36px;
    }

    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-1px);
    }

    /* BUTTON ULANSI - LEBIH BESAR SEDIKIT */
    .btn-review {
        background: transparent;
        border: 1px solid var(--maroon);
        color: var(--maroon);
        padding: 4px 8px !important; /* Larger padding */
        border-radius: 5px;
        font-size: 0.65rem !important; /* Slightly larger */
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 3px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 70px;
    }

    .btn-review:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-1px);
    }

    /* Orders Styles */
    .orders-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .order-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 20px rgba(139, 0, 0, 0.08);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        background: var(--gray-light);
        border-bottom: 1px solid var(--border);
    }

    .order-info .order-id {
        font-weight: 700;
        color: var(--maroon-dark);
        font-size: 0.95rem;
    }

    .order-info .order-date {
        color: var(--gray-medium);
        font-size: 0.7rem;
        margin-top: 2px;
    }

    .order-status {
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .order-items {
        padding: 0;
    }

    .order-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        transition: background 0.2s ease;
    }

    .order-item:hover {
        background: rgba(139, 0, 0, 0.02);
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        overflow: hidden;
        margin-right: 10px;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-image.custom-order {
        background: linear-gradient(135deg, var(--maroon-light), var(--maroon));
        color: white;
    }

    .item-image.custom-order i {
        font-size: 1rem;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 2px;
        font-size: 0.8rem;
    }

    .item-meta {
        display: flex;
        gap: 8px;
        font-size: 0.7rem;
        color: var(--gray-medium);
    }

    .item-custom-details {
        margin-top: 4px;
        padding: 4px;
        background: rgba(139, 0, 0, 0.05);
        border-radius: 4px;
        border-left: 2px solid var(--maroon);
    }

    .custom-detail-label {
        font-size: 0.6rem;
        color: var(--maroon);
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 1px;
    }

    .custom-detail-value {
        font-size: 0.7rem;
        color: var(--gray-dark);
        line-height: 1.3;
    }

    .item-total {
        font-weight: 700;
        color: var(--maroon);
        font-size: 0.8rem;
        text-align: right;
        min-width: 80px;
    }

    /* Payment Info Section */
    .payment-info {
        padding: 16px;
        background: var(--gray-light);
        border-bottom: 1px solid var(--border);
    }

    .payment-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 10px;
    }

    .payment-item {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .payment-label {
        font-size: 0.65rem;
        color: var(--gray-medium);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .payment-value {
        font-weight: 600;
        color: var(--gray-dark);
        font-size: 0.8rem;
    }

    .payment-method {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 5px;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .total-amount {
        color: var(--maroon);
        font-weight: 700;
        font-size: 0.95rem;
    }

    .order-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 16px;
        background: var(--gray-light);
    }

    .order-actions {
        display: flex;
        gap: 6px;
    }

    .btn-cancel {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid #dc3545;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-cancel:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-1px);
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: var(--gray-medium);
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
        color: var(--maroon);
    }

    .empty-state h5 {
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--gray-dark);
        font-size: 1.05rem;
    }

    .empty-state p {
        margin-bottom: 15px;
        font-size: 0.8rem;
    }

    /* Reviews Tab Styles */
    .reviews-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .review-item-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .review-item-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 20px rgba(139, 0, 0, 0.08);
    }

    .review-item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 16px;
        background: var(--gray-light);
        border-bottom: 1px solid var(--border);
    }

    .review-product-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        flex: 1;
    }

    .review-product-image {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        overflow: hidden;
        background: white;
        flex-shrink: 0;
    }

    .review-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .review-product-image.custom-order {
        background: linear-gradient(135deg, var(--maroon-light), var(--maroon));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .review-product-image.custom-order i {
        font-size: 1.2rem;
    }

    .review-product-details {
        flex: 1;
    }

    .review-product-name {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 3px;
    }

    .review-product-size {
        color: var(--gray-medium);
        font-size: 0.7rem;
        margin-bottom: 4px;
    }

    .review-date {
        color: var(--gray-medium);
        font-size: 0.65rem;
    }

    .review-rating {
        display: flex;
        align-items: center;
        gap: 3px;
        flex-shrink: 0;
    }

    .review-stars {
        display: flex;
        gap: 1px;
    }

    .review-star {
        color: var(--gold);
        font-size: 0.85rem;
    }

    .review-rating-value {
        font-weight: 700;
        color: var(--maroon);
        font-size: 0.85rem;
        margin-left: 3px;
    }

    .review-body {
        padding: 16px;
    }

    .review-text {
        color: var(--gray-dark);
        line-height: 1.4;
        margin-bottom: 10px;
        font-size: 0.8rem;
    }

    .review-media {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }

    .review-media-item {
        position: relative;
        border-radius: 4px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .review-media-item:hover {
        transform: scale(1.02);
    }

    .review-media-image {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border: 1px solid var(--border);
        border-radius: 4px;
    }

    .review-media-video {
        width: 70px;
        height: 70px;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 4px;
    }

    .review-media-video i {
        font-size: 1rem;
        color: var(--maroon);
    }

    /* Custom Order Badge */
    .custom-order-badge {
        background: linear-gradient(135deg, var(--maroon-light), var(--maroon));
        color: white;
        padding: 2px 5px;
        border-radius: 4px;
        font-size: 0.55rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
        margin-left: 5px;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE LAYOUT MOBILE ========== */
        .profile-page {
            padding: 10px 0 !important;
            font-size: 11px !important;
        }
        
        /* ========== PROFILE CARD MOBILE ========== */
        .profile-card {
            margin: 0 10px !important;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }
        
        .profile-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(139, 0, 0, 0.06);
        }
        
        /* ========== PROFILE HEADER MOBILE ========== */
        .profile-header {
            padding: 20px 15px 15px !important;
        }
        
        .profile-avatar {
            width: 85px !important;
            height: 85px !important;
            border-width: 1.5px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .profile-name {
            font-size: 1.05rem !important;
            margin-bottom: 2px;
        }
        
        .profile-email {
            font-size: 0.7rem !important;
        }
        
        /* ========== NAV TABS MOBILE - LEBIH KOMPAK ========== */
        .nav-tabs-custom {
            margin: 0 10px 10px !important;
            border-bottom: 1px solid var(--border);
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 2px;
        }
        
        .nav-tabs-custom .nav-link {
            padding: 6px 8px !important; /* More compact */
            font-size: 0.7rem !important; /* Smaller for mobile */
            white-space: nowrap;
            min-width: 90px;
            flex-shrink: 0;
        }
        
        /* ========== INFO CARD MOBILE ========== */
        .info-card {
            padding: 15px !important;
            margin: 0 10px 12px !important;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        
        .info-card h5 {
            font-size: 0.95rem !important;
            margin-bottom: 12px;
        }
        
        .info-card h5 i {
            font-size: 0.8rem !important;
        }
        
        .info-item {
            padding: 6px 0 !important;
        }
        
        .info-icon {
            width: 30px !important;
            height: 30px !important;
            margin-right: 8px !important;
            font-size: 0.8rem !important;
        }
        
        .info-label {
            font-size: 0.6rem !important;
        }
        
        .info-value {
            font-size: 0.75rem !important;
        }
        
        /* ========== BUTTONS MOBILE ========== */
        /* Button Ganti Password Mobile */
        .btn-change-password {
            padding: 5px 10px !important;
            font-size: 0.65rem !important;
            height: 30px;
            margin-top: 6px;
            border-radius: 5px;
        }
        
        /* Edit Profile & Keluar Buttons Mobile */
        .btn-maroon, .btn-outline-maroon {
            padding: 6px 16px !important;
            font-size: 0.75rem !important;
            border-radius: 6px;
            margin: 0 10px !important;
            width: calc(100% - 20px) !important;
            height: 34px;
        }
        
        /* Lebih banyak spacing antara Edit Profil dan Keluar */
        .btn-outline-maroon {
            margin-top: 15px !important; /* Increased spacing */
        }
        
        /* Button Ulasan Mobile - LEBIH BESAR */
        .btn-review {
            padding: 5px 10px !important; /* Larger */
            font-size: 0.7rem !important; /* Slightly larger */
            height: 26px;
            min-width: 75px;
        }
        
        .btn-maroon:hover, .btn-outline-maroon:hover {
            transform: translateY(-1px);
        }
        
        /* ========== ORDERS CONTAINER MOBILE ========== */
        .orders-container, .reviews-container {
            margin: 0 10px;
            gap: 12px;
        }
        
        /* ========== ORDER CARD MOBILE ========== */
        .order-card, .review-item-card {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        
        .order-card:hover, .review-item-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.05);
        }
        
        .order-header, .review-item-header {
            padding: 14px !important;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .order-info .order-id {
            font-size: 0.9rem !important;
        }
        
        .order-info .order-date {
            font-size: 0.65rem !important;
        }
        
        .order-status {
            font-size: 0.6rem !important;
            padding: 3px 6px;
            border-radius: 12px;
        }
        
        /* ========== ORDER ITEMS MOBILE ========== */
        .order-item {
            padding: 10px 14px !important;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .item-image {
            width: 45px !important;
            height: 45px !important;
            margin-right: 8px;
        }
        
        .item-name {
            font-size: 0.75rem !important;
        }
        
        .item-meta {
            font-size: 0.65rem !important;
        }
        
        .custom-detail-label {
            font-size: 0.55rem !important;
        }
        
        .custom-detail-value {
            font-size: 0.65rem !important;
        }
        
        .item-total {
            font-size: 0.75rem !important;
            align-self: flex-end;
            min-width: auto;
        }
        
        /* ========== PAYMENT INFO MOBILE ========== */
        .payment-info {
            padding: 14px !important;
        }
        
        .payment-details {
            grid-template-columns: 1fr !important;
            gap: 8px;
        }
        
        .payment-label {
            font-size: 0.6rem !important;
        }
        
        .payment-value {
            font-size: 0.75rem !important;
        }
        
        .payment-method {
            font-size: 0.6rem !important;
        }
        
        .total-amount {
            font-size: 0.9rem !important;
        }
        
        /* ========== ORDER FOOTER MOBILE ========== */
        .order-footer {
            padding: 14px !important;
            flex-direction: column;
            gap: 8px;
        }
        
        .order-actions {
            width: 100%;
            flex-direction: column;
            gap: 6px;
        }
        
        .btn-cancel {
            font-size: 0.65rem !important;
            padding: 4px 8px;
            width: 100%;
        }
        
        /* ========== REVIEWS MOBILE ========== */
        .review-product-info {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .review-product-image {
            width: 55px !important;
            height: 55px !important;
            margin: 0 auto 8px;
        }
        
        .review-product-name {
            font-size: 0.9rem !important;
        }
        
        .review-product-size {
            font-size: 0.65rem !important;
        }
        
        .review-date {
            font-size: 0.6rem !important;
        }
        
        .review-star {
            font-size: 0.8rem !important;
        }
        
        .review-rating-value {
            font-size: 0.8rem !important;
        }
        
        .review-body {
            padding: 14px !important;
        }
        
        .review-text {
            font-size: 0.75rem !important;
        }
        
        .review-media {
            justify-content: center;
        }
        
        .review-media-image,
        .review-media-video {
            width: 65px !important;
            height: 65px !important;
        }
        
        /* ========== EMPTY STATE MOBILE ========== */
        .empty-state {
            padding: 35px 12px !important;
            margin: 0 10px;
        }
        
        .empty-icon {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .empty-state h5 {
            font-size: 1rem !important;
        }
        
        .empty-state p {
            font-size: 0.75rem !important;
        }
        
        /* ========== CUSTOM ORDER BADGE MOBILE ========== */
        .custom-order-badge {
            font-size: 0.5rem !important;
            padding: 2px 4px;
        }
    }
    
    /* Mobile kecil (max-width: 576px) */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        .profile-page {
            font-size: 10px !important;
        }
        
        .profile-name {
            font-size: 0.95rem !important;
        }
        
        .profile-email {
            font-size: 0.65rem !important;
        }
        
        /* NAV TABS - EXTRA SMALL */
        .nav-tabs-custom .nav-link {
            padding: 5px 6px !important; /* Extra compact */
            font-size: 0.65rem !important; /* Extra small */
            min-width: 80px;
        }
        
        .info-card h5 {
            font-size: 0.9rem !important;
        }
        
        .info-value {
            font-size: 0.7rem !important;
        }
        
        /* BUTTON GANTI PASSWORD - EXTRA MINIMAL */
        .btn-change-password {
            padding: 4px 8px !important;
            font-size: 0.6rem !important;
            height: 28px;
        }
        
        /* EDIT PROFILE & KELUAR - MORE SPACING */
        .btn-outline-maroon {
            margin-top: 18px !important; /* Even more spacing */
        }
        
        /* BUTTON ULANSI - LEBIH BESAR LAGI */
        .btn-review {
            padding: 6px 12px !important;
            font-size: 0.75rem !important;
            height: 28px;
            min-width: 80px;
        }
        
        .item-name {
            font-size: 0.7rem !important;
        }
        
        .review-media-image,
        .review-media-video {
            width: 60px !important;
            height: 60px !important;
        }
        
        .btn-maroon, .btn-outline-maroon {
            font-size: 0.7rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        .profile-page {
            font-size: 9px !important; /* Extreme small font */
        }
        
        .profile-name {
            font-size: 0.9rem !important; /* Extreme small */
        }
        
        /* NAV TABS - EXTREME SMALL */
        .nav-tabs-custom .nav-link {
            font-size: 0.6rem !important; /* Extreme small */
            padding: 4px 4px !important;
            min-width: 70px;
        }
        
        /* BUTTON GANTI PASSWORD - EXTREME MINIMAL */
        .btn-change-password {
            padding: 3px 6px !important;
            font-size: 0.55rem !important;
            height: 26px;
        }
        
        .info-value {
            font-size: 0.65rem !important; /* Extreme small */
        }
        
        /* EDIT PROFILE & KELUAR - MAXIMUM SPACING */
        .btn-outline-maroon {
            margin-top: 20px !important; /* Maximum spacing */
        }
        
        /* BUTTON ULANSI - OPTIMAL SIZE */
        .btn-review {
            padding: 5px 10px !important;
            font-size: 0.7rem !important;
            min-width: 85px;
        }
        
        .item-name {
            font-size: 0.65rem !important; /* Extreme small */
        }
        
        .btn-maroon, .btn-outline-maroon {
            font-size: 0.65rem !important; /* Extreme small */
        }
        
        .review-media-image,
        .review-media-video {
            width: 55px !important;
            height: 55px !important;
        }
        
        /* Force single column layout for very small screens */
        .payment-details {
            grid-template-columns: 1fr !important;
        }
        
        .order-actions {
            flex-direction: column !important;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .profile-card, .info-card, .order-card, .review-item-card {
        animation: fadeInUp 0.4s ease;
    }
</style>
@endsection

@section('content')
<div class="profile-page">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Sidebar Profil -->
            <div class="col-lg-4 col-md-5">
                <div class="profile-card">
                    <div class="profile-header">
                        <img src="{{ $user->photo ? asset('uploads/profile/' . $user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=8B0000&color=fff&size=200' }}"
                             class="profile-avatar"
                             alt="Foto Profil">
                        <div class="profile-name">{{ $user->name }}</div>
                        <div class="profile-email">{{ $user->email }}</div>
                    </div>

                    <div class="p-3">
                        <a href="{{ route('user.profile.edit') }}" class="btn btn-maroon">
                            <i class="fas fa-edit me-2"></i>Edit Profil
                        </a>
                        <a href="{{ route('logout') }}" class="btn btn-outline-maroon"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>

            <!-- Konten Utama -->
            <div class="col-lg-8 col-md-7">
                <ul class="nav nav-tabs-custom" id="profileTabs">
                    <li class="nav-item">
                        <a class="nav-link active" id="profil-tab" href="#profil" role="tab">
                            <i class="fas fa-user me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="pesanan-tab" href="#pesanan" role="tab">
                            <i class="fas fa-shopping-bag me-2"></i>Riwayat Pesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="ulasan-tab" href="#ulasan" role="tab">
                            <i class="fas fa-star me-2"></i>Ulasan Saya
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="profileTabsContent">
                    <!-- Tab Profil -->
                    <div class="tab-pane active" id="profil" role="tabpanel">
                        <div class="info-card">
                            <h5><i class="fas fa-info-circle"></i>Informasi Akun</h5>
                            
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Nama Lengkap</div>
                                    <div class="info-value">{{ $user->name }}</div>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Alamat Email</div>
                                    <div class="info-value">{{ $user->email }}</div>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Nomor Telepon</div>
                                    <div class="info-value">{{ $user->phone ?: '-' }}</div>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Alamat</div>
                                    <div class="info-value">{{ $user->address ?: '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-card">
                            <h5><i class="fas fa-shield-alt"></i>Keamanan Akun</h5>
                            <p class="text-muted mb-3">Kelola keamanan akun Anda dan preferensi login</p>
                            
                           {{-- Baris 1064: Ganti route('password.change') menjadi route('user.password.change') --}}
<a href="{{ route('user.password.change') }}" class="btn btn-outline-primary">
    <i class="fas fa-key me-2"></i>Ganti Password
</a>
                        </div>
                    </div>

                    <!-- Tab Pesanan -->
<div class="tab-pane" id="pesanan" role="tabpanel">
    @if($orders->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <h5>Belum Ada Pesanan</h5>
        <p class="text-muted">Anda belum memiliki pesanan apapun</p>
        <a href="{{ route('product.index') }}" class="btn btn-maroon">
            <i class="fas fa-shopping-cart me-2"></i>Mulai Belanja
        </a>
    </div>
    @else
    <div class="orders-container">
        @foreach($orders as $order)
        <div class="order-card">
            <div class="order-header">
                <div class="order-info">
                    <div class="order-id">
                        {{ $order->invoice }}
                        @if($order->jenis_pesanan == 'custom')
                        <span class="custom-order-badge">
                            <i class="fas fa-palette me-1"></i>Custom
                        </span>
                        @endif
                    </div>
                    <div class="order-date">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div class="order-status status-{{ $order->status }}">
                    @if($order->status == 'pending')
                        <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                    @elseif($order->status == 'dikemas')
                        <i class="fas fa-cog me-1"></i>Dikemas
                    @elseif($order->status == 'dikirim')
                        <i class="fas fa-shipping-fast me-1"></i>Dikirim
                    @elseif($order->status == 'selesai')
                        <i class="fas fa-check-circle me-1"></i>Selesai
                    @elseif($order->status == 'dibatalkan')
                        <i class="fas fa-times-circle me-1"></i>Dibatalkan
                    @else
                        {{ ucfirst($order->status) }}
                    @endif
                </div>
            </div>

            <div class="order-items">
    @if($order->items && count($order->items) > 0) 
        @foreach($order->items as $item) 
        <div class="order-item">
            @if($order->jenis_pesanan == 'custom')
            <!-- Tampilan untuk Custom Order -->
            <div class="item-image custom-order">
                <i class="fas fa-palette"></i>
            </div>
            <div class="item-details">
                <h6 class="item-name">
                    {{ $item->jenis_produk ?? 'Produk Custom' }}
                    @if($order->jenis_pesanan == 'custom')
                    <span class="custom-order-badge">
                        <i class="fas fa-palette me-1"></i>Custom
                    </span>
                    @endif
                </h6>
                
                <div class="item-meta">
                    <span class="item-quantity">
                        <strong>Qty:</strong> 
                        @php
                            // Cek semua kemungkinan field quantity
                            $displayQty = 0;
                            
                            if(isset($item->quantity) && $item->quantity > 0) {
                                $displayQty = $item->quantity;
                            } elseif(isset($item->qty) && $item->qty > 0) {
                                $displayQty = $item->qty;
                            } elseif(isset($item->jumlah) && $item->jumlah > 0) {
                                $displayQty = $item->jumlah;
                            }
                        @endphp
                        
                        @if($order->status == 'pending' && $displayQty == 0)
                            <span class="text-warning">Menunggu Konfirmasi Admin</span>
                        @elseif($displayQty > 0)
                            {{ $displayQty }} pcs
                        @else
                            <span class="text-danger">Quantity: 0</span>
                        @endif
                    </span>
                    <span class="item-price">
                        <strong>Harga:</strong> 
                        @if($order->status == 'pending' && $item->harga == 0)
                            <span class="text-warning">Menunggu Konfirmasi</span>
                        @elseif($item->harga > 0)
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        @else
                            <span class="text-danger">Error: Harga tidak valid</span>
                        @endif
                    </span>
                </div>
                
                @if($order->status == 'selesai')
                <button class="btn-review" 
                  data-order-item="{{ $item->id }}" 
                  data-product="{{ $item->product->id ?? '' }}">
                 <i class="fas fa-star me-1"></i>Beri Ulasan
                 </button>
                @endif
            </div>
            @else
            <!-- Tampilan untuk Regular Order -->
            <div class="item-image">
                <img src="{{ $item->product && $item->product->photos && $item->product->photos->count() > 0 ? asset('storage/' . $item->product->photos->first()->path_gambar) : 'https://via.placeholder.com/80/FFF8F0/8B0000?text=Poppy+Craft' }}" 
                     alt="{{ $item->product ? $item->product->nama_produk : 'Product' }}"
                     onerror="this.src='https://via.placeholder.com/80/FFF8F0/8B0000?text=Poppy+Craft'">
            </div>
            <div class="item-details">
                <h6 class="item-name">{{ $item->product->nama_produk ?? 'Produk tidak ditemukan' }}</h6>
                <div class="item-meta">
                    <span class="item-quantity">
                        <strong>Qty:</strong> 
                        @php
                            // Debug dan tampilkan semua kemungkinan field
                            $quantity = 0;
                            
                            if(isset($item->quantity) && $item->quantity > 0) {
                                $quantity = $item->quantity;
                            } elseif(isset($item->qty) && $item->qty > 0) {
                                $quantity = $item->qty;
                            } elseif(isset($item->jumlah) && $item->jumlah > 0) {
                                $quantity = $item->jumlah;
                            }
                        @endphp
                        
                        @if($quantity > 0)
                            {{ $quantity }} pcs
                        @else
                            <span class="text-danger">Quantity: 0</span>
                        @endif
                    </span>
                    <span class="item-price">
                        <strong>Harga:</strong> Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                    </span>
                    
                    <!-- Tampilkan ukuran jika ada -->
                    @if(isset($item->ukuran) && $item->ukuran)
                        <span class="item-size">
                            <strong>Ukuran:</strong> {{ $item->ukuran }}
                        </span>
                    @endif
                </div>
                
                @if($order->status == 'selesai')
                <button class="btn-review" 
                  data-order-item="{{ $item->id }}" 
                  data-product="{{ $item->product->id ?? '' }}">
                 <i class="fas fa-star me-1"></i>Beri Ulasan
                 </button>
                @endif
            </div>
            @endif
            <div class="item-total">
                @if($order->status == 'pending' && $item->subtotal == 0)
                    <span class="text-warning">Menunggu</span>
                @elseif($item->subtotal > 0)
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                @else
                    <span class="text-danger">Error</span>
                @endif
            </div>
        </div>
        @endforeach
    @else
        <div class="order-item">
            <div class="item-details">
                <h6 class="item-name text-muted">Tidak ada item pesanan</h6>
            </div>
        </div>
    @endif
</div>

            <!-- Informasi Pembayaran -->
            <div class="payment-info">
                <div class="payment-details">
                    <div class="payment-item">
                        <span class="payment-label">Metode Pembayaran</span>
                        <span class="payment-value method-{{ $order->payment_method }}">
                            @if($order->payment_method == 'cod')
                                <i class="fas fa-money-bill-wave me-1"></i>COD
                            @elseif($order->payment_method == 'transfer')
                                <i class="fas fa-university me-1"></i>Transfer Bank
                            @elseif($order->payment_method == 'qris')
                                <i class="fas fa-qrcode me-1"></i>QRIS
                            @elseif($order->payment_method == 'menunggu')
                                <span class="text-warning">
                                    <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                                </span>
                            @else
                                {{ ucfirst($order->payment_method) }}
                            @endif
                        </span>
                    </div>
                    <div class="payment-item">
                        <span class="payment-label">Subtotal Produk</span>
                        <span class="payment-value">
                            @if($order->status == 'pending' && $order->subtotal == 0)
                                <span class="text-warning">Menunggu Konfirmasi</span>
                            @else
                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                    <div class="payment-item">
                        <span class="payment-label">Ongkos Kirim</span>
                        <span class="payment-value">
                            @if($order->status == 'pending' && $order->ongkir == 0)
                                <span class="text-warning">Menunggu Konfirmasi</span>
                            @else
                                Rp {{ number_format($order->ongkir, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                    <div class="payment-item">
                        <span class="payment-label">Total Pesanan</span>
                        <span class="payment-value total-amount">
                            @if($order->status == 'pending' && $order->total == 0)
                                <span class="text-warning">Menunggu Konfirmasi</span>
                            @else
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Aksi Pesanan -->
            @if($order->status == 'pending')
            <div class="order-footer">
                <div class="order-actions">
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-cancel" 
                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            <i class="fas fa-times me-1"></i>Batalkan Pesanan
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>

                    <!-- Tab Ulasan Saya -->
                    <div class="tab-pane" id="ulasan" role="tabpanel">
                        @php
                            $userReviews = \App\Models\Review::with(['product', 'orderItem.size', 'orderItem.order'])
                                ->where('user_id', auth()->id())
                                ->latest()
                                ->get();
                        @endphp

                        @if($userReviews->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h5>Belum Ada Ulasan</h5>
                            <p class="text-muted">Anda belum memberikan ulasan untuk produk apapun</p>
                            <button type="button" class="btn btn-maroon" onclick="switchToOrdersTab()">
                                <i class="fas fa-shopping-bag me-2"></i>Lihat Pesanan Saya
                            </button>
                        </div>
                        @else
                        <div class="reviews-container">
                            @foreach($userReviews as $review)
                            <div class="review-item-card">
                                <div class="review-item-header">
                                    <div class="review-product-info">
                                        @php
                                            $isCustomOrder = $review->orderItem && $review->orderItem->order && $review->orderItem->order->jenis_pesanan == 'custom';
                                        @endphp
                                        
                                        @if($isCustomOrder)
                                        <!-- Tampilan untuk Custom Order -->
                                        <div class="review-product-image custom-order">
                                            <i class="fas fa-palette"></i>
                                        </div>
                                        @else
                                        <!-- Tampilan untuk Regular Order -->
                                        <div class="review-product-image">
                                            <img src="{{ $review->product && $review->product->photos && $review->product->photos->count() > 0 ? asset('storage/' . $review->product->photos->first()->path_gambar) : 'https://via.placeholder.com/70/FFF8F0/8B0000?text=Poppy+Craft' }}" 
                                                 alt="{{ $review->product->nama_produk ?? 'Product' }}"
                                                 onerror="this.src='https://via.placeholder.com/70/FFF8F0/8B0000?text=Poppy+Craft'">
                                        </div>
                                        @endif
                                        
                                        <div class="review-product-details">
                                            <h4 class="review-product-name">
                                                {{ $isCustomOrder ? ($review->orderItem->jenis_produk ?? 'Produk Custom') : ($review->product->nama_produk ?? 'Produk tidak ditemukan') }}
                                                @if($isCustomOrder)
                                                <span class="custom-order-badge">
                                                    <i class="fas fa-palette me-1"></i>Custom
                                                </span>
                                                @endif
                                            </h4>
                                            
                                            @if($review->orderItem && $review->orderItem->size)
                                            <div class="review-product-size">
                                                <strong>Ukuran:</strong> {{ $review->orderItem->size->ukuran ?? $review->orderItem->ukuran }}
                                            </div>
                                            @endif
                                            
                                            
                                            
                                            <div class="review-date">
                                                Ditulis pada {{ $review->created_at->translatedFormat('d F Y') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review-rating">
                                        <div class="review-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="review-star">
                                                    @if($i <= $review->rating)
                                                        <i class="fas fa-star" style="color: var(--gold);"></i>
                                                    @else
                                                        <i class="far fa-star" style="color: #ddd;"></i>
                                                    @endif
                                                </span>
                                            @endfor
                                        </div>
                                        <span class="review-rating-value">{{ $review->rating }}/5</span>
                                    </div>
                                </div>

                                <div class="review-body">
                                    @if($review->review_text)
                                    <div class="review-text">
                                        {{ $review->review_text }}
                                    </div>
                                    @endif

                                    @php
                                        $mediaArray = $review->media ? json_decode($review->media, true) : [];
                                    @endphp
                                    
                                    @if(!empty($mediaArray))
                                    <div class="review-media">
                                        @foreach($mediaArray as $mediaPath)
                                        @php
                                            $fullPath = asset('storage/' . $mediaPath);
                                            $isVideo = in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']);
                                        @endphp
                                        <div class="review-media-item">
                                            @if($isVideo)
                                            <div class="review-media-video">
                                                <i class="fas fa-play"></i>
                                            </div>
                                            @else
                                            <img src="{{ $fullPath }}" class="review-media-image" alt="Review Media">
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Simple tab switching without Bootstrap animations
        function switchTab(tabId) {
            // Hide all tab panes
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.nav-tabs-custom .nav-link').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab pane
            const targetPane = document.getElementById(tabId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
            
            // Activate clicked tab
            const clickedTab = document.querySelector(`[href="#${tabId}"]`);
            if (clickedTab) {
                clickedTab.classList.add('active');
            }
            
            // Update URL with tab parameter (optional - untuk bookmarking)
            updateUrlParameter('tab', tabId);
        }

        // Function to update URL parameter without page reload
        function updateUrlParameter(key, value) {
            const url = new URL(window.location);
            url.searchParams.set(key, value);
            window.history.replaceState({}, '', url);
        }

        // Set default tab based on URL parameter or default to 'profil'
        function getDefaultTab() {
            const urlParams = new URLSearchParams(window.location.search);
            const tabParam = urlParams.get('tab');
            return tabParam && ['profil', 'pesanan', 'ulasan'].includes(tabParam) ? tabParam : 'profil';
        }

        // Initialize with correct tab
        switchTab(getDefaultTab());

        // Add click event to tabs
        document.querySelectorAll('.nav-tabs-custom .nav-link').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                const target = this.getAttribute('href').replace('#', '');
                switchTab(target);
            });
        });

        // Handle review button click
        document.querySelectorAll('.btn-review').forEach(btn => {
            btn.addEventListener('click', function() {
                const orderItemId = this.getAttribute('data-order-item');
                window.location.href = `/user/reviews/create/${orderItemId}`;
            });
        });

        // Function to switch to orders tab (for the "Lihat Pesanan Saya" button)
        function switchToOrdersTab() {
            switchTab('pesanan');
            
            // Scroll to top of orders section for better UX
            const ordersSection = document.getElementById('pesanan');
            if (ordersSection) {
                ordersSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Make functions available globally
        window.switchTab = switchTab;
        window.switchToOrdersTab = switchToOrdersTab;

        // Add animation to cards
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

        document.querySelectorAll('.profile-card, .info-card, .order-card, .review-item-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection