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
        --success: #28a745;
        --danger: #dc3545;
        --warning: #ffc107;
    }

    /* ========== DESKTOP STYLES ========== */
    .notification-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #ffffff;
        min-height: 100vh;
    }

    /* ========== HEADER STYLE MIRIP "KERANJANG BELANJA" ========== */
    .notification-header {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 30px;
        color: var(--maroon-dark);
        text-align: center;
        padding: 20px 0;
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        letter-spacing: 0.5px;
        text-transform: none;
    }

    .notification-header i {
        margin-right: 10px;
        color: var(--maroon);
        font-size: 1.8rem;
        vertical-align: middle;
    }

    .notification-tabs {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border: 1px solid var(--border);
    }

    .nav-pills {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .nav-pills .nav-link {
        color: var(--gray-dark);
        font-weight: 600;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        background: rgba(139, 0, 0, 0.03);
        position: relative;
        flex: 1;
        min-width: 120px;
        text-align: center;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .nav-pills .nav-link.active {
        background: var(--maroon);
        color: white;
        border-color: var(--maroon);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.25);
        transform: translateY(-2px);
    }

    .nav-pills .nav-link:not(.active):hover {
        color: var(--maroon);
        border-color: rgba(139, 0, 0, 0.2);
        background: rgba(139, 0, 0, 0.05);
        transform: translateY(-1px);
    }

    .notification-item {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border-left: 5px solid var(--maroon);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid var(--border);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
    }

    .notification-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(139, 0, 0, 0.15);
        border-left-color: var(--maroon-dark);
    }

    .notification-item.unread {
        background: linear-gradient(135deg, #FFF9F9 0%, rgba(139, 0, 0, 0.03) 100%);
        border-left: 5px solid var(--maroon);
        animation: pulse-glow 2s ease-in-out;
    }

    .notification-item.unread::after {
        content: '';
        position: absolute;
        top: 50%;
        left: -10px;
        transform: translateY(-50%);
        width: 12px;
        height: 12px;
        background: var(--maroon);
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .notification-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .notification-icon.produk {
        background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
    }

    .notification-icon.pesanan {
        background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon) 100%);
    }

    .notification-icon.chat {
        background: linear-gradient(135deg, var(--gold) 0%, #f1c40f 100%);
    }

    .notification-icon i {
        color: white;
        font-size: 1.4rem;
    }

    .notification-content {
        flex: 1;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0.5rem;
        border-radius: 10px;
        min-width: 0;
    }

    .notification-content:hover {
        background: rgba(139, 0, 0, 0.03);
    }

    .notification-title-text {
        font-weight: 700;
        color: var(--gray-dark);
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        line-height: 1.4;
        overflow-wrap: break-word;
        word-wrap: break-word;
        hyphens: auto;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .notification-message {
        color: var(--gray-medium);
        line-height: 1.6;
        margin-bottom: 0.75rem;
        font-size: 1rem;
        overflow-wrap: break-word;
        word-wrap: break-word;
        hyphens: auto;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .notification-meta {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        color: var(--gray-medium);
        font-size: 0.9rem;
        flex-wrap: wrap;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .notification-type {
        background: rgba(139, 0, 0, 0.1);
        color: var(--maroon);
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: capitalize;
        border: 1px solid rgba(139, 0, 0, 0.2);
        white-space: nowrap;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .notification-time {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .notification-badge-new {
        background: var(--success);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        border: 1px solid rgba(255,255,255,0.2);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    /* ========== ACTION BUTTONS CONTAINER ========== */
    .action-buttons-container {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
    }

    .btn-primary-custom {
        background: var(--maroon);
        border-color: var(--maroon);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 2px solid transparent;
        font-size: 0.95rem;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .btn-primary-custom:hover {
        background: var(--maroon-dark);
        border-color: var(--maroon-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.25);
        color: white;
    }

    .btn-outline-custom {
        background: transparent;
        border-color: var(--maroon);
        color: var(--maroon);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 2px solid;
        font-size: 0.95rem;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .btn-outline-custom:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-2px);
    }

    .notification-badge {
        background: var(--maroon);
        color: white;
        border-radius: 20px;
        padding: 0.3rem 0.8rem;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 16px;
        border: 2px solid var(--border);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .empty-state-icon {
        font-size: 5rem;
        color: var(--maroon);
        margin-bottom: 1.5rem;
        opacity: 0.6;
    }

    .empty-state h5 {
        color: var(--gray-dark);
        margin-bottom: 0.75rem;
        font-size: 1.5rem;
        font-weight: 600;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .empty-state p {
        color: var(--gray-medium);
        margin-bottom: 2rem;
        font-size: 1.1rem;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    @keyframes pulse {
        0% { transform: translateY(-50%) scale(1); opacity: 1; }
        50% { transform: translateY(-50%) scale(1.2); opacity: 0.7; }
        100% { transform: translateY(-50%) scale(1); opacity: 1; }
    }

    @keyframes pulse-glow {
        0% { box-shadow: 0 4px 20px rgba(139, 0, 0, 0.1); }
        50% { box-shadow: 0 4px 25px rgba(139, 0, 0, 0.15); }
        100% { box-shadow: 0 4px 20px rgba(139, 0, 0, 0.1); }
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert-success {
        background: rgba(40, 167, 69, 0.1);
        border: 1px solid var(--success);
        color: var(--success);
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .alert-error {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid var(--danger);
        color: var(--danger);
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    /* ========== MOBILE RESPONSIVE STYLES ========== */
    @media (max-width: 768px) {
        /* Reset skala font */
        html {
            font-size: 14px;
        }
        
        /* ========== CONTAINER MOBILE ========== */
        .notification-container {
            padding: 10px !important;
            min-height: 100vh;
        }
        
        /* ========== HEADER MOBILE - MIRIP STYLE "KERANJANG BELANJA" ========== */
        .notification-header {
            font-size: 1.2rem !important;
            padding: 15px 0 !important;
            margin-bottom: 15px !important;
            border-radius: 12px;
            font-weight: 700 !important;
            letter-spacing: 0.3px;
            text-transform: none;
        }
        
        .notification-header i {
            font-size: 1.2rem !important;
            margin-right: 8px;
        }
        
        /* ========== TABS MOBILE - RAPI TANPA SCROLL ========== */
        .notification-tabs {
            padding: 12px !important;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        
        .nav-pills {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            width: 100%;
            overflow: visible !important;
        }
        
        .nav-pills .nav-link {
            padding: 10px 8px !important;
            font-size: 0.8rem !important;
            border-radius: 10px !important;
            margin: 0 !important;
            text-align: center;
            min-width: 0 !important;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600;
        }
        
        /* ========== ACTION BUTTONS MOBILE ========== */
        .action-buttons-container {
            margin-bottom: 15px;
            justify-content: center;
            gap: 10px;
        }
        
        .action-buttons {
            width: 100%;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-primary-custom,
        .btn-outline-custom {
            padding: 10px 16px !important;
            font-size: 0.85rem !important;
            border-radius: 8px !important;
            min-width: 140px;
            justify-content: center;
            font-weight: 600;
        }
        
        .btn-primary-custom:hover,
        .btn-outline-custom:hover {
            transform: none;
        }
        
        /* ========== NOTIFICATION ITEM MOBILE ========== */
        .notification-item {
            padding: 12px !important;
            margin-bottom: 10px !important;
            border-radius: 12px !important;
            display: block !important;
            position: relative;
            border-left: 4px solid var(--maroon);
            width: 100%;
        }
        
        .notification-item:hover {
            transform: none;
        }
        
        .notification-item.unread {
            border-left: 4px solid var(--maroon);
        }
        
        .notification-item.unread::after {
            width: 8px;
            height: 8px;
            left: -6px;
        }
        
        /* ========== NOTIFICATION ICON MOBILE ========== */
        .notification-icon {
            width: 42px !important;
            height: 42px !important;
            margin-right: 12px !important;
            float: left;
            border-radius: 10px;
        }
        
        .notification-icon i {
            font-size: 1.1rem !important;
        }
        
        /* ========== NOTIFICATION CONTENT MOBILE ========== */
        .notification-content {
            padding: 0 !important;
            margin: 0 !important;
            overflow: hidden;
            display: block;
            width: 100%;
        }
        
        .notification-title-text {
            font-size: 0.9rem !important;
            margin-bottom: 4px !important;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 2.6em;
            width: 100%;
            font-weight: 700;
        }
        
        .notification-message {
            font-size: 0.82rem !important;
            line-height: 1.4;
            margin-bottom: 8px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 2.8em;
            color: var(--gray-medium);
            width: 100%;
            clear: both;
        }
        
        /* ========== NOTIFICATION META MOBILE ========== */
        .notification-meta {
            margin-left: 0;
            margin-top: 8px;
            font-size: 0.75rem !important;
            gap: 10px !important;
            align-items: center;
            flex-wrap: wrap;
            clear: both;
            width: 100%;
        }
        
        .notification-type {
            padding: 0.2rem 0.8rem !important;
            font-size: 0.7rem !important;
            border-radius: 12px !important;
            font-weight: 600;
        }
        
        .notification-time {
            gap: 0.3rem !important;
            font-size: 0.7rem !important;
        }
        
        .notification-time i {
            font-size: 0.7rem !important;
        }
        
        /* ========== BADGE "BARU" KECIL ========== */
        .notification-badge-new {
            padding: 0.2rem 0.6rem !important;
            font-size: 0.65rem !important;
            margin-left: 0.3rem;
            font-weight: 600;
        }
        
        /* ========== EMPTY STATE MOBILE ========== */
        .empty-state {
            padding: 30px 20px !important;
            margin: 15px 0;
            border-radius: 12px;
        }
        
        .empty-state-icon {
            font-size: 3rem !important;
            margin-bottom: 1rem !important;
        }
        
        .empty-state h5 {
            font-size: 1.2rem !important;
            margin-bottom: 0.5rem !important;
            font-weight: 700;
        }
        
        .empty-state p {
            font-size: 0.95rem !important;
            margin-bottom: 1.5rem !important;
        }
        
        /* ========== ALERT MESSAGES ========== */
        .alert-success,
        .alert-error {
            padding: 10px 12px !important;
            margin: 0 0 12px 0 !important;
            font-size: 0.85rem !important;
            border-radius: 10px !important;
            line-height: 1.4;
        }
        
        /* Clearfix */
        .notification-item::after {
            content: "";
            display: table;
            clear: both;
        }
    }
    
    /* Tablet kecil (max-width: 600px) */
    @media (max-width: 600px) {
        .notification-container {
            padding: 8px !important;
        }
        
        /* ========== HEADER STYLE MIRIP "KERANJANG BELANJA" ========== */
        .notification-header {
            font-size: 1.1rem !important;
            padding: 12px 0 !important;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        
        .notification-header i {
            font-size: 1.1rem !important;
            margin-right: 6px;
        }
        
        .notification-tabs {
            padding: 10px !important;
        }
        
        .nav-pills {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 6px !important;
        }
        
        .nav-pills .nav-link {
            padding: 8px 6px !important;
            font-size: 0.75rem !important;
            border-radius: 8px !important;
        }
        
        /* ========== ACTION BUTTONS ========== */
        .action-buttons {
            gap: 8px;
        }
        
        .btn-primary-custom,
        .btn-outline-custom {
            padding: 9px 14px !important;
            font-size: 0.8rem !important;
            min-width: 130px;
        }
        
        .notification-item {
            padding: 10px !important;
        }
        
        .notification-icon {
            width: 38px !important;
            height: 38px !important;
            margin-right: 10px !important;
        }
        
        .notification-title-text {
            font-size: 0.85rem !important;
        }
        
        .notification-message {
            font-size: 0.78rem !important;
        }
        
        .notification-meta {
            font-size: 0.7rem !important;
        }
        
        .notification-type {
            font-size: 0.65rem !important;
        }
    }
    
    /* Mobile kecil (max-width: 480px) */
    @media (max-width: 480px) {
        html {
            font-size: 13px;
        }
        
        .notification-container {
            padding: 6px !important;
        }
        
        /* ========== HEADER STYLE MIRIP "KERANJANG BELANJA" ========== */
        .notification-header {
            font-size: 1rem !important;
            padding: 10px 0 !important;
            margin-bottom: 12px !important;
            font-weight: 700;
        }
        
        .notification-header i {
            font-size: 1rem !important;
            margin-right: 5px;
        }
        
        .notification-tabs {
            padding: 8px !important;
            margin-bottom: 12px;
        }
        
        .nav-pills {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 5px !important;
        }
        
        .nav-pills .nav-link {
            padding: 7px 4px !important;
            font-size: 0.7rem !important;
            border-radius: 7px !important;
        }
        
        /* ========== ACTION BUTTONS ========== */
        .action-buttons-container {
            margin-bottom: 12px;
            gap: 6px;
        }
        
        .action-buttons {
            gap: 6px;
        }
        
        .btn-primary-custom,
        .btn-outline-custom {
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            min-width: 120px;
        }
        
        .notification-item {
            padding: 9px !important;
            margin-bottom: 8px !important;
        }
        
        .notification-icon {
            width: 36px !important;
            height: 36px !important;
            margin-right: 8px !important;
            border-radius: 8px;
        }
        
        .notification-icon i {
            font-size: 1rem !important;
        }
        
        .notification-title-text {
            font-size: 0.82rem !important;
        }
        
        .notification-message {
            font-size: 0.75rem !important;
        }
        
        .notification-meta {
            font-size: 0.68rem !important;
            gap: 8px !important;
        }
        
        .notification-type {
            padding: 0.18rem 0.6rem !important;
            font-size: 0.62rem !important;
        }
        
        .notification-time {
            font-size: 0.62rem !important;
        }
        
        .notification-badge-new {
            padding: 0.15rem 0.5rem !important;
            font-size: 0.6rem !important;
        }
    }
    
    /* Mobile sangat kecil (max-width: 360px) */
    @media (max-width: 360px) {
        html {
            font-size: 12px;
        }
        
        /* ========== HEADER STYLE MIRIP "KERANJANG BELANJA" ========== */
        .notification-header {
            font-size: 0.95rem !important;
            padding: 8px 0 !important;
            font-weight: 700;
            letter-spacing: 0.1px;
        }
        
        .notification-header i {
            font-size: 0.95rem !important;
            margin-right: 4px;
        }
        
        .nav-pills .nav-link {
            padding: 6px 3px !important;
            font-size: 0.65rem !important;
            border-radius: 6px !important;
        }
        
        /* ========== ACTION BUTTONS ========== */
        .btn-primary-custom,
        .btn-outline-custom {
            padding: 7px 10px !important;
            font-size: 0.7rem !important;
            min-width: 110px;
        }
        
        .notification-item {
            padding: 8px !important;
        }
        
        .notification-icon {
            width: 34px !important;
            height: 34px !important;
            margin-right: 6px !important;
        }
        
        .notification-title-text {
            font-size: 0.78rem !important;
        }
        
        .notification-message {
            font-size: 0.72rem !important;
        }
        
        .notification-meta {
            font-size: 0.65rem !important;
            gap: 6px !important;
        }
        
        .notification-type {
            font-size: 0.6rem !important;
        }
        
        .notification-time {
            font-size: 0.6rem !important;
        }
    }

    /* ========== PERBAIKAN TAMBAHAN ========== */
    
    /* Desktop styles tetap utuh */
    @media (min-width: 769px) {
        .nav-pills {
            flex-wrap: nowrap;
        }
        
        .nav-pills .nav-link {
            flex: 0 1 auto;
        }
    }

    /* Animation for icon buttons */
    .btn-notification i {
        transition: transform 0.2s ease;
    }

    .btn-notification:active i {
        transform: scale(0.9);
    }

    /* Loading state for buttons */
    .btn-notification.loading {
        position: relative;
        color: transparent !important;
    }

    .btn-notification.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: button-spin 0.6s linear infinite;
    }

    @keyframes button-spin {
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<div class="notification-container">
    {{-- Header --}}
    <div class="notification-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="notification-title">
                    <i class="fas fa-bell me-3"></i>
                    Notifikasi Saya
                </h1>
            
            </div>
            <div class="col-md-4 text-md-end">
                <div class="action-buttons">
                    <button class="btn btn-outline-custom btn-sm" id="mark-all-read">
                        <i class="fas fa-check-double me-2"></i>
                        Tandai Semua Dibaca
                    </button>
                    <button class="btn btn-primary-custom btn-sm" id="clear-all">
                        <i class="fas fa-trash me-2"></i>
                        Hapus Semua
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="notification-tabs">
        <ul class="nav nav-pills justify-content-center" id="notifTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="semua-tab" data-bs-toggle="tab" data-bs-target="#semua" type="button" role="tab" aria-controls="semua" aria-selected="true">
                    <i class="fas fa-layer-group me-2"></i>
                    Semua
                    @if($allNotifications->count() > 0)
                        <span class="notification-badge">{{ $allNotifications->count() }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="produk-tab" data-bs-toggle="tab" data-bs-target="#produk" type="button" role="tab" aria-controls="produk" aria-selected="false">
                    <i class="fas fa-box me-2"></i>
                    Produk
                    @if($productNotifications->count() > 0)
                        <span class="notification-badge">{{ $productNotifications->count() }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pesanan-tab" data-bs-toggle="tab" data-bs-target="#pesanan" type="button" role="tab" aria-controls="pesanan" aria-selected="false">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Pesanan
                    @if($orderNotifications->count() > 0)
                        <span class="notification-badge">{{ $orderNotifications->count() }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="chat-tab" data-bs-toggle="tab" data-bs-target="#chat" type="button" role="tab" aria-controls="chat" aria-selected="false">
                    <i class="fas fa-comments me-2"></i>
                    Chat
                    @if($chatNotifications->count() > 0)
                        <span class="notification-badge">{{ $chatNotifications->count() }}</span>
                    @endif
                </button>
            </li>
        </ul>
    </div>

    {{-- Tab Contents --}}
    <div class="tab-content" id="notifTabContent">
        {{-- Tab Semua --}}
        <div class="tab-pane fade show active" id="semua" role="tabpanel" aria-labelledby="semua-tab">
            @if($allNotifications->count() > 0)
                <div class="notifications-list">
                    @foreach($allNotifications as $notification)
                        <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }} fade-in" 
                             data-notif-id="{{ $notification->id }}">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon {{ $notification->type }}">
                                    <i class="fas fa-{{ $notification->type === 'produk' ? 'box' : ($notification->type === 'pesanan' ? 'shopping-cart' : 'comments') }}"></i>
                                </div>
                                <a href="{{ route('notifications.redirect', $notification->id) }}" 
                                   class="notification-content text-decoration-none text-dark flex-grow-1">
                                    <h6 class="notification-title-text">{{ $notification->title }}</h6>
                                    <p class="notification-message">{{ $notification->message }}</p>
                                    <div class="notification-meta">
                                        <span class="notification-type">
                                            {{ $notification->type }}
                                        </span>
                                        <span class="notification-time">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if(!$notification->is_read)
                                            <span class="notification-badge-new">
                                                <i class="fas fa-circle me-1"></i>
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <div class="notification-actions">
                                    @if(!$notification->is_read)
                                        <button class="btn btn-mark-read mark-read-btn">
                                            <i class="fas fa-check me-1"></i>
                                            Tandai Dibaca
                                        </button>
                                    @endif
                                    <button class="btn btn-delete delete-notif-btn" data-id="{{ $notification->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <h5>Belum ada notifikasi</h5>
                    <p>Notifikasi baru akan muncul di sini ketika ada aktivitas terbaru</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="{{ route('product.index') }}" class="btn btn-primary-custom me-md-2">
                            <i class="fas fa-shopping-bag me-2"></i>Jelajahi Produk
                        </a>
                        <a href="{{ route('user.profile') }}?tab=pesanan" class="btn btn-outline-custom">
                            <i class="fas fa-list me-2"></i>Lihat Pesanan
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Tab Produk --}}
        <div class="tab-pane fade" id="produk" role="tabpanel" aria-labelledby="produk-tab">
            @if($productNotifications->count() > 0)
                <div class="notifications-list">
                    @foreach($productNotifications as $notification)
                        <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }} fade-in" 
                             data-notif-id="{{ $notification->id }}">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon produk">
                                    <i class="fas fa-box"></i>
                                </div>
                                <a href="{{ route('notifications.redirect', $notification->id) }}" 
                                   class="notification-content text-decoration-none text-dark flex-grow-1">
                                    <h6 class="notification-title-text">{{ $notification->title }}</h6>
                                    <p class="notification-message">{{ $notification->message }}</p>
                                    <div class="notification-meta">
                                        <span class="notification-type">Produk</span>
                                        <span class="notification-time">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if(!$notification->is_read)
                                            <span class="notification-badge-new">
                                                <i class="fas fa-circle me-1"></i>
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <div class="notification-actions">
                                    @if(!$notification->is_read)
                                        <button class="btn btn-mark-read mark-read-btn">
                                            <i class="fas fa-check me-1"></i>
                                            Tandai Dibaca
                                        </button>
                                    @endif
                                    <button class="btn btn-delete delete-notif-btn" data-id="{{ $notification->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h5>Belum ada notifikasi produk</h5>
                    <p>Notifikasi tentang produk baru akan muncul di sini</p>
                    <a href="{{ route('product.index') }}" class="btn btn-primary-custom">
                        <i class="fas fa-shopping-bag me-2"></i>Jelajahi Produk
                    </a>
                </div>
            @endif
        </div>

        {{-- Tab Pesanan --}}
        <div class="tab-pane fade" id="pesanan" role="tabpanel" aria-labelledby="pesanan-tab">
            @if($orderNotifications->count() > 0)
                <div class="notifications-list">
                    @foreach($orderNotifications as $notification)
                        <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }} fade-in" 
                             data-notif-id="{{ $notification->id }}">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon pesanan">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="{{ route('notifications.redirect', $notification->id) }}" 
                                   class="notification-content text-decoration-none text-dark flex-grow-1">
                                    <h6 class="notification-title-text">{{ $notification->title }}</h6>
                                    <p class="notification-message">{{ $notification->message }}</p>
                                    <div class="notification-meta">
                                        <span class="notification-type">Pesanan</span>
                                        <span class="notification-time">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if(!$notification->is_read)
                                            <span class="notification-badge-new">
                                                <i class="fas fa-circle me-1"></i>
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <div class="notification-actions">
                                    @if(!$notification->is_read)
                                        <button class="btn btn-mark-read mark-read-btn">
                                            <i class="fas fa-check me-1"></i>
                                            Tandai Dibaca
                                        </button>
                                    @endif
                                    <button class="btn btn-delete delete-notif-btn" data-id="{{ $notification->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h5>Belum ada notifikasi pesanan</h5>
                    <p>Notifikasi tentang status pesanan akan muncul di sini</p>
                    <a href="{{ route('user.profile') }}?tab=pesanan" class="btn btn-primary-custom">
                        <i class="fas fa-list me-2"></i>Lihat Riwayat Pesanan
                    </a>
                </div>
            @endif
        </div>

        {{-- Tab Chat --}}
        <div class="tab-pane fade" id="chat" role="tabpanel" aria-labelledby="chat-tab">
            @if($chatNotifications->count() > 0)
                <div class="notifications-list">
                    @foreach($chatNotifications as $notification)
                        <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }} fade-in" 
                             data-notif-id="{{ $notification->id }}">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon chat">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <a href="{{ route('notifications.redirect', $notification->id) }}" 
                                   class="notification-content text-decoration-none text-dark flex-grow-1">
                                    <h6 class="notification-title-text">{{ $notification->title }}</h6>
                                    <p class="notification-message">{{ $notification->message }}</p>
                                    <div class="notification-meta">
                                        <span class="notification-type">Chat</span>
                                        <span class="notification-time">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                        @if(!$notification->is_read)
                                            <span class="notification-badge-new">
                                                <i class="fas fa-circle me-1"></i>
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <div class="notification-actions">
                                    @if(!$notification->is_read)
                                        <button class="btn btn-mark-read mark-read-btn">
                                            <i class="fas fa-check me-1"></i>
                                            Tandai Dibaca
                                        </button>
                                    @endif
                                    <button class="btn btn-delete delete-notif-btn" data-id="{{ $notification->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-comment-slash"></i>
                    </div>
                    <h5>Belum ada notifikasi chat</h5>
                    <p>Notifikasi tentang pesan chat akan muncul di sini</p>
                    <a href="{{ route('chat.room.list') }}" class="btn btn-primary-custom">
                        <i class="fas fa-comments me-2"></i>Buka Chat
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure "Semua" tab is active by default
    const semuaTab = document.getElementById('semua-tab');
    const semuaContent = document.getElementById('semua');
    
    if (semuaTab && semuaContent) {
        semuaTab.classList.add('active');
        semuaContent.classList.add('show', 'active');
    }

    // Mark as read button
    document.querySelectorAll('.mark-read-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const notifItem = this.closest('[data-notif-id]');
            const notifId = notifItem.dataset.notifId;
            
            markAsRead(notifId, notifItem);
        });
    });

    // Delete notification button
    document.querySelectorAll('.delete-notif-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const notifId = this.dataset.id;
            const notifItem = this.closest('[data-notif-id]');
            
            deleteNotification(notifId, notifItem);
        });
    });

    // Mark all as read
    document.getElementById('mark-all-read').addEventListener('click', function() {
        if (confirm('Tandai semua notifikasi sebagai sudah dibaca?')) {
            markAllAsRead();
        }
    });

    // Clear all notifications
    document.getElementById('clear-all').addEventListener('click', function() {
        if (confirm('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan.')) {
            clearAllNotifications();
        }
    });

    function markAsRead(notifId, notifElement) {
        const button = notifElement.querySelector('.mark-read-btn');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';
        }

        fetch(`/notifications/${notifId}/mark-read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                notifElement.classList.remove('unread');
                if (button) button.remove();
                
                // Remove new indicator
                const newIndicator = notifElement.querySelector('.notification-badge-new');
                if (newIndicator) {
                    newIndicator.remove();
                }

                // Update counters
                updateNotificationCount(data.unread_count || 0);
                updateTabBadges();
                
                showToast('Notifikasi ditandai sebagai dibaca', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-check me-1"></i>Tandai Dibaca';
            }
            showToast('Gagal menandai notifikasi', 'error');
        });
    }

    function deleteNotification(notifId, notifElement) {
        if (!confirm('Hapus notifikasi ini?')) return;

        fetch(`/notifications/${notifId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add fade out animation
                notifElement.style.opacity = '0';
                notifElement.style.transform = 'translateX(-100px)';
                
                setTimeout(() => {
                    notifElement.remove();
                    
                    // Check if list is empty
                    const currentTab = document.querySelector('.tab-pane.active');
                    const notifications = currentTab.querySelectorAll('.notification-item');
                    
                    if (notifications.length === 0) {
                        showEmptyState(currentTab);
                    }

                    // Update counters
                    updateNotificationCount(data.unread_count || 0);
                    updateTabBadges();
                }, 300);

                showToast('Notifikasi berhasil dihapus', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal menghapus notifikasi', 'error');
        });
    }

    function markAllAsRead() {
        const button = document.getElementById('mark-all-read');
        const originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';

        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update all notifications UI
                document.querySelectorAll('.notification-item.unread').forEach(item => {
                    item.classList.remove('unread');
                    const markReadBtn = item.querySelector('.mark-read-btn');
                    if (markReadBtn) markReadBtn.remove();
                    
                    const newIndicator = item.querySelector('.notification-badge-new');
                    if (newIndicator) newIndicator.remove();
                });

                updateNotificationCount(0);
                updateTabBadges();
                showToast('Semua notifikasi telah ditandai sebagai dibaca', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal menandai semua notifikasi', 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
    }

    function clearAllNotifications() {
        const button = document.getElementById('clear-all');
        const originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';

        fetch('/notifications', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove all notifications
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(-100px)';
                    setTimeout(() => item.remove(), 300);
                });

                // Show empty state for all tabs
                document.querySelectorAll('.tab-pane').forEach(tab => {
                    showEmptyState(tab);
                });

                updateNotificationCount(0);
                updateTabBadges();
                showToast('Semua notifikasi berhasil dihapus', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal menghapus semua notifikasi', 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
    }

    function updateNotificationCount(count) {
        // Update navbar badge
        const navbarBadges = document.querySelectorAll('.notification-badge');
        navbarBadges.forEach(badge => {
            if (count > 0) {
                badge.textContent = count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        });

        // Update page title badge
        document.title = count > 0 ? `(${count}) Notifikasi - Poppy Suhaimi Craft` : 'Notifikasi - Poppy Suhaimi Craft';
    }

    function updateTabBadges() {
        // This would update the badge counts in tabs
        // You can implement this based on your needs
    }

    function showEmptyState(tabElement) {
        const type = tabElement.id;
        const emptyStates = {
            'semua': {
                icon: 'bell-slash',
                title: 'Belum ada notifikasi',
                message: 'Notifikasi baru akan muncul di sini ketika ada aktivitas terbaru',
                buttons: `
                    <a href="{{ route('product.index') }}" class="btn btn-primary-custom me-md-2">
                        <i class="fas fa-shopping-bag me-2"></i>Jelajahi Produk
                    </a>
                    <a href="{{ route('user.profile') }}?tab=pesanan" class="btn btn-outline-custom">
                        <i class="fas fa-list me-2"></i>Lihat Pesanan
                    </a>
                `
            },
            'produk': {
                icon: 'box-open',
                title: 'Belum ada notifikasi produk',
                message: 'Notifikasi tentang produk baru akan muncul di sini',
                buttons: `
                    <a href="{{ route('product.index') }}" class="btn btn-primary-custom">
                        <i class="fas fa-shopping-bag me-2"></i>Jelajahi Produk
                    </a>
                `
            },
            'pesanan': {
                icon: 'shopping-bag',
                title: 'Belum ada notifikasi pesanan',
                message: 'Notifikasi tentang status pesanan akan muncul di sini',
                buttons: `
                    <a href="{{ route('user.profile') }}?tab=pesanan" class="btn btn-primary-custom">
                        <i class="fas fa-list me-2"></i>Lihat Riwayat Pesanan
                    </a>
                `
            },
            'chat': {
                icon: 'comment-slash',
                title: 'Belum ada notifikasi chat',
                message: 'Notifikasi tentang pesan chat akan muncul di sini',
                buttons: `
                    <a href="{{ route('chat.room.list') }}" class="btn btn-primary-custom">
                        <i class="fas fa-comments me-2"></i>Buka Chat
                    </a>
                `
            }
        };

        const emptyState = emptyStates[type];
        if (emptyState) {
            tabElement.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-${emptyState.icon}"></i>
                    </div>
                    <h5>${emptyState.title}</h5>
                    <p>${emptyState.message}</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        ${emptyState.buttons}
                    </div>
                </div>
            `;
        }
    }

    function showToast(message, type = 'info') {
        // Simple toast implementation
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Auto update notification count every 30 seconds
    setInterval(() => {
        fetch('{{ route("notifications.unreadCount") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateNotificationCount(data.count);
                }
            })
            .catch(error => console.error('Error updating notification count:', error));
    }, 30000);
});
</script>
@endsection