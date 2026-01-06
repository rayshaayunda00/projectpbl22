@extends('layouts.admin')

@section('title', 'Detail Customer - ' . $customer->name)

@section('styles')
<style>
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 20px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        transition: all 0.3s ease;
    }

    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
    }

    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        text-align: center;
        margin-bottom: 15px;
        min-height: 140px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.5rem;
        color: white;
    }

    .stats-number {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 5px;
        background: linear-gradient(135deg, #1f2937, #374151);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stats-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-section {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
    }

    .section-header {
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .section-title {
        font-weight: 700;
        color: #1f2937;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 15px;
    }

    .info-item {
        background: #f8fafc;
        padding: 15px;
        border-radius: 10px;
        border-left: 3px solid #667eea;
    }

    .info-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        color: #1f2937;
        font-size: 1rem;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-custom {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 120px;
        justify-content: center;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .table-custom {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.4;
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

    /* Style untuk foto profil di ulasan */
    .review-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
    }

    .rating-stars {
        color: #fbbf24;
    }
    
    /* ========== NOTIFICATION STYLES ========== */
    
    /* Profile Notification Badge */
    .profile-notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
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
        animation: profilePulse 2s infinite;
    }
    
    @keyframes profilePulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    /* Profile Toast Notifications */
    .profile-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 320px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-left: 5px solid #10b981;
        padding: 18px 22px;
        z-index: 1060;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transform: translateX(120%);
        transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .profile-toast.show {
        transform: translateX(0);
    }
    
    .profile-toast.success {
        border-left-color: #10b981;
    }
    
    .profile-toast.error {
        border-left-color: #ef4444;
    }
    
    .profile-toast.warning {
        border-left-color: #f59e0b;
    }
    
    .profile-toast.info {
        border-left-color: #3b82f6;
    }
    
    .profile-toast-icon {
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
    
    .profile-toast-success { background: linear-gradient(135deg, #10b981, #34d399); }
    .profile-toast-error { background: linear-gradient(135deg, #ef4444, #f87171); }
    .profile-toast-warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .profile-toast-info { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
    
    .profile-toast-content {
        flex: 1;
    }
    
    .profile-toast-title {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 6px;
        font-size: 1rem;
    }
    
    .profile-toast-message {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .profile-toast-close {
        background: none;
        border: none;
        color: #94a3b8;
        font-size: 1.3rem;
        cursor: pointer;
        padding: 0;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
    }
    
    .profile-toast-close:hover {
        color: #ef4444;
    }
    
    /* Profile Update Notifications */
    .update-notification {
        background: linear-gradient(135deg, #fff7ed, #fed7aa);
        border: 2px solid #f97316;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: fadeInUp 0.5s ease;
    }
    
    .update-notification.success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border-color: #10b981;
    }
    
    .update-notification.error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border-color: #ef4444;
    }
    
    .update-notification.info {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        border-color: #3b82f6;
    }
    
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
    
    /* Profile Stats Badges */
    .profile-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-left: 8px;
    }
    
    .profile-badge.success {
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
    }
    
    .profile-badge.warning {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: white;
    }
    
    .profile-badge.info {
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
    }
    
    /* ========== RESPONSIVE STYLES ========== */
    
    /* ========== TABLET (max-width: 991px) ========== */
    @media (max-width: 991px) {
        .profile-avatar {
            width: 110px;
            height: 110px;
        }
        
        .stats-card {
            padding: 18px;
            min-height: 130px;
        }
        
        .stats-icon {
            width: 48px;
            height: 48px;
            font-size: 1.4rem;
            margin-bottom: 12px;
        }
        
        .stats-number {
            font-size: 1.7rem;
        }
        
        .stats-label {
            font-size: 0.8rem;
        }
        
        .info-section {
            padding: 22px;
        }
        
        .info-item {
            padding: 14px;
        }
        
        .info-label {
            font-size: 0.8rem;
        }
        
        .info-value {
            font-size: 0.95rem;
        }
        
        /* Profile Toast Tablet */
        .profile-toast {
            min-width: 300px;
            padding: 16px 20px;
            top: 15px;
            right: 15px;
        }
        
        .profile-toast-icon {
            width: 38px;
            height: 38px;
            font-size: 1rem;
        }
        
        .profile-toast-title {
            font-size: 0.95rem;
        }
        
        .profile-toast-message {
            font-size: 0.85rem;
        }
        
        .update-notification {
            padding: 14px 18px;
        }
    }
    
    /* ========== MOBILE (max-width: 768px) ========== */
    @media (max-width: 768px) {
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-width: 3px;
        }
        
        .stats-card {
            padding: 16px;
            min-height: 120px;
            margin-bottom: 12px;
        }
        
        .stats-icon {
            width: 45px;
            height: 45px;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        
        .stats-number {
            font-size: 1.6rem;
        }
        
        .stats-label {
            font-size: 0.75rem;
        }
        
        .info-section {
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        
        .section-header {
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        
        .section-title {
            font-size: 1.1rem;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .info-item {
            padding: 12px;
        }
        
        .info-label {
            font-size: 0.75rem;
        }
        
        .info-value {
            font-size: 0.9rem;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 8px;
        }
        
        .btn-custom {
            width: 100%;
            padding: 12px 16px;
            font-size: 0.85rem;
            min-width: auto;
        }
        
        /* Disable hover effects on mobile */
        .profile-avatar:hover {
            transform: none;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }
        
        .stats-card:hover {
            transform: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .btn-custom:hover {
            transform: none;
            box-shadow: none;
        }
        
        /* Profile Toast Mobile */
        .profile-toast {
            min-width: 280px;
            padding: 14px 18px;
            top: 12px;
            right: 12px;
        }
        
        .profile-toast-icon {
            width: 36px;
            height: 36px;
            font-size: 0.95rem;
        }
        
        .profile-toast-title {
            font-size: 0.9rem;
        }
        
        .profile-toast-message {
            font-size: 0.8rem;
        }
        
        .profile-toast-close {
            font-size: 1.1rem;
            width: 24px;
            height: 24px;
        }
        
        /* Update Notification Mobile */
        .update-notification {
            padding: 12px 16px;
            margin-bottom: 16px;
            border-width: 1px;
        }
        
        .review-avatar {
            width: 45px;
            height: 45px;
        }
        
        /* Profile Badge Mobile */
        .profile-badge {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
        
        /* Profile Notification Badge Mobile */
        .profile-notification-badge {
            min-width: 18px;
            height: 18px;
            font-size: 0.65rem;
            top: -4px;
            right: -4px;
        }
    }
    
    /* ========== SMALL MOBILE (max-width: 576px) ========== */
    @media (max-width: 576px) {
        .profile-avatar {
            width: 90px;
            height: 90px;
            border-radius: 15px;
            border-width: 2px;
        }
        
        .stats-card {
            padding: 14px;
            min-height: 110px;
            border-radius: 12px;
        }
        
        .stats-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            margin-bottom: 8px;
            border-radius: 10px;
        }
        
        .stats-number {
            font-size: 1.4rem;
        }
        
        .stats-label {
            font-size: 0.7rem;
        }
        
        .info-section {
            padding: 18px;
            border-radius: 10px;
        }
        
        .section-title {
            font-size: 1rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
        
        .info-item {
            padding: 10px;
            border-radius: 8px;
        }
        
        .info-label {
            font-size: 0.7rem;
        }
        
        .info-value {
            font-size: 0.85rem;
        }
        
        .btn-custom {
            padding: 10px 14px;
            font-size: 0.8rem;
        }
        
        /* Profile Toast Small Mobile */
        .profile-toast {
            min-width: calc(100% - 24px);
            padding: 12px 16px;
            top: 10px;
            right: 12px;
            left: 12px;
        }
        
        .profile-toast-icon {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
        
        .profile-toast-title {
            font-size: 0.85rem;
        }
        
        .profile-toast-message {
            font-size: 0.75rem;
        }
        
        .update-notification {
            padding: 10px 14px;
            margin-bottom: 14px;
        }
        
        .review-avatar {
            width: 40px;
            height: 40px;
        }
        
        .profile-badge {
            padding: 3px 8px;
            font-size: 0.65rem;
            margin-left: 4px;
        }
        
        .empty-state {
            padding: 30px 15px;
        }
        
        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
    }
    
    /* ========== EXTRA SMALL MOBILE (max-width: 480px) ========== */
    @media (max-width: 480px) {
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 12px;
        }
        
        .stats-card {
            padding: 12px;
            min-height: 100px;
            margin-bottom: 10px;
        }
        
        .stats-icon {
            width: 36px;
            height: 36px;
            font-size: 1.1rem;
            margin-bottom: 6px;
            border-radius: 8px;
        }
        
        .stats-number {
            font-size: 1.3rem;
        }
        
        .stats-label {
            font-size: 0.65rem;
        }
        
        .info-section {
            padding: 16px;
            margin-bottom: 12px;
        }
        
        .section-header {
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        
        .info-item {
            padding: 8px;
        }
        
        .btn-custom {
            padding: 8px 12px;
            font-size: 0.75rem;
            border-radius: 8px;
        }
        
        .profile-toast {
            padding: 10px 14px;
            border-radius: 10px;
        }
        
        .profile-toast-icon {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }
        
        .update-notification {
            padding: 8px 12px;
            margin-bottom: 12px;
        }
        
        .review-avatar {
            width: 36px;
            height: 36px;
        }
        
        .profile-notification-badge {
            min-width: 16px;
            height: 16px;
            font-size: 0.6rem;
        }
    }
    
    /* ========== VERY SMALL MOBILE (max-width: 360px) ========== */
    @media (max-width: 360px) {
        .profile-avatar {
            width: 70px;
            height: 70px;
        }
        
        .stats-card {
            padding: 10px;
            min-height: 90px;
        }
        
        .stats-icon {
            width: 32px;
            height: 32px;
            font-size: 1rem;
        }
        
        .stats-number {
            font-size: 1.2rem;
        }
        
        .stats-label {
            font-size: 0.6rem;
        }
        
        .btn-custom {
            padding: 6px 10px;
            font-size: 0.7rem;
        }
        
        .profile-toast {
            padding: 8px 12px;
        }
        
        .profile-toast-icon {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }
    }
    
    /* ========== DESKTOP STYLES (tidak berubah) ========== */
    @media (min-width: 992px) {
        /* Tidak ada perubahan pada desktop */
        .info-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        
        .action-buttons {
            flex-direction: row;
            justify-content: center;
        }
        
        .btn-custom {
            width: auto;
        }
        
        .profile-toast {
            min-width: 320px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-2 fw-bold text-dark">Detail Customer</h4>
                    <p class="text-muted mb-0">Informasi lengkap customer {{ $customer->name }}</p>
                </div>
                <div>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Kiri -->
        <div class="col-xl-4 col-lg-5">
            <!-- Profile Card -->
            <div class="info-section text-center">
                <!-- PERBAIKAN: Menggunakan pemanggilan foto seperti di modal review -->
                <img src="{{ $customer->photo ? asset('uploads/profile/' . $customer->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&background=667eea&color=fff&size=200' }}" 
                     class="profile-avatar mb-3" 
                     alt="{{ $customer->name }}"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=667eea&color=fff&size=200'">
                
                <h5 class="fw-bold text-dark mb-2">{{ $customer->name }}</h5>
                <p class="text-muted mb-3">{{ $customer->email }}</p>
                
                <div class="mb-4">
                    @if($customer->is_active)
                        <span class="badge bg-success py-2 px-3">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                            AKTIF
                        </span>
                    @else
                        <span class="badge bg-danger py-2 px-3">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                            NONAKTIF
                        </span>
                    @endif
                </div>

                <!-- Action Buttons dengan Modal Konfirmasi -->
                <div class="action-buttons">
                    <!-- Toggle Status Button dengan Modal -->
                    <button type="button" 
                            class="btn-custom {{ $customer->is_active ? 'btn-warning' : 'btn-success' }}"
                            data-bs-toggle="modal" 
                            data-bs-target="#toggleStatusModal">
                        <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }}"></i>
                        {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    
                    <!-- Delete Button dengan Modal -->
                    <button type="button" 
                            class="btn-custom btn-danger"
                            data-bs-toggle="modal" 
                            data-bs-target="#deleteModal">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stats-number">{{ $stats['total_orders'] }}</div>
                <div class="stats-label">Total Transaksi</div>
            </div>

            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-number">{{ $stats['completed_orders'] }}</div>
                <div class="stats-label">Transaksi Selesai</div>
            </div>

            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stats-number">Rp {{ number_format($stats['total_spent'],0,',','.') }}</div>
                <div class="stats-label">Total Pengeluaran</div>
            </div>

            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stats-number">{{ number_format($stats['avg_rating'],1) }}/5</div>
                <div class="stats-label">Rating Rata-rata</div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="col-xl-8 col-lg-7">
            <!-- Informasi Pribadi -->
            <div class="info-section">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-user text-primary"></i>
                        Informasi Pribadi
                    </h5>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $customer->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $customer->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status Akun</div>
                        <div class="info-value">
                            @if($customer->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Bergabung</div>
                        <div class="info-value">{{ $customer->created_at->format('d F Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Informasi Kontak -->
            <div class="info-section">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-address-book text-primary"></i>
                        Informasi Kontak
                    </h5>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value">{{ $customer->phone ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Alamat</div>
                        <div class="info-value">{{ $customer->address ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Login Terakhir</div>
                        <div class="info-value">
                            @if($customer->last_login_at)
                                <span class="text-success">
                                    {{ $customer->last_login_at->format('d F Y H:i') }}
                                </span>
                            @else
                                <span class="text-muted">Belum pernah login</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Total Transaksi</div>
                        <div class="info-value">
                            <span class="badge bg-primary">
                                {{ $stats['total_orders'] }} transaksi
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="info-section">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-shopping-cart text-primary"></i>
                        Riwayat Transaksi
                    </h5>
                </div>
                @if($customer->orders->count() > 0)
                    <div class="table-custom">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->orders as $order)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td class="fw-bold text-primary">#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="fw-semibold">Rp {{ number_format($order->total,0,',','.') }}</td>
                                    <td>
                                        @if($order->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($order->status == 'dibatalkan')
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @else
                                            <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <h6 class="fw-semibold mt-3">Belum ada transaksi</h6>
                        <p class="mb-0">Customer ini belum melakukan transaksi apapun</p>
                    </div>
                @endif
            </div>

            <!-- Ulasan & Rating -->
            <div class="info-section">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-star text-primary"></i>
                        Ulasan & Rating
                    </h5>
                </div>
                @if($customer->reviews->count() > 0)
                    @foreach($customer->reviews as $review)
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <!-- PERBAIKAN: Menggunakan pemanggilan foto seperti di modal review -->
                                <div class="me-3">
                                    <img src="{{ $review->user->photo ? asset('uploads/profile/' . $review->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($review->user->name) . '&background=8B0000&color=fff&size=100' }}" 
                                         class="review-avatar" 
                                         alt="{{ $review->user->name }}"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=8B0000&color=fff&size=100'">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="card-title mb-1 text-dark">{{ $review->user->name }}</h6>
                                            <p class="text-muted mb-1 small">{{ $review->product->nama_produk ?? 'Produk tidak ditemukan' }}</p>
                                        </div>
                                        <div class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $review->rating ? '' : '-half-alt' }}"></i>
                                            @endfor
                                            <span class="text-dark ms-1">({{ $review->rating }}/5)</span>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted mb-2">
                                        <small>{{ $review->created_at->format('d F Y') }}</small>
                                    </p>
                                    <p class="card-text mb-0">{{ $review->review_text ?? 'Tidak ada ulasan teks' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="fas fa-star"></i>
                        <h6 class="fw-semibold mt-3">Belum ada ulasan</h6>
                        <p class="mb-0">Customer ini belum memberikan ulasan apapun</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Toggle Status -->
<div class="modal fade confirmation-modal" id="toggleStatusModal" tabindex="-1">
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

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade confirmation-modal" id="deleteModal" tabindex="-1">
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
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Loading state untuk tombol aksi
        const actionButtons = document.querySelectorAll('.btn-custom');
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.type === 'submit') {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                    }, 3000);
                }
            });
        });

        // Auto-hide alerts
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
@endsection