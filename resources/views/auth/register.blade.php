@extends('layouts.app')

@section('content')
<div class="register-container">
    <div class="register-card">
        <!-- Header dengan Logo -->
        <div class="register-header">
            <div class="logo-container">
                <img src="{{ asset('storage/images/image.png') }}" class="logo" alt="Poppy Suhaimi Craft">
            </div>
            <h1 class="register-title">Daftar Akun Baru</h1>
            <p class="register-subtitle">Buat akun untuk mulai berbelanja di <strong>Poppy Suhaimi Craft</strong></p>
        </div>

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>Silakan periksa kembali data pendaftaran Anda</span>
            </div>
        @endif

        <!-- Form Register -->
        <form action="{{ route('register.process') }}" method="POST" class="register-form">
            @csrf
            
            <!-- Nama Lengkap Field -->
            <div class="form-group">
                <input 
                    type="text" 
                    id="name"
                    name="name" 
                    class="form-control @error('name') error @enderror" 
                    placeholder="Nama lengkap" 
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    class="form-control @error('email') error @enderror" 
                    placeholder="Email address" 
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Phone & City Fields -->
            <div class="form-row">
                <div class="form-group">
                    <input 
                        type="text" 
                        id="phone"
                        name="phone" 
                        class="form-control @error('phone') error @enderror" 
                        placeholder="Nomor HP" 
                        value="{{ old('phone') }}"
                        required
                    >
                    @error('phone')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input 
                        type="text" 
                        id="city"
                        name="city" 
                        class="form-control @error('city') error @enderror" 
                        placeholder="Kota" 
                        value="{{ old('city') }}"
                        required
                    >
                    @error('city')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <div class="input-group">
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        class="form-control @error('password') error @enderror" 
                        placeholder="Password (minimal 6 karakter)"
                        required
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

            <!-- Confirm Password Field -->
            <div class="form-group">
                <div class="input-group">
                    <input 
                        type="password" 
                        id="password_confirmation"
                        name="password_confirmation" 
                        class="form-control @error('password_confirmation') error @enderror" 
                        placeholder="Konfirmasi password"
                        required
                    >
                    <button type="button" class="password-toggle" id="confirmPasswordToggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-register">
                <span class="btn-text">Daftar</span>
            </button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span>atau</span>
        </div>

        <!-- Social Register -->
        <div class="social-register">
            <a href="{{ route('auth.google') }}" class="btn-google" title="Daftar dengan Google">
                <svg width="18" height="18" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
            </a>
        </div>

        <!-- Footer Links -->
        <div class="register-footer">
            <p>Sudah punya akun? 
                <a href="{{ route('login') }}" class="login-link">Masuk</a>
            </p>
            <a href="{{ route('home') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<style>
    /* Variabel CSS - Tema Maroon Minimalis (Sama dengan login) */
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
    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background);
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Kartu Register */
    .register-card {
        background: var(--background);
        border-radius: var(--radius);
        padding: 40px 30px;
        width: 100%;
        max-width: 440px;
        position: relative;
    }

    /* Header */
    .register-header {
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

    .register-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .register-subtitle {
        color: var(--text-light);
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.4;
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
    .register-form {
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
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

    /* Register Button */
    .btn-register {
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
        margin-top: 8px;
    }

    .btn-register:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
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

    /* Social Register */
    .social-register {
        margin-bottom: 24px;
        display: flex;
        justify-content: center;
    }

    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        background: var(--background);
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-google:hover {
        border-color: var(--primary);
        transform: translateY(-1px);
        box-shadow: var(--shadow);
    }

    /* Footer */
    .register-footer {
        text-align: center;
    }

    .register-footer p {
        margin-bottom: 16px;
        color: var(--text-light);
        font-size: 0.875rem;
    }

    .login-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .login-link:hover {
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
    }

    .btn-back:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    /* ========== RESPONSIVE MOBILE STYLES ========== */
    @media (max-width: 768px) {
        html {
            font-size: 14px;
        }
        
        /* ========== CONTAINER MOBILE ========== */
        .register-container {
            padding: 12px !important;
            min-height: 100vh;
            align-items: flex-start;
            padding-top: 20px;
        }
        
        /* ========== REGISTER CARD MOBILE ========== */
        .register-card {
            padding: 24px 20px !important;
            max-width: 100%;
            margin-top: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* ========== HEADER MOBILE - DIPERKECIL ========== */
        .register-header {
            margin-bottom: 24px !important;
        }
        
        .logo {
            width: 50px !important;
            height: 50px !important;
            margin-bottom: 16px;
        }
        
        .register-title {
            font-size: 1.25rem !important;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }
        
        .register-subtitle {
            font-size: 0.8rem !important;
            line-height: 1.3;
        }
        
        /* ========== ALERT ERROR MOBILE ========== */
        .alert-error {
            padding: 10px 12px !important;
            margin-bottom: 20px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            line-height: 1.3;
            border-width: 1px !important;
            gap: 6px;
        }
        
        .alert-error i {
            font-size: 0.9rem;
        }
        
        /* ========== FORM MOBILE ========== */
        .register-form {
            margin-bottom: 20px !important;
        }
        
        .form-group {
            margin-bottom: 16px !important;
        }
        
        /* ========== FORM ROW MOBILE ========== */
        .form-row {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
        
        /* ========== FORM INPUT MOBILE ========== */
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
        
        /* ========== REGISTER BUTTON MOBILE - DIPERKECIL ========== */
        .btn-register {
            padding: 12px 16px !important;
            font-size: 0.85rem !important;
            font-weight: 600;
            border-radius: 6px !important;
            margin-top: 4px;
            height: 44px;
        }
        
        .btn-register:hover {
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
        
        /* ========== SOCIAL REGISTER MOBILE ========== */
        .social-register {
            margin-bottom: 20px !important;
        }
        
        .btn-google {
            width: 44px !important;
            height: 44px !important;
            border-radius: 6px !important;
            border-width: 1.5px;
        }
        
        .btn-google:hover {
            transform: none;
        }
        
        .btn-google i {
            font-size: 1.1rem;
        }
        
        /* ========== FOOTER MOBILE ========== */
        .register-footer p {
            font-size: 0.75rem !important;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        
        .login-link {
            font-size: 0.75rem !important;
        }
        
        .btn-back {
            padding: 8px 12px !important;
            font-size: 0.75rem !important;
            border-radius: 6px !important;
            width: 100%;
            justify-content: center;
            margin-top: 8px;
        }
    }
    
    /* Tablet kecil (max-width: 600px) */
    @media (max-width: 600px) {
        html {
            font-size: 13px;
        }
        
        .register-container {
            padding: 10px !important;
            padding-top: 15px;
        }
        
        .register-card {
            padding: 20px 16px !important;
            margin-top: 5px;
        }
        
        .logo {
            width: 46px !important;
            height: 46px !important;
            margin-bottom: 14px;
        }
        
        .register-title {
            font-size: 1.15rem !important;
        }
        
        .register-subtitle {
            font-size: 0.75rem !important;
        }
        
        .form-control {
            padding: 11px 12px !important;
            font-size: 0.82rem !important;
        }
        
        .btn-register {
            height: 42px !important;
            font-size: 0.82rem !important;
        }
        
        .btn-google {
            width: 42px !important;
            height: 42px !important;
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
        
        .register-container {
            padding: 8px !important;
            padding-top: 12px;
        }
        
        .register-card {
            padding: 18px 14px !important;
            border-radius: 10px;
        }
        
        .register-header {
            margin-bottom: 20px !important;
        }
        
        .logo {
            width: 42px !important;
            height: 42px !important;
            margin-bottom: 12px;
        }
        
        .register-title {
            font-size: 1.1rem !important;
        }
        
        .register-subtitle {
            font-size: 0.7rem !important;
        }
        
        .alert-error {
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
        
        .btn-register {
            padding: 10px 14px !important;
            font-size: 0.8rem !important;
            height: 40px;
        }
        
        .btn-google {
            width: 40px !important;
            height: 40px !important;
        }
        
        .divider {
            margin: 18px 0 !important;
            font-size: 0.7rem !important;
        }
        
        .register-footer p {
            font-size: 0.7rem !important;
        }
        
        .btn-back {
            padding: 6px 8px !important;
        }
    }
    
    /* Mobile sangat kecil (max-width: 360px) */
    @media (max-width: 360px) {
        html {
            font-size: 11px;
        }
        
        .register-card {
            padding: 16px 12px !important;
        }
        
        .logo {
            width: 38px !important;
            height: 38px !important;
        }
        
        .register-title {
            font-size: 1.05rem !important;
        }
        
        .register-subtitle {
            font-size: 0.65rem !important;
        }
        
        .form-control {
            padding: 9px 10px !important;
            font-size: 0.75rem !important;
        }
        
        .btn-register {
            font-size: 0.75rem !important;
            height: 38px;
        }
        
        .btn-google {
            width: 38px !important;
            height: 38px !important;
        }
        
        .btn-back {
            padding: 5px 6px !important;
            font-size: 0.65rem !important;
        }
    }

    /* Animasi halus untuk seluruh kartu */
    .register-card {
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
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
    }

    /* Touch optimization for mobile */
    @media (max-width: 768px) {
        .btn-register,
        .btn-google,
        .btn-back,
        .password-toggle {
            -webkit-tap-highlight-color: transparent;
        }
        
        .btn-register:active,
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

    /* Loading state */
    .btn-register:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Focus styles for accessibility */
    .form-control:focus,
    .btn-google:focus,
    .btn-register:focus,
    .login-link:focus {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }
</style>

<script>
    // Toggle Password Visibility
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle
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

        // Confirm Password toggle
        const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        
        if (confirmPasswordToggle && confirmPasswordInput) {
            confirmPasswordToggle.addEventListener('click', function() {
                const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordInput.setAttribute('type', type);
                
                // Ganti ikon
                const icon = this.querySelector('i');
                if (type === 'password') {
                    icon.className = 'fas fa-eye';
                } else {
                    icon.className = 'fas fa-eye-slash';
                }
            });
        }
    });
</script>
@endsection