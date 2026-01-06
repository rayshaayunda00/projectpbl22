@extends('layouts.app')

@section('content')
<div class="login-container">
    <div class="login-card">
        <!-- Header dengan Logo -->
        <div class="login-header">
            <div class="logo-container">
                <img src="{{ asset('storage/images/image.png') }}" class="logo" alt="Poppy Suhaimi Craft">
            </div>
            <h1 class="login-title">Masuk ke Akun Anda</h1>
            <p class="login-subtitle">Lanjutkan berbelanja di <strong>Poppy Suhaimi Craft</strong></p>
        </div>

        <!-- Alert Success -->
        @if (session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>
                    @foreach ($errors->all() as $error)
                        {{ $error }}@if (!$loop->last)<br>@endif
                    @endforeach
                </span>
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="login-form">
            @csrf
            
            <!-- Email Field -->
            <div class="form-group">
                <div class="input-group">
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        class="form-control @error('email') error @enderror" 
                        placeholder="Email address" 
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <div class="input-group">
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        class="form-control @error('password') error @enderror" 
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="password-toggle" id="passwordToggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="form-options">
                <label class="checkbox-container">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="checkmark"></span>
                    Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="forgot-password">
                    Lupa password?
                </a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <span class="btn-text">Masuk</span>
            </button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span>atau</span>
        </div>

        <!-- Social Login -->
        <div class="social-login">
            <a href="{{ route('auth.google') }}" class="btn-google" title="Login dengan Google">
                <svg width="18" height="18" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span class="google-text">Lanjutkan dengan Google</span>
            </a>
        </div>

        <!-- Footer Links -->
        <div class="login-footer">
            <p>Belum punya akun? 
                <a href="{{ route('register') }}" class="register-link">Daftar</a>
            </p>
            <a href="{{ route('home') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<style>
    /* Variabel CSS - Tema Maroon Minimalis */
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
        --success: #10B981;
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
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background);
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Kartu Login */
    .login-card {
        background: var(--background);
        border-radius: var(--radius);
        padding: 40px 30px;
        width: 100%;
        max-width: 400px;
        position: relative;
    }

    /* Header */
    .login-header {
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

    .login-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .login-subtitle {
        color: var(--text-light);
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.4;
    }

    /* Alert Styles */
    .alert-error {
        background: #FEF2F2;
        border: 1px solid var(--error);
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: var(--error);
        font-size: 0.875rem;
        line-height: 1.4;
    }

    .alert-error i {
        margin-top: 2px;
    }

    .alert-success {
        background: #ECFDF5;
        border: 1px solid var(--success);
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #065F46;
        font-size: 0.875rem;
        line-height: 1.4;
    }

    .alert-success i {
        margin-top: 2px;
    }

    /* Form Styles */
    .login-form {
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .input-group {
        position: relative;
        display: flex;
        align-items: center;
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

    .password-toggle {
        position: absolute;
        right: 16px;
        background: none;
        border: none;
        color: var(--text-light);
        cursor: pointer;
        transition: var(--transition);
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle:hover {
        color: var(--primary);
    }

    .error-message {
        color: var(--error);
        font-size: 0.8rem;
        margin-top: 6px;
        display: block;
    }

    /* Form Options */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        font-size: 0.875rem;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        cursor: pointer;
        color: var(--text-light);
        gap: 8px;
    }

    .checkbox-container input {
        display: none;
    }

    .checkmark {
        width: 16px;
        height: 16px;
        border: 1.5px solid var(--border);
        border-radius: 3px;
        position: relative;
        transition: var(--transition);
    }

    .checkbox-container input:checked + .checkmark {
        background: var(--primary);
        border-color: var(--primary);
    }

    .checkbox-container input:checked + .checkmark::after {
        content: '';
        position: absolute;
        left: 4px;
        top: 1px;
        width: 4px;
        height: 8px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .forgot-password {
        color: var(--primary);
        text-decoration: none;
        transition: var(--transition);
        font-weight: 500;
    }

    .forgot-password:hover {
        color: var(--primary-dark);
    }

    /* Login Button */
    .btn-login {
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
    }

    .btn-login:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.15);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    /* Divider */
    .divider {
        text-align: center;
        margin: 28px 0;
        position: relative;
        color: var(--text-light);
        font-size: 0.875rem;
    }

    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: var(--border);
    }

    .divider span {
        background: var(--background);
        padding: 0 16px;
        position: relative;
    }

    /* Social Login */
    .social-login {
        margin-bottom: 24px;
    }

    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        height: 48px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        background: var(--background);
        transition: var(--transition);
        text-decoration: none;
        color: var(--text);
        font-size: 0.95rem;
        font-weight: 500;
    }

    .btn-google:hover {
        border-color: #4285F4;
        background: #F8F9FA;
        transform: translateY(-1px);
        box-shadow: var(--shadow);
    }

    .google-text {
        color: var(--text);
    }

    /* Footer */
    .login-footer {
        text-align: center;
    }

    .login-footer p {
        margin-bottom: 16px;
        color: var(--text-light);
        font-size: 0.875rem;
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
        margin-top: 10px;
    }

    .btn-back:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    /* Loading state */
    .btn-login:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Focus styles for accessibility */
    .form-control:focus,
    .btn-google:focus,
    .btn-login:focus,
    .forgot-password:focus {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    /* ========== RESPONSIVE MOBILE STYLES ========== */
    @media (max-width: 768px) {
        html {
            font-size: 14px;
        }
        
        /* ========== CONTAINER MOBILE ========== */
        .login-container {
            padding: 12px !important;
            min-height: 100vh;
            align-items: flex-start;
            padding-top: 20px;
        }
        
        /* ========== LOGIN CARD MOBILE ========== */
        .login-card {
            padding: 24px 20px !important;
            max-width: 100%;
            margin-top: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* ========== HEADER MOBILE - DIPERKECIL ========== */
        .login-header {
            margin-bottom: 24px !important;
        }
        
        .logo {
            width: 50px !important;
            height: 50px !important;
            margin-bottom: 16px;
        }
        
        .login-title {
            font-size: 1.25rem !important;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }
        
        .login-subtitle {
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
        
        .password-toggle {
            right: 12px !important;
            padding: 3px;
        }
        
        .password-toggle i {
            font-size: 0.9rem;
        }
        
        .error-message {
            font-size: 0.7rem !important;
            margin-top: 4px;
        }
        
        /* ========== FORM OPTIONS MOBILE ========== */
        .form-options {
            margin-bottom: 20px !important;
            font-size: 0.75rem !important;
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        
        .checkbox-container {
            gap: 6px;
        }
        
        .checkmark {
            width: 14px !important;
            height: 14px !important;
            border-width: 1.5px;
        }
        
        .checkbox-container input:checked + .checkmark::after {
            left: 3px;
            top: 0;
            width: 3px;
            height: 7px;
            border-width: 0 1.5px 1.5px 0;
        }
        
        .forgot-password {
            font-size: 0.75rem !important;
            align-self: flex-end;
        }
        
        /* ========== LOGIN BUTTON MOBILE - DIPERKECIL ========== */
        .btn-login {
            padding: 12px 16px !important;
            font-size: 0.85rem !important;
            font-weight: 600;
            border-radius: 6px !important;
            height: 44px;
        }
        
        .btn-login:hover {
            transform: none;
        }
        
        /* ========== DIVIDER MOBILE ========== */
        .divider {
            margin: 22px 0 !important;
            font-size: 0.75rem !important;
        }
        
        .divider span {
            padding: 0 12px;
        }
        
        /* ========== SOCIAL LOGIN MOBILE ========== */
        .social-login {
            margin-bottom: 20px !important;
        }
        
        .btn-google {
            height: 44px !important;
            font-size: 0.85rem !important;
            gap: 10px;
            border-radius: 6px !important;
            border-width: 1.5px;
        }
        
        .btn-google:hover {
            transform: none;
        }
        
        .google-text {
            font-size: 0.85rem;
        }
        
        /* ========== FOOTER MOBILE ========== */
        .login-footer p {
            font-size: 0.75rem !important;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        
        .register-link {
            font-size: 0.75rem !important;
        }
        
        .btn-back {
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            margin-top: 8px;
            width: 100%;
            justify-content: center;
        }
    }
    
    /* Tablet kecil (max-width: 600px) */
    @media (max-width: 600px) {
        html {
            font-size: 13px;
        }
        
        .login-container {
            padding: 10px !important;
            padding-top: 15px;
        }
        
        .login-card {
            padding: 20px 16px !important;
            margin-top: 5px;
        }
        
        .logo {
            width: 46px !important;
            height: 46px !important;
            margin-bottom: 14px;
        }
        
        .login-title {
            font-size: 1.15rem !important;
        }
        
        .login-subtitle {
            font-size: 0.75rem !important;
        }
        
        .form-control {
            padding: 11px 12px !important;
            font-size: 0.82rem !important;
        }
        
        .btn-login,
        .btn-google {
            height: 42px !important;
            font-size: 0.82rem !important;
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
        
        .login-container {
            padding: 8px !important;
            padding-top: 12px;
        }
        
        .login-card {
            padding: 18px 14px !important;
            border-radius: 10px;
        }
        
        .login-header {
            margin-bottom: 20px !important;
        }
        
        .logo {
            width: 42px !important;
            height: 42px !important;
            margin-bottom: 12px;
        }
        
        .login-title {
            font-size: 1.1rem !important;
        }
        
        .login-subtitle {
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
        
        .form-options {
            font-size: 0.7rem !important;
        }
        
        .btn-login {
            padding: 10px 14px !important;
            font-size: 0.8rem !important;
            height: 40px;
        }
        
        .btn-google {
            height: 40px !important;
            font-size: 0.8rem !important;
        }
        
        .divider {
            margin: 18px 0 !important;
            font-size: 0.7rem !important;
        }
        
        .login-footer p {
            font-size: 0.7rem !important;
        }
    }
    
    /* Mobile sangat kecil (max-width: 360px) */
    @media (max-width: 360px) {
        html {
            font-size: 11px;
        }
        
        .login-card {
            padding: 16px 12px !important;
        }
        
        .logo {
            width: 38px !important;
            height: 38px !important;
        }
        
        .login-title {
            font-size: 1.05rem !important;
        }
        
        .login-subtitle {
            font-size: 0.65rem !important;
        }
        
        .form-control {
            padding: 9px 10px !important;
            font-size: 0.75rem !important;
        }
        
        .btn-login,
        .btn-google {
            font-size: 0.75rem !important;
            height: 38px;
        }
        
        .form-options {
            font-size: 0.65rem !important;
        }
        
        .btn-back {
            padding: 6px 8px !important;
            font-size: 0.65rem !important;
        }
    }

    /* Animasi halus untuk seluruh kartu */
    .login-card {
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
        .btn-login,
        .btn-google,
        .btn-back,
        .password-toggle,
        .checkbox-container {
            -webkit-tap-highlight-color: transparent;
        }
        
        .btn-login:active,
        .btn-google:active {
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
        
        input[type="password"] {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            letter-spacing: 1px;
        }
    }
</style>

<script>
    // Toggle Password Visibility
    document.addEventListener('DOMContentLoaded', function() {
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        
        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Ganti ikon
                const icon = this.querySelector('i');
                if (type === 'password') {
                    icon.className = 'fas fa-eye';
                } else {
                    icon.className = 'fas fa-eye-slash';
                }
            });
        }

        // Form submission loading state
        const loginForm = document.querySelector('.login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                const submitBtn = this.querySelector('.btn-login');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="btn-text">Memproses...</span>';
                }
            });
        }

        // Auto-focus email field if empty
        const emailInput = document.getElementById('email');
        if (emailInput && !emailInput.value) {
            emailInput.focus();
        }
    });
</script>
@endsection