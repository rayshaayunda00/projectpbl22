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

    .password-change-page {
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 50px 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        border: none;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        margin: 0 auto;
    }

    .password-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .password-icon {
        font-size: 3rem;
        color: var(--maroon);
        margin-bottom: 15px;
    }

    .password-title {
        color: var(--maroon-dark);
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 1.8rem;
    }

    .password-subtitle {
        color: var(--gray-medium);
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }

    .form-control {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
        width: 100%;
    }

    .form-control:focus {
        border-color: var(--maroon);
        box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        outline: none;
    }

    .btn-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 14px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 10px;
        font-size: 1rem;
        cursor: pointer;
    }

    .btn-maroon:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3);
    }

    .btn-outline-maroon {
        border: 2px solid var(--maroon);
        color: var(--maroon);
        background: transparent;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 10px;
        text-decoration: none;
        display: block;
        text-align: center;
        font-size: 1rem;
        cursor: pointer;
    }

    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-2px);
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .alert-success {
        background: rgba(40, 167, 69, 0.1);
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-danger {
        background: rgba(220, 53, 69, 0.1);
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 5px;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE LAYOUT MOBILE - PERBAIKAN CENTERING ========== */
        .password-change-page {
            padding: 20px 15px !important;
            min-height: calc(100vh - 40px);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 0;
        }
        
        /* ========== PASSWORD CARD MOBILE - TETAP DI TENGAH ========== */
        .password-card {
            padding: 30px 25px !important;
            margin: 0 auto !important; /* Tetap auto untuk centering */
            border-radius: 16px !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            max-width: 100% !important;
            width: calc(100% - 30px) !important; /* Lebih responsif */
            position: relative;
            left: auto !important;
            right: auto !important;
        }
        
        /* ========== HEADER MOBILE ========== */
        .password-header {
            margin-bottom: 25px !important;
        }
        
        .password-icon {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .password-title {
            font-size: 1.5rem !important;
            margin-bottom: 8px;
        }
        
        .password-subtitle {
            font-size: 0.9rem !important;
            line-height: 1.4;
            padding: 0;
        }
        
        /* ========== FORM GROUP MOBILE ========== */
        .form-group {
            margin-bottom: 18px !important;
        }
        
        .form-label {
            font-size: 0.9rem !important;
            margin-bottom: 6px;
        }
        
        .form-control {
            padding: 14px 16px !important;
            font-size: 1rem !important;
            border-radius: 10px !important;
            border-width: 1.5px;
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
        }
        
        /* ========== BUTTONS MOBILE ========== */
        .btn-maroon, .btn-outline-maroon {
            padding: 16px 25px !important;
            font-size: 1rem !important;
            margin-top: 8px;
            border-radius: 10px;
        }
        
        .btn-maroon:hover, .btn-outline-maroon:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
        }
        
        /* ========== ALERT MOBILE ========== */
        .alert {
            padding: 12px 16px !important;
            font-size: 0.9rem !important;
            margin-bottom: 18px !important;
            border-radius: 10px;
        }
        
        .alert-success, .alert-danger {
            border-left-width: 3px;
        }
        
        .invalid-feedback {
            font-size: 0.8rem !important;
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
        
        /* ========== PASSWORD CHANGE PAGE MOBILE KECIL - CENTERING FIX ========== */
        .password-change-page {
            padding: 15px 12px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* ========== CARD MOBILE KECIL - TETAP DI TENGAH ========== */
        .password-card {
            padding: 25px 20px !important;
            margin: 0 auto !important; /* Tetap auto untuk centering */
            border-radius: 14px !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
            width: calc(100% - 24px) !important; /* Sedikit lebih kecil */
        }
        
        /* ========== HEADER MOBILE KECIL ========== */
        .password-header {
            margin-bottom: 20px !important;
        }
        
        .password-icon {
            font-size: 2.2rem !important;
            margin-bottom: 10px;
        }
        
        .password-title {
            font-size: 1.3rem !important;
            margin-bottom: 6px;
        }
        
        .password-subtitle {
            font-size: 0.85rem !important;
            line-height: 1.3;
        }
        
        /* ========== FORM GROUP MOBILE KECIL ========== */
        .form-group {
            margin-bottom: 16px !important;
        }
        
        .form-label {
            font-size: 0.85rem !important;
        }
        
        .form-control {
            padding: 12px 14px !important;
            font-size: 0.95rem !important;
            border-radius: 9px !important;
        }
        
        /* ========== BUTTONS MOBILE KECIL ========== */
        .btn-maroon, .btn-outline-maroon {
            padding: 14px 20px !important;
            font-size: 0.95rem !important;
            border-radius: 9px;
        }
        
        /* ========== ALERT MOBILE KECIL ========== */
        .alert {
            padding: 10px 14px !important;
            font-size: 0.85rem !important;
            margin-bottom: 15px !important;
            border-radius: 9px;
        }
        
        .invalid-feedback {
            font-size: 0.75rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== PASSWORD CHANGE PAGE MOBILE EKSTRA KECIL - CENTERING FIX ========== */
        .password-change-page {
            padding: 10px 8px !important;
            min-height: calc(100vh - 20px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* ========== CARD MOBILE EKSTRA KECIL - TETAP DI TENGAH ========== */
        .password-card {
            padding: 20px 16px !important;
            margin: 0 auto !important; /* Tetap auto untuk centering */
            border-radius: 12px !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            width: calc(100% - 16px) !important; /* Sedikit lebih kecil */
        }
        
        /* ========== HEADER MOBILE EKSTRA KECIL ========== */
        .password-header {
            margin-bottom: 15px !important;
        }
        
        .password-icon {
            font-size: 2rem !important;
            margin-bottom: 8px;
        }
        
        .password-title {
            font-size: 1.2rem !important;
            margin-bottom: 4px;
        }
        
        .password-subtitle {
            font-size: 0.8rem !important;
            line-height: 1.2;
        }
        
        /* ========== FORM GROUP MOBILE EKSTRA KECIL ========== */
        .form-group {
            margin-bottom: 14px !important;
        }
        
        .form-label {
            font-size: 0.8rem !important;
        }
        
        .form-control {
            padding: 10px 12px !important;
            font-size: 0.9rem !important;
            border-radius: 8px !important;
            border-width: 1px;
        }
        
        /* ========== BUTTONS MOBILE EKSTRA KECIL ========== */
        .btn-maroon, .btn-outline-maroon {
            padding: 12px 16px !important;
            font-size: 0.9rem !important;
            border-radius: 8px;
            margin-top: 6px;
        }
        
        /* ========== ALERT MOBILE EKSTRA KECIL ========== */
        .alert {
            padding: 8px 12px !important;
            font-size: 0.8rem !important;
            margin-bottom: 12px !important;
            border-radius: 8px;
        }
        
        .invalid-feedback {
            font-size: 0.7rem !important;
        }
    }

    /* ========== LANDSCAPE MOBILE OPTIMIZATION ========== */
    @media (max-height: 600px) and (orientation: landscape) {
        .password-change-page {
            padding: 10px 8px !important;
            min-height: auto;
            align-items: flex-start;
            padding-top: 15px !important;
        }
        
        .password-card {
            padding: 20px 25px !important;
            margin: 0 auto !important; /* Tetap di tengah */
            max-height: 90vh;
            overflow-y: auto;
            width: calc(100% - 16px) !important;
        }
        
        .password-header {
            margin-bottom: 15px !important;
        }
        
        .password-icon {
            font-size: 2rem !important;
            margin-bottom: 8px;
        }
        
        .password-title {
            font-size: 1.2rem !important;
        }
        
        .form-group {
            margin-bottom: 12px !important;
        }
        
        .form-control {
            padding: 10px 12px !important;
        }
        
        .btn-maroon, .btn-outline-maroon {
            padding: 10px 16px !important;
        }
        
        /* Reduce spacing in landscape */
        .mb-3 { margin-bottom: 0.3rem !important; }
        .mb-4 { margin-bottom: 0.4rem !important; }
    }

    /* ========== TABLET RESPONSIVE ========== */
    @media (min-width: 577px) and (max-width: 768px) {
        .password-card {
            max-width: 450px;
            width: calc(100% - 60px) !important;
            margin: 0 auto !important;
        }
        
        .password-title {
            font-size: 1.6rem !important;
        }
        
        .form-control {
            padding: 13px 15px !important;
        }
        
        .btn-maroon, .btn-outline-maroon {
            padding: 15px 22px !important;
        }
    }

    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .btn-maroon:hover, .btn-outline-maroon:hover {
            transform: none;
            box-shadow: none;
        }

        .btn-maroon:active, .btn-outline-maroon:active {
            transform: scale(0.98);
        }
        
        .form-control:focus {
            border-width: 2px;
        }
    }

    /* High DPI screens optimization */
    @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
        .password-card {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .password-card {
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            }
        }
    }

    /* iOS specific optimizations */
    @supports (-webkit-touch-callout: none) {
        .password-change-page {
            /* For iOS Safari */
            min-height: -webkit-fill-available;
        }
        
        .form-control {
            /* Prevent iOS zoom on focus */
            font-size: 16px !important;
        }
        
        @media (max-width: 768px) {
            .form-control {
                font-size: 16px !important;
            }
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .password-change-page {
            padding: 30px 15px;
            min-height: calc(100vh - 60px);
        }

        .password-card {
            padding: 30px 25px;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .password-header {
            margin-bottom: 25px;
        }

        .password-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }

        .password-title {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .password-subtitle {
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control {
            padding: 14px 16px;
            font-size: 1rem;
            border-radius: 10px;
        }

        .btn-maroon, .btn-outline-maroon {
            padding: 16px 25px;
            font-size: 1rem;
            margin-top: 8px;
            border-radius: 10px;
        }

        .alert {
            padding: 12px 16px;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }
    }

    @media (max-width: 576px) {
        .password-change-page {
            padding: 20px 12px;
        }

        .password-card {
            padding: 25px 20px;
            border-radius: 14px;
        }

        .password-header {
            margin-bottom: 20px;
        }

        .password-icon {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .password-title {
            font-size: 1.3rem;
            margin-bottom: 6px;
        }

        .password-subtitle {
            font-size: 0.85rem;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-control {
            padding: 12px 14px;
            font-size: 0.95rem;
        }

        .btn-maroon, .btn-outline-maroon {
            padding: 14px 20px;
            font-size: 0.95rem;
        }

        .invalid-feedback {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 400px) {
        .password-card {
            padding: 20px 16px;
            border-radius: 12px;
        }

        .password-title {
            font-size: 1.2rem;
        }

        .password-subtitle {
            font-size: 0.8rem;
        }

        .form-control {
            padding: 10px 12px;
            font-size: 0.9rem;
        }

        .btn-maroon, .btn-outline-maroon {
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        .alert {
            padding: 10px 14px;
            font-size: 0.85rem;
        }
    }
</style>
@endsection

@section('content')
<div class="password-change-page">
    <div class="container">
        <div class="password-card">
            <div class="password-header">
                <div class="password-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h2 class="password-title">Ubah Password</h2>
                <p class="password-subtitle">Pastikan password baru Anda kuat dan mudah diingat</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Terjadi kesalahan. Silakan cek form di bawah.
                </div>
            @endif

            <form method="POST" action="{{ route('user.password.change.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" 
                           name="current_password" 
                           class="form-control @error('current_password') is-invalid @enderror" 
                           placeholder="Masukkan password saat ini"
                           required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" 
                           name="new_password" 
                           class="form-control @error('new_password') is-invalid @enderror" 
                           placeholder="Masukkan password baru (minimal 8 karakter)"
                           required>
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" 
                           name="new_password_confirmation" 
                           class="form-control" 
                           placeholder="Masukkan kembali password baru"
                           required>
                </div>

                <button type="submit" class="btn-maroon">
                    <i class="fas fa-save me-2"></i>Ubah Password
                </button>

                <a href="{{ route('user.profile') }}" class="btn-outline-maroon">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Profil
                </a>
            </form>
        </div>
    </div>
</div>
@endsection