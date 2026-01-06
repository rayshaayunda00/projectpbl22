@extends('layouts.app')

@section('content')
<div class="reset-container">
    <div class="reset-card">
        <!-- Header dengan Logo -->
        <div class="reset-header">
            <div class="logo-container">
                <img src="{{ asset('storage/images/image.png') }}" class="logo" alt="Poppy Suhaimi Craft">
            </div>
            <h1 class="reset-title">Reset Password</h1>
            <p class="reset-subtitle">Buat password baru untuk akun Anda</p>
        </div>

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>Silakan periksa kembali data yang Anda masukkan</span>
            </div>
        @endif

        <!-- Alert Success -->
        @if (session('status'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Form Reset Password -->
        <form method="POST" action="{{ route('password.update') }}" class="reset-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <!-- Email Field -->
            <div class="form-group">
                <input 
                    type="email" 
                    name="email" 
                    class="form-control @error('email') error @enderror" 
                    placeholder="Email address"
                    value="{{ $email ?? old('email') }}"
                    required
                    autofocus
                >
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
                        name="password" 
                        class="form-control @error('password') error @enderror" 
                        placeholder="Password baru"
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
                        name="password_confirmation" 
                        class="form-control" 
                        placeholder="Konfirmasi password baru"
                        required
                    >
                    <button type="button" class="password-toggle" id="confirmPasswordToggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-reset">
                <span class="btn-text">Reset Password</span>
                <i class="fas fa-lock"></i>
            </button>
        </form>

        <!-- Footer Links -->
        <div class="reset-footer">
            <a href="{{ route('login') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Login
            </a>
            <p>Butuh bantuan? 
                <a href="{{ route('password.request') }}" class="help-link">Minta link reset baru</a>
            </p>
        </div>
    </div>
</div>

<style>
    /* Variabel CSS - Tema Maroon Minimalis (Sama dengan halaman lainnya) */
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
    .reset-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background);
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Kartu Reset Password */
    .reset-card {
        background: var(--background);
        border-radius: var(--radius);
        padding: 40px 30px;
        width: 100%;
        max-width: 400px;
        position: relative;
    }

    /* Header */
    .reset-header {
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

    .reset-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .reset-subtitle {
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
        line-height: 1.4;
    }

    /* Form Styles */
    .reset-form {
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

    /* Reset Button */
    .btn-reset {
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
        margin-top: 8px;
    }

    .btn-reset:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    /* Footer */
    .reset-footer {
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

    .reset-footer p {
        color: var(--text-light);
        font-size: 0.875rem;
        margin: 0;
    }

    .help-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .help-link:hover {
        color: var(--primary-dark);
    }

    /* ========== RESPONSIVE MOBILE STYLES ========== */
    @media (max-width: 768px) {
        html {
            font-size: 14px;
        }
        
        /* ========== CONTAINER MOBILE ========== */
        .reset-container {
            padding: 12px !important;
            min-height: 100vh;
            align-items: flex-start;
            padding-top: 20px;
        }
        
        /* ========== RESET CARD MOBILE ========== */
        .reset-card {
            padding: 24px 20px !important;
            max-width: 100%;
            margin-top: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* ========== HEADER MOBILE - DIPERKECIL ========== */
        .reset-header {
            margin-bottom: 24px !important;
        }
        
        .logo {
            width: 50px !important;
            height: 50px !important;
            margin-bottom: 16px;
        }
        
        .reset-title {
            font-size: 1.25rem !important;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }
        
        .reset-subtitle {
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
        
        /* ========== RESET BUTTON MOBILE - DIPERKECIL ========== */
        .btn-reset {
            padding: 12px 16px !important;
            font-size: 0.85rem !important;
            font-weight: 600;
            border-radius: 6px !important;
            height: 44px;
            margin-top: 6px;
        }
        
        .btn-reset:hover {
            transform: none;
        }
        
        /* ========== FOOTER MOBILE ========== */
        .reset-footer p {
            font-size: 0.75rem !important;
            line-height: 1.4;
        }
        
        .help-link {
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
        
        .reset-container {
            padding: 10px !important;
            padding-top: 15px;
        }
        
        .reset-card {
            padding: 20px 16px !important;
            margin-top: 5px;
        }
        
        .logo {
            width: 46px !important;
            height: 46px !important;
            margin-bottom: 14px;
        }
        
        .reset-title {
            font-size: 1.15rem !important;
        }
        
        .reset-subtitle {
            font-size: 0.75rem !important;
        }
        
        .form-control {
            padding: 11px 12px !important;
            font-size: 0.82rem !important;
        }
        
        .btn-reset {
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
        
        .reset-container {
            padding: 8px !important;
            padding-top: 12px;
        }
        
        .reset-card {
            padding: 18px 14px !important;
            border-radius: 10px;
        }
        
        .reset-header {
            margin-bottom: 20px !important;
        }
        
        .logo {
            width: 42px !important;
            height: 42px !important;
            margin-bottom: 12px;
        }
        
        .reset-title {
            font-size: 1.1rem !important;
        }
        
        .reset-subtitle {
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
        
        .btn-reset {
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
        
        .reset-card {
            padding: 16px 12px !important;
        }
        
        .logo {
            width: 38px !important;
            height: 38px !important;
        }
        
        .reset-title {
            font-size: 1.05rem !important;
        }
        
        .reset-subtitle {
            font-size: 0.65rem !important;
        }
        
        .form-control {
            padding: 9px 10px !important;
            font-size: 0.75rem !important;
        }
        
        .btn-reset {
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
    .reset-card {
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
        .btn-reset,
        .btn-back,
        .password-toggle {
            -webkit-tap-highlight-color: transparent;
        }
        
        .btn-reset:active {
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

    /* Password strength indicator */
    .password-strength {
        margin-top: 8px;
        height: 4px;
        border-radius: 2px;
        background: var(--border);
        overflow: hidden;
    }

    .password-strength-fill {
        height: 100%;
        transition: all 0.3s ease;
        border-radius: 2px;
    }

    .strength-weak {
        background: var(--error);
        width: 33%;
    }

    .strength-medium {
        background: #F59E0B;
        width: 66%;
    }

    .strength-strong {
        background: var(--success);
        width: 100%;
    }

    /* Responsive untuk password strength indicator */
    @media (max-width: 768px) {
        .password-strength {
            margin-top: 6px;
            height: 3px;
        }
    }

    /* Loading state untuk button */
    .btn-reset:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .btn-reset.loading {
        position: relative;
        color: transparent;
    }

    .btn-reset.loading::after {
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
        .reset-container {
            padding: 16px;
        }

        .reset-card {
            padding: 32px 24px;
        }

        .logo {
            width: 56px;
            height: 56px;
        }

        .reset-title {
            font-size: 1.375rem;
        }

        .btn-back {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 360px) {
        .reset-card {
            padding: 24px 20px;
        }
        
        .form-control {
            padding: 12px 14px;
            font-size: 0.9rem;
        }
        
        .btn-reset {
            padding: 12px 16px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Password Visibility
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.querySelector('input[name="password"]');
        
        const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');
        const confirmPasswordInput = document.querySelector('input[name="password_confirmation"]');
        
        // Password toggle functionality
        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });
        }

        // Confirm password toggle functionality
        if (confirmPasswordToggle && confirmPasswordInput) {
            confirmPasswordToggle.addEventListener('click', function() {
                const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordInput.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });
        }

        // Password strength indicator
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value);
            });
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            const strengthBar = document.querySelector('.password-strength-fill');
            if (strengthBar) {
                strengthBar.className = 'password-strength-fill ';
                if (password.length === 0) {
                    strengthBar.style.width = '0';
                } else if (strength <= 2) {
                    strengthBar.className += 'strength-weak';
                } else if (strength === 3) {
                    strengthBar.className += 'strength-medium';
                } else {
                    strengthBar.className += 'strength-strong';
                }
            }
        }

        // Create password strength indicator if it doesn't exist
        if (passwordInput && !document.querySelector('.password-strength')) {
            const strengthHTML = `
                <div class="password-strength">
                    <div class="password-strength-fill"></div>
                </div>
            `;
            passwordInput.insertAdjacentHTML('afterend', strengthHTML);
        }

        // Form submission loading state
        const form = document.querySelector('.reset-form');
        const submitBtn = document.querySelector('.btn-reset');
        
        if (form && submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitBtn.querySelector('.btn-text').textContent = 'Memproses...';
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