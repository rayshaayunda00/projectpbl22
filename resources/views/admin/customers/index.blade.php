@extends('layouts.admin')

@section('title', 'Manajemen Customer')

@section('styles')
<style>
    .customer-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .customer-avatar:hover {
        border-color: #667eea;
        transform: scale(1.05);
    }
    
    .stats-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        min-height: 140px;
        position: relative;
        overflow: hidden;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .stats-icon.bg-primary { background: linear-gradient(135deg, #667eea, #764ba2) !important; }
    .stats-icon.bg-success { background: linear-gradient(135deg, #10b981, #34d399) !important; }
    .stats-icon.bg-warning { background: linear-gradient(135deg, #f59e0b, #fbbf24) !important; }
    .stats-icon.bg-info { background: linear-gradient(135deg, #3b82f6, #60a5fa) !important; }
    
    .stats-number {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #1f2937, #374151);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .stats-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-modern {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    .table-modern th {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        font-weight: 700;
        color: #374151;
        padding: 16px 20px;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-modern td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
    }
    
    .table-modern tbody tr {
        transition: all 0.3s ease;
    }
    
    .table-modern tbody tr:hover {
        background: #f8fafc;
        transform: translateX(5px);
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 80px;
        justify-content: center;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-action.btn-info { background: #0dcaf0 !important; color: white !important; }
    .btn-action.btn-warning { background: #ffc107 !important; color: black !important; }
    .btn-action.btn-success { background: #198754 !important; color: white !important; }
    .btn-action.btn-danger { background: #dc3545 !important; color: white !important; }
    
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
    }
    
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.4;
    }
    
    /* Custom Pagination Styling */
    .pagination-container {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 15px 25px;
        border-top: 1px solid #e9ecef;
    }
    
    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }
    
    .pagination-custom .page-item {
        margin: 0;
    }
    
    .pagination-custom .page-link {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px 14px;
        font-weight: 600;
        color: #495057;
        background: white;
        transition: all 0.2s ease;
        min-width: 42px;
        text-align: center;
    }
    
    .pagination-custom .page-link:hover {
        background: #f8f9fa;
        border-color: #667eea;
        color: #667eea;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(102, 126, 234, 0.2);
    }
    
    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-color: #667eea;
        color: white;
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }
    
    .pagination-custom .page-item.disabled .page-link {
        color: #adb5bd;
        background: #f8f9fa;
        border-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .pagination-custom .page-link .fa-chevron-left,
    .pagination-custom .page-link .fa-chevron-right {
        font-size: 0.8rem;
    }
    
    .pagination-info {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
        margin-right: 20px;
    }
    
    /* Custom Modal untuk Konfirmasi */
    .confirmation-modal .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }

    .confirmation-modal .modal-header {
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .confirmation-modal .modal-footer {
        border-top: 1px solid #f1f5f9;
    }

    /* Mobile Card View */
    .mobile-card {
        display: none;
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
    }

    .mobile-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
    }

    .mobile-card-body {
        margin-bottom: 15px;
    }

    .mobile-card-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f8fafc;
    }

    .mobile-card-label {
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
    }

    .mobile-card-value {
        font-weight: 500;
        color: #1f2937;
        text-align: right;
    }
    
    /* ========== NOTIFICATION STYLES ========== */
    
    /* Notification Badge */
    .notification-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-size: 0.7rem;
        min-width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        z-index: 10;
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.3);
        animation: notificationPulse 2s infinite;
    }
    
    @keyframes notificationPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    /* Notification Dropdown */
    .notification-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        width: 350px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border: 1px solid #f1f5f9;
        z-index: 1050;
        display: none;
        max-height: 450px;
        overflow-y: auto;
    }
    
    .notification-header {
        padding: 18px 24px;
        border-bottom: 2px solid #f1f5f9;
        font-weight: 700;
        color: #374151;
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        border-radius: 12px 12px 0 0;
        font-size: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .notification-item {
        padding: 16px 24px;
        border-bottom: 1px solid #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    
    .notification-item:hover {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }
    
    .notification-item.unread {
        background: linear-gradient(135deg, #fff5f5, #fee2e2);
        border-left: 4px solid #ef4444;
    }
    
    .notification-item.unread:hover {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
    }
    
    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: white;
        flex-shrink: 0;
    }
    
    .notification-icon.info { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
    .notification-icon.success { background: linear-gradient(135deg, #10b981, #34d399); }
    .notification-icon.warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .notification-icon.danger { background: linear-gradient(135deg, #ef4444, #f87171); }
    
    .notification-content {
        flex: 1;
    }
    
    .notification-title {
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
        font-size: 0.95rem;
    }
    
    .notification-message {
        color: #64748b;
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 6px;
    }
    
    .notification-time {
        color: #94a3b8;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .notification-footer {
        padding: 16px 24px;
        text-align: center;
        border-top: 2px solid #f1f5f9;
        background: #f8fafc;
        border-radius: 0 0 12px 12px;
    }
    
    .mark-all-read {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .mark-all-read:hover {
        color: #1d4ed8;
        text-decoration: underline;
        transform: translateX(2px);
    }
    
    /* Toast Notification */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 300px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-left: 5px solid #10b981;
        padding: 16px 20px;
        z-index: 1060;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transform: translateX(120%);
        transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .toast-notification.show {
        transform: translateX(0);
    }
    
    .toast-notification.success {
        border-left-color: #10b981;
    }
    
    .toast-notification.error {
        border-left-color: #ef4444;
    }
    
    .toast-notification.warning {
        border-left-color: #f59e0b;
    }
    
    .toast-notification.info {
        border-left-color: #3b82f6;
    }
    
    .toast-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
    }
    
    .toast-success { background: linear-gradient(135deg, #10b981, #34d399); }
    .toast-error { background: linear-gradient(135deg, #ef4444, #f87171); }
    .toast-warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .toast-info { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
    
    .toast-content {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
        font-size: 0.95rem;
    }
    
    .toast-message {
        color: #64748b;
        font-size: 0.85rem;
        line-height: 1.4;
    }
    
    .toast-close {
        background: none;
        border: none;
        color: #94a3b8;
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
    }
    
    .toast-close:hover {
        color: #ef4444;
    }
    
    /* ========== RESPONSIVE STYLES ========== */
    
    /* ========== TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        .stats-card {
            margin-bottom: 20px;
            padding: 20px;
            min-height: 120px;
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }
        
        .stats-number {
            font-size: 1.8rem;
        }

        .filter-card {
            padding: 20px;
        }

        .table-modern th {
            font-size: 0.75rem;
            padding: 12px 10px;
        }

        .table-modern td {
            padding: 12px 10px;
            font-size: 0.85rem;
        }
        
        /* Notification Dropdown Tablet */
        .notification-dropdown {
            width: 320px;
            max-height: 400px;
        }
        
        .notification-header {
            padding: 16px 20px;
            font-size: 0.95rem;
        }
        
        .notification-item {
            padding: 14px 20px;
        }
        
        .notification-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
        
        /* Toast Tablet */
        .toast-notification {
            min-width: 280px;
            padding: 14px 18px;
        }
    }

    /* ========== MOBILE (max-width: 768px) ========== */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 10px;
        }

        .stats-card {
            padding: 15px;
            min-height: 100px;
        }
        
        .stats-icon {
            width: 45px;
            height: 45px;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        
        .stats-number {
            font-size: 1.6rem;
            margin-bottom: 5px;
        }

        .stats-label {
            font-size: 0.75rem;
        }

        .filter-card {
            padding: 15px;
        }

        .filter-card h6 {
            font-size: 0.9rem;
        }

        /* Hide table on mobile, show cards */
        .table-responsive {
            display: none !important;
        }

        .mobile-card {
            display: block;
        }

        .table-header {
            padding: 15px !important;
        }

        .table-header h5 {
            font-size: 1rem;
        }

        .action-buttons {
            flex-direction: row;
            gap: 5px;
        }
        
        .btn-action {
            padding: 6px 10px;
            font-size: 0.75rem;
            min-width: auto;
            flex: 1;
        }

        .btn-action span {
            display: none;
        }

        .customer-avatar {
            width: 50px;
            height: 50px;
        }

        /* Pagination responsive */
        .pagination-container {
            padding: 15px;
            flex-direction: column;
            gap: 15px;
        }

        .pagination-info {
            font-size: 0.8rem;
            margin-right: 0;
            margin-bottom: 10px;
            text-align: center;
        }

        .pagination-custom .page-link {
            padding: 6px 10px;
            min-width: 36px;
            font-size: 0.85rem;
        }

        /* Show ellipsis for pagination on mobile */
        .pagination-custom .page-item.ellipsis {
            display: inline-block;
            padding: 8px 5px;
            color: #6c757d;
            font-weight: 600;
        }
        
        /* Notification Dropdown Mobile */
        .notification-dropdown {
            position: fixed;
            top: 70px;
            right: 15px;
            left: auto;
            width: 300px;
            max-height: 350px;
        }
        
        .notification-header {
            padding: 14px 18px;
            font-size: 0.9rem;
        }
        
        .notification-item {
            padding: 12px 16px;
        }
        
        .notification-icon {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
        
        .notification-title {
            font-size: 0.9rem;
        }
        
        .notification-message {
            font-size: 0.8rem;
        }
        
        .notification-footer {
            padding: 14px 18px;
        }
        
        .mark-all-read {
            font-size: 0.85rem;
        }
        
        /* Toast Mobile */
        .toast-notification {
            min-width: 250px;
            padding: 12px 16px;
            top: 15px;
            right: 15px;
            left: 15px;
        }
        
        .toast-icon {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
        
        .toast-title {
            font-size: 0.9rem;
        }
        
        .toast-message {
            font-size: 0.8rem;
        }
    }

    /* ========== SMALL MOBILE (max-width: 576px) ========== */
    @media (max-width: 576px) {
        .stats-number {
            font-size: 1.4rem;
        }

        .stats-label {
            font-size: 0.7rem;
        }

        .modal-dialog {
            margin: 10px;
        }

        .confirmation-modal .modal-body {
            padding: 15px;
        }

        /* Show fewer page numbers on very small screens */
        .pagination-custom .page-item:not(.active):not(:first-child):not(:last-child):not(.ellipsis) {
            display: none;
        }
        
        .pagination-custom .page-item.ellipsis {
            display: inline-block !important;
        }
        
        /* Notification Dropdown Small Mobile */
        .notification-dropdown {
            width: 280px;
            max-height: 300px;
            right: 10px;
            top: 60px;
        }
        
        .notification-header {
            padding: 12px 16px;
            font-size: 0.85rem;
        }
        
        .notification-item {
            padding: 10px 14px;
        }
        
        .notification-icon {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
        }
        
        .notification-title {
            font-size: 0.85rem;
        }
        
        .notification-message {
            font-size: 0.75rem;
        }
        
        .notification-time {
            font-size: 0.7rem;
        }
        
        /* Toast Small Mobile */
        .toast-notification {
            min-width: calc(100% - 30px);
            padding: 10px 14px;
        }
        
        .toast-icon {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
        }
        
        /* Mobile Card Adjustments */
        .mobile-card {
            padding: 16px;
        }
        
        .mobile-card-header {
            margin-bottom: 12px;
            padding-bottom: 12px;
        }
        
        .mobile-card-row {
            padding: 6px 0;
        }
        
        .mobile-card-label {
            font-size: 0.8rem;
        }
        
        .mobile-card-value {
            font-size: 0.85rem;
        }
        
        /* Customer Avatar Mobile */
        .customer-avatar {
            width: 45px;
            height: 45px;
        }
        
        /* Notification Badge Mobile */
        .notification-badge {
            min-width: 18px;
            height: 18px;
            font-size: 0.65rem;
            top: -6px;
            right: -6px;
        }
    }
    
    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        .stats-card {
            padding: 12px;
            min-height: 90px;
        }
        
        .stats-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }
        
        .stats-number {
            font-size: 1.3rem;
        }
        
        .stats-label {
            font-size: 0.65rem;
        }
        
        .btn-action {
            padding: 5px 8px;
            font-size: 0.7rem;
        }
        
        /* Notification Dropdown Extra Small */
        .notification-dropdown {
            width: 260px;
            max-height: 280px;
            right: 8px;
        }
        
        .notification-item {
            padding: 8px 12px;
        }
        
        .notification-icon {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }
        
        .toast-notification {
            padding: 8px 12px;
        }
        
        .toast-icon {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }
        
        .mobile-card {
            padding: 14px;
        }
    }
    
    /* ========== DESKTOP STYLES (tidak berubah) ========== */
    @media (min-width: 992px) {
        /* Tidak ada perubahan pada desktop */
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-number">{{ $stats['total_customers'] ?? 0 }}</div>
                <div class="stats-label">Total Customer</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stats-number">{{ $stats['active_customers'] ?? 0 }}</div>
                <div class="stats-label">Customer Aktif</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stats-number">{{ $stats['new_today'] ?? 0 }}</div>
                <div class="stats-label">Baru Hari Ini</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stats-number">{{ $stats['with_transactions'] ?? 0 }}</div>
                <div class="stats-label">Pernah Transaksi</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filter-card">
                <h6 class="fw-semibold mb-3 text-dark">
                    <i class="fas fa-filter me-2 text-primary"></i>
                    Filter Pencarian
                </h6>
                <form method="GET" class="row g-3">
                    <div class="col-md-4 col-12">
                        <label class="form-label fw-semibold small text-muted">Cari Customer</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0" 
                                   placeholder="Nama, email, atau telepon..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 col-12">
                        <label class="form-label fw-semibold small text-muted">Status Akun</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 col-sm-6 col-12">
                        <label class="form-label fw-semibold small text-muted">Riwayat Transaksi</label>
                        <select name="has_transactions" class="form-select">
                            <option value="">Semua Customer</option>
                            <option value="1" {{ request('has_transactions') == '1' ? 'selected' : '' }}>Pernah Transaksi</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 col-12">
                        <label class="form-label fw-semibold small text-muted d-none d-md-block">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-modern">
                <div class="table-header bg-light px-4 py-3 border-bottom">
                    <h5 class="mb-0 fw-semibold text-dark">
                        <i class="fas fa-list me-2 text-primary"></i>
                        Daftar Customer
                    </h5>
                </div>
                
                <!-- Desktop Table View -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Customer</th>
                                <th>Kontak</th>
                                <th>Tanggal Daftar</th>
                                <th>Login Terakhir</th>
                                <th>Transaksi</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $customer->photo ? asset('uploads/profile/' . $customer->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&background=667eea&color=fff&size=100' }}" 
                                             class="customer-avatar me-3" 
                                             alt="{{ $customer->name }}"
                                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=667eea&color=fff&size=100'">
                                        <div>
                                            <h6 class="mb-1 fw-semibold text-dark">{{ $customer->name }}</h6>
                                            <small class="text-muted">ID: {{ $customer->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                
                                <td>
                                    <div>
                                        <div class="fw-medium text-dark">{{ $customer->email }}</div>
                                        <small class="text-muted">{{ $customer->phone ?? 'No telepon' }}</small>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="text-dark fw-medium">{{ $customer->created_at->format('d M Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $customer->created_at->format('H:i') }}</small>
                                </td>
                                
                                <td>
                                    @if($customer->last_login_at)
                                        <span class="text-success fw-medium">
                                            {{ $customer->last_login_at->diffForHumans() }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $customer->last_login_at->format('d M Y') }}</small>
                                    @else
                                        <span class="text-muted">Belum login</span>
                                    @endif
                                </td>
                                
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-shopping-bag me-1"></i>
                                        {{ $customer->orders_count }}
                                    </span>
                                </td>
                                
                                <td>
                                    @if($customer->is_active)
                                        <span class="badge bg-success rounded-pill py-2 px-3">
                                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-danger rounded-pill py-2 px-3">
                                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="text-center pe-4">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.customers.show', $customer) }}" 
                                           class="btn-action btn-info" 
                                           title="Lihat Detail Customer">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>
                                        
                                        <button type="button" 
                                                class="btn-action {{ $customer->is_active ? 'btn-warning' : 'btn-success' }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#toggleStatusModal{{ $customer->id }}"
                                                title="{{ $customer->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }}"></i>
                                            <span>{{ $customer->is_active ? 'Nonaktif' : 'Aktif' }}</span>
                                        </button>
                                        
                                        <button type="button" 
                                                class="btn-action btn-danger"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $customer->id }}"
                                                title="Hapus Customer">
                                            <i class="fas fa-trash"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <h5 class="fw-semibold mt-3">Tidak ada customer ditemukan</h5>
                                        <p class="mb-0">Coba ubah filter pencarian Anda</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                @forelse($customers as $customer)
                <div class="mobile-card">
                    <div class="mobile-card-header">
                        <img src="{{ $customer->photo ? asset('uploads/profile/' . $customer->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&background=667eea&color=fff&size=100' }}" 
                             class="customer-avatar me-3" 
                             alt="{{ $customer->name }}"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=667eea&color=fff&size=100'">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-dark">{{ $customer->name }}</h6>
                            <small class="text-muted">ID: {{ $customer->id }}</small>
                        </div>
                        @if($customer->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </div>

                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Email:</span>
                            <span class="mobile-card-value">{{ $customer->email }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Telepon:</span>
                            <span class="mobile-card-value">{{ $customer->phone ?? 'Tidak ada' }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Terdaftar:</span>
                            <span class="mobile-card-value">{{ $customer->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Login Terakhir:</span>
                            <span class="mobile-card-value">
                                @if($customer->last_login_at)
                                    {{ $customer->last_login_at->diffForHumans() }}
                                @else
                                    Belum login
                                @endif
                            </span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Transaksi:</span>
                            <span class="mobile-card-value">
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-shopping-bag me-1"></i>
                                    {{ $customer->orders_count }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('admin.customers.show', $customer) }}" 
                           class="btn-action btn-info">
                            <i class="fas fa-eye"></i>
                            <span>Detail</span>
                        </a>
                        
                        <button type="button" 
                                class="btn-action {{ $customer->is_active ? 'btn-warning' : 'btn-success' }}"
                                data-bs-toggle="modal" 
                                data-bs-target="#toggleStatusModal{{ $customer->id }}">
                            <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }}"></i>
                            <span>{{ $customer->is_active ? 'Nonaktif' : 'Aktif' }}</span>
                        </button>
                        
                        <button type="button" 
                                class="btn-action btn-danger"
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal{{ $customer->id }}">
                            <i class="fas fa-trash"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>

                <!-- Modals for each customer -->
                <div class="modal fade confirmation-modal" id="toggleStatusModal{{ $customer->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-white">
                                    <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }} me-2"></i>
                                    Konfirmasi {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Akun
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Apakah Anda yakin ingin <strong>{{ $customer->is_active ? 'menonaktifkan' : 'mengaktifkan' }}</strong> akun customer:</p>
                                <div class="alert alert-info">
                                    <strong>{{ $customer->name }}</strong><br>
                                    <small>{{ $customer->email }}</small>
                                </div>
                                <p class="text-muted small">Tindakan ini akan {{ $customer->is_active ? 'mencegah customer login ke sistem' : 'mengizinkan customer login kembali' }}.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Batal
                                </button>
                                <form action="{{ route('admin.customers.toggle-status-form', $customer) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $customer->is_active ? 'warning' : 'success' }}">
                                        <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }} me-2"></i>
                                        Ya, {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade confirmation-modal" id="deleteModal{{ $customer->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-white">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Konfirmasi Hapus Customer
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>PERINGATAN!</strong> Tindakan ini tidak dapat dibatalkan.
                                </div>
                                <p>Anda akan menghapus customer:</p>
                                <div class="alert alert-warning">
                                    <strong>{{ $customer->name }}</strong><br>
                                    <small>{{ $customer->email }}</small>
                                </div>
                                <p class="text-danger small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Semua data terkait (transaksi, ulasan, dll) juga akan dihapus.
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Batal
                                </button>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>
                                        Ya, Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="mobile-card text-center py-5">
                    <i class="fas fa-users text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                    <h6 class="fw-semibold mt-3 text-muted">Tidak ada customer ditemukan</h6>
                    <p class="small text-muted mb-0">Coba ubah filter pencarian Anda</p>
                </div>
                @endforelse

                <!-- Enhanced Pagination - DIPERBAIKI -->
                @if($customers->total() > 10)
                <div class="pagination-container">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="pagination-info">
                            Menampilkan <strong>{{ $customers->firstItem() ?? 0 }}</strong> - 
                            <strong>{{ $customers->lastItem() ?? 0 }}</strong> dari 
                            <strong>{{ $customers->total() }}</strong> customer
                        </div>
                        
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-custom">
                                {{-- Previous Page Link --}}
                                @if ($customers->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link" aria-hidden="true">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif
                                
                                {{-- Pagination Elements --}}
                                @php
                                    // Custom pagination logic to show limited page numbers
                                    $current = $customers->currentPage();
                                    $last = $customers->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                    
                                    // Always show page 1
                                    if ($start > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="' . $customers->url(1) . '">1</a></li>';
                                        if ($start > 2) {
                                            echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                        }
                                    }
                                    
                                    // Show page numbers
                                    for ($page = $start; $page <= $end; $page++) {
                                        if ($page == $current) {
                                            echo '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . $customers->url($page) . '">' . $page . '</a></li>';
                                        }
                                    }
                                    
                                    // Always show last page if needed
                                    if ($end < $last) {
                                        if ($end < $last - 1) {
                                            echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="' . $customers->url($last) . '">' . $last . '</a></li>';
                                    }
                                @endphp
                                
                                {{-- Next Page Link --}}
                                @if ($customers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $customers->nextPageUrl() }}" aria-label="Next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link" aria-hidden="true">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Loading state untuk tombol aksi
        const actionButtons = document.querySelectorAll('.btn-action');
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.type === 'submit') {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                    }, 3000);
                }
            });
        });

        // Auto-hide alerts setelah 5 detik
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (bootstrap.Alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });

        // Smooth scroll to top on pagination click
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }, 100);
            });
        });

        // Add animation to stats cards on page load
        const statsCards = document.querySelectorAll('.stats-card');
        statsCards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 50);
            }, index * 100);
        });

        // Mobile: Collapse filter on submit
        const filterForm = document.querySelector('.filter-card form');
        if (filterForm && window.innerWidth < 768) {
            filterForm.addEventListener('submit', function() {
                window.scrollTo({
                    top: document.querySelector('.table-modern').offsetTop - 20,
                    behavior: 'smooth'
                });
            });
        }

        // Add touch feedback for mobile buttons
        if ('ontouchstart' in window) {
            const touchButtons = document.querySelectorAll('.btn-action, .btn');
            touchButtons.forEach(btn => {
                btn.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.95)';
                });
                btn.addEventListener('touchend', function() {
                    this.style.transform = '';
                });
            });
        }

        // Handle modal backdrop on mobile
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('show.bs.modal', function() {
                document.body.style.paddingRight = '0px';
            });
        });

        // Preserve scroll position after form submission
        if (sessionStorage.getItem('scrollPosition')) {
            window.scrollTo(0, parseInt(sessionStorage.getItem('scrollPosition')));
            sessionStorage.removeItem('scrollPosition');
        }

        // Save scroll position before page unload
        window.addEventListener('beforeunload', function() {
            sessionStorage.setItem('scrollPosition', window.scrollY.toString());
        });

        // Enhanced search input with debounce
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                const searchButton = document.querySelector('button[type="submit"]');
                
                debounceTimer = setTimeout(() => {
                    if (this.value.length > 2 || this.value.length === 0) {
                        searchButton.classList.add('pulse');
                        setTimeout(() => {
                            searchButton.classList.remove('pulse');
                        }, 500);
                    }
                }, 500);
            });
        }
    });

    // Add pulse animation class
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .pulse {
            animation: pulse 0.5s ease;
        }
    `;
    document.head.appendChild(style);
</script>
@endsection