@extends('layouts.app')

@section('content')
<div class="forgot-container">
    <div class="forgot-card">
        <!-- Header dengan Logo -->
        <div class="forgot-header">
            <div class="logo-container">
                <img src="{{ asset('storage/images/image.png') }}" class="logo" alt="Poppy Suhaimi Craft">
            </div>
            <h1 class="forgot-title">Lupa Password</h1>
            <p class="forgot-subtitle">Masukkan email Anda untuk menerima link reset password</p>
        </div>

        <!-- Alert Status -->
        @if (session('status'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>Silakan periksa kembali email Anda</span>
            </div>
        @endif

        <!-- Form Lupa Password -->
        <form method="POST" action="{{ route('password.email') }}" class="forgot-form">
            @csrf
            
            <div class="form-group">
                <input 
                    type="email" 
                    name="email" 
                    class="form-control @error('email') error @enderror" 
                    placeholder="Email address"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
                @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <span class="btn-text">Kirim Link Reset</span>
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="forgot-footer">
            <a href="{{ route('login') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Login
            </a>
            <p>Belum punya akun? 
                <a href="{{ route('register') }}" class="register-link">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>

<style>
    /* Variabel CSS - Tema Maroon Minimalis (Sama dengan login & register) */
    :root {
        --primary: #8B4513;
        --primary-light: #A0522D;
        --primary-dark: #654321;
        --accent: #D2691E;
        --text: #2C2C2C;
        --text-light: #666666;
        --border: #E0E0E0;
        --background: #FFFFFF;
        --error: #DC2626;
        --success: #059669;
        --shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        --radius: 8px;
        --transition: all 0.2s ease;
    }

    /* Reset & Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Container Utama */
    .forgot-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background);
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Kartu Lupa Password */
    .forgot-card {
        background: var(--background);
        border-radius: var(--radius);
        padding: 40px 30px;
        width: 100%;
        max-width: 400px;
        position: relative;
    }

    /* Header */
    .forgot-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .logo-container {
        margin-bottom: 20px;
    }

    .logo {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border);
    }

    .forgot-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .forgot-subtitle {
        color: var(--text-light);
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.4;
    }

    /* Alert Success */
    .alert-success {
        background: #F0FDF4;
        border: 1px solid var(--success);
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--success);
        font-size: 0.875rem;
    }

    /* Alert Error */
    .alert-error {
        background: #FEF2F2;
        border: 1px solid var(--error);
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--error);
        font-size: 0.875rem;
    }

    /* Form Styles */
    .forgot-form {
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-control {
        width: 100%;
        padding: 14px 16px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        font-size: 0.95rem;
        transition: var(--transition);
        background: var(--background);
        color: var(--text);
    }

    .form-control::placeholder {
        color: var(--text-light);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
    }

    .form-control.error {
        border-color: var(--error);
    }

    .error-message {
        color: var(--error);
        font-size: 0.8rem;
        margin-top: 6px;
        display: block;
    }

    /* Submit Button */
    .btn-submit {
        width: 100%;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        padding: 14px 20px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    /* Footer */
    .forgot-footer {
        text-align: center;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-light);
        text-decoration: none;
        font-size: 0.875rem;
        transition: var(--transition);
        padding: 8px 16px;
        border: 1px solid var(--border);
        border-radius: 6px;
        margin-bottom: 16px;
    }

    .btn-back:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    .forgot-footer p {
        color: var(--text-light);
        font-size: 0.875rem;
        margin: 0;
    }

    .register-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .register-link:hover {
        color: var(--primary-dark);
    }

    /* ========== RESPONSIVE MOBILE STYLES ========== */
    @media (max-width: 768px) {
        html {
            font-size: 14px;
        }
        
        /* ========== CONTAINER MOBILE ========== */
        .forgot-container {
            padding: 12px !important;
            min-height: 100vh;
            align-items: flex-start;
            padding-top: 20px;
        }
        
        /* ========== FORGOT CARD MOBILE ========== */
        .forgot-card {
            padding: 24px 20px !important;
            max-width: 100%;
            margin-top: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* ========== HEADER MOBILE - DIPERKECIL ========== */
        .forgot-header {
            margin-bottom: 24px !important;
        }
        
        .logo {
            width: 50px !important;
            height: 50px !important;
            margin-bottom: 16px;
        }
        
        .forgot-title {
            font-size: 1.25rem !important;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }
        
        .forgot-subtitle {
            font-size: 0.8rem !important;
            line-height: 1.3;
        }
        
        /* ========== ALERT NOTIFIKASI MOBILE ========== */
        .alert-error,
        .alert-success {
            padding: 10px 12px !important;
            margin-bottom: 20px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            line-height: 1.3;
            border-width: 1px !important;
        }
        
        .alert-error i,
        .alert-success i {
            margin-top: 1px;
            font-size: 0.9rem;
        }
        
        /* ========== FORM INPUT MOBILE ========== */
        .form-group {
            margin-bottom: 16px !important;
        }
        
        .form-control {
            padding: 12px 14px !important;
            font-size: 0.85rem !important;
            border-radius: 6px !important;
            border-width: 1.5px;
        }
        
        .form-control::placeholder {
            font-size: 0.85rem;
        }
        
        .error-message {
            font-size: 0.7rem !important;
            margin-top: 4px;
        }
        
        /* ========== SUBMIT BUTTON MOBILE - DIPERKECIL ========== */
        .btn-submit {
            padding: 12px 16px !important;
            font-size: 0.85rem !important;
            font-weight: 600;
            border-radius: 6px !important;
            height: 44px;
        }
        
        .btn-submit:hover {
            transform: none;
        }
        
        /* ========== FOOTER MOBILE ========== */
        .forgot-footer p {
            font-size: 0.75rem !important;
            line-height: 1.4;
        }
        
        .register-link {
            font-size: 0.75rem !important;
        }
        
        .btn-back {
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            margin-bottom: 12px;
            width: 100%;
            justify-content: center;
        }
    }
    
    /* Tablet kecil (max-width: 600px) */
    @media (max-width: 600px) {
        html {
            font-size: 13px;
        }
        
        .forgot-container {
            padding: 10px !important;
            padding-top: 15px;
        }
        
        .forgot-card {
            padding: 20px 16px !important;
            margin-top: 5px;
        }
        
        .logo {
            width: 46px !important;
            height: 46px !important;
            margin-bottom: 14px;
        }
        
        .forgot-title {
            font-size: 1.15rem !important;
        }
        
        .forgot-subtitle {
            font-size: 0.75rem !important;
        }
        
        .form-control {
            padding: 11px 12px !important;
            font-size: 0.82rem !important;
        }
        
        .btn-submit {
            padding: 11px 14px !important;
            font-size: 0.82rem !important;
            height: 42px;
        }
        
        .btn-back {
            padding: 7px 10px !important;
        }
    }
    
    /* Mobile kecil (max-width: 480px) */
    @media (max-width: 480px) {
        html {
            font-size: 12px;
        }
        
        .forgot-container {
            padding: 8px !important;
            padding-top: 12px;
        }
        
        .forgot-card {
            padding: 18px 14px !important;
            border-radius: 10px;
        }
        
        .forgot-header {
            margin-bottom: 20px !important;
        }
        
        .logo {
            width: 42px !important;
            height: 42px !important;
            margin-bottom: 12px;
        }
        
        .forgot-title {
            font-size: 1.1rem !important;
        }
        
        .forgot-subtitle {
            font-size: 0.7rem !important;
        }
        
        .alert-error,
        .alert-success {
            padding: 8px 10px !important;
            margin-bottom: 16px !important;
            font-size: 0.7rem !important;
        }
        
        .form-group {
            margin-bottom: 14px !important;
        }
        
        .form-control {
            padding: 10px 12px !important;
            font-size: 0.8rem !important;
        }
        
        .btn-submit {
            padding: 10px 14px !important;
            font-size: 0.8rem !important;
            height: 40px;
        }
        
        .btn-back {
            padding: 6px 10px !important;
            font-size: 0.7rem !important;
        }
    }
    
    /* Mobile sangat kecil (max-width: 360px) */
    @media (max-width: 360px) {
        html {
            font-size: 11px;
        }
        
        .forgot-card {
            padding: 16px 12px !important;
        }
        
        .logo {
            width: 38px !important;
            height: 38px !important;
        }
        
        .forgot-title {
            font-size: 1.05rem !important;
        }
        
        .forgot-subtitle {
            font-size: 0.65rem !important;
        }
        
        .form-control {
            padding: 9px 10px !important;
            font-size: 0.75rem !important;
        }
        
        .btn-submit {
            font-size: 0.75rem !important;
            height: 38px;
            padding: 9px 12px !important;
        }
        
        .btn-back {
            padding: 6px 8px !important;
            font-size: 0.65rem !important;
        }
    }

    /* Animasi halus untuk seluruh kartu */
    .forgot-card {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ========== PERBAIKAN TAMBAHAN ========== */
    /* Desktop styles tetap utuh */
    @media (min-width: 769px) {
        /* Tidak ada perubahan pada desktop */
    }

    /* Touch optimization for mobile */
    @media (max-width: 768px) {
        .btn-submit,
        .btn-back {
            -webkit-tap-highlight-color: transparent;
        }
        
        .btn-submit:active {
            transform: scale(0.98);
            transition: transform 0.1s ease;
        }
    }

    /* Improve input appearance on iOS */
    @media (max-width: 768px) {
        .form-control {
            -webkit-appearance: none;
            appearance: none;
        }
        
        input[type="email"] {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    }

    /* Loading state untuk button */
    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .btn-submit.loading {
        position: relative;
        color: transparent;
    }

    .btn-submit.loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive Design (Desktop - Original) */
    @media (max-width: 480px) {
        .forgot-container {
            padding: 16px;
        }

        .forgot-card {
            padding: 32px 24px;
        }

        .logo {
            width: 56px;
            height: 56px;
        }

        .forgot-title {
            font-size: 1.375rem;
        }

        .btn-back {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 360px) {
        .forgot-card {
            padding: 24px 20px;
        }
        
        .form-control {
            padding: 12px 14px;
            font-size: 0.9rem;
        }
        
        .btn-submit {
            padding: 12px 16px;
        }
    }
</style>

<script>
    // Menambahkan loading state pada form submission
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.forgot-form');
        const submitBtn = document.querySelector('.btn-submit');
        
        if (form && submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitBtn.querySelector('.btn-text').textContent = 'Mengirim...';
            });
        }

        // Auto remove alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert-success, .alert-error');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }, 5000);
        });
    });
</script>
@endsection