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

    .edit-profile-page {
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 40px 0;
    }

    .profile-edit-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
    }

    .profile-edit-header {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        padding: 30px;
        color: white;
        text-align: center;
        position: relative;
    }

    .profile-edit-header h4 {
        font-weight: 700;
        margin: 0;
        font-size: 1.5rem;
    }

    .profile-edit-body {
        padding: 40px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .section-title {
        color: var(--maroon-dark);
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--border);
    }

    .section-title i {
        color: var(--maroon);
    }

    .form-group-custom {
        margin-bottom: 25px;
    }

    .form-label-custom {
        font-weight: 600;
        color: var(--gray-dark);
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }

    .form-control-custom {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        width: 100%;
    }

    .form-control-custom:focus {
        border-color: var(--maroon);
        box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        outline: none;
    }

    /* Photo Section Layout untuk Desktop */
    .photo-section-desktop {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        align-items: start;
    }

    .current-photo-container {
        text-align: center;
        padding: 20px;
        background: var(--gray-light);
        border-radius: 12px;
        border: 2px solid var(--border);
    }

    .current-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 15px;
    }

    .photo-upload-area {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background: var(--gray-light);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .photo-upload-area:hover {
        border-color: var(--maroon);
        background: rgba(139, 0, 0, 0.02);
    }

    .photo-upload-area i {
        font-size: 3rem;
        color: var(--maroon);
        margin-bottom: 15px;
        opacity: 0.7;
    }

    .btn-maroon {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 14px 35px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 1rem;
        margin-left: auto; /* Tombol simpan di kanan */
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
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-right: auto; /* Tombol kembali di kiri */
    }

    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-2px);
    }

    .form-actions {
        display: flex;
        justify-content: space-between; /* Kiri-kanan untuk desktop */
        align-items: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid var(--border);
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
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
        font-weight: 500;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* File input styling */
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-input-wrapper input[type=file] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    /* Animation */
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

    .profile-edit-card {
        animation: fadeInUp 0.6s ease;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE LAYOUT MOBILE ========== */
        .edit-profile-page {
            padding: 20px 0 !important;
            margin: 0 10px;
        }
        
        /* ========== PROFILE EDIT CARD MOBILE ========== */
        .profile-edit-card {
            border-radius: 16px !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            margin: 0 auto !important;
            width: 100%;
        }
        
        /* ========== HEADER MOBILE ========== */
        .profile-edit-header {
            padding: 25px 20px !important;
            border-radius: 16px 16px 0 0;
        }
        
        .profile-edit-header h4 {
            font-size: 1.3rem !important;
        }
        
        /* ========== BODY MOBILE ========== */
        .profile-edit-body {
            padding: 30px 25px !important;
        }
        
        /* ========== SECTION TITLE MOBILE ========== */
        .section-title {
            font-size: 1.1rem !important;
            margin-bottom: 15px !important;
            padding-bottom: 8px;
            border-bottom-width: 1.5px;
        }
        
        .section-title i {
            font-size: 0.9rem;
        }
        
        /* ========== FORM GROUP MOBILE ========== */
        .form-group-custom {
            margin-bottom: 20px !important;
        }
        
        .form-label-custom {
            font-size: 0.9rem !important;
            margin-bottom: 6px;
        }
        
        .form-control-custom {
            padding: 12px 14px !important;
            font-size: 0.95rem !important;
            border-radius: 10px !important;
            border-width: 1.5px;
        }
        
        .form-control-custom:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.1);
        }
        
        /* ========== PHOTO SECTION MOBILE ========== */
        /* Layout mobile untuk foto - kolom tunggal */
        .photo-section-desktop {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        
        .current-photo-container {
            padding: 15px !important;
            border-radius: 10px;
            border-width: 1.5px;
        }
        
        .current-photo {
            width: 120px !important;
            height: 120px !important;
            border-width: 3px;
            margin-bottom: 10px;
        }
        
        .photo-upload-area {
            padding: 25px 20px !important;
            border-radius: 10px;
            border-width: 1.5px dashed;
            min-height: 180px;
        }
        
        .photo-upload-area i {
            font-size: 2.5rem !important;
            margin-bottom: 10px;
        }
        
        .photo-upload-area:hover {
            background: rgba(139, 0, 0, 0.01);
        }
        
        /* ========== FORM ACTIONS MOBILE ========== */
        .form-actions {
            flex-direction: column-reverse !important; /* Tombol kembali di atas, simpan di bawah */
            gap: 12px !important;
            margin-top: 25px !important;
            padding-top: 15px !important;
            border-top-width: 1.5px;
        }
        
        .btn-maroon, .btn-outline-maroon {
            width: 100% !important;
            text-align: center;
            padding: 14px 20px !important;
            margin: 0 !important; /* Reset margin untuk mobile */
            border-radius: 10px;
            font-size: 0.95rem !important;
        }
        
        .btn-maroon:hover, .btn-outline-maroon:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
        }
        
        /* ========== ALERT MOBILE ========== */
        .alert {
            padding: 12px 16px !important;
            margin-bottom: 20px !important;
            border-radius: 10px;
        }
        
        .alert-danger {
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
        .gap-3 { gap: 12px !important; }
    }
    
    /* Mobile kecil (max-width: 576px) */
    @media (max-width: 576px) {
        html {
            font-size: 13px;
        }
        
        /* ========== EDIT PROFILE PAGE MOBILE KECIL ========== */
        .edit-profile-page {
            padding: 15px 0 !important;
            margin: 0 8px;
        }
        
        /* ========== CARD MOBILE KECIL ========== */
        .profile-edit-card {
            border-radius: 14px !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }
        
        /* ========== HEADER MOBILE KECIL ========== */
        .profile-edit-header {
            padding: 20px 15px !important;
        }
        
        .profile-edit-header h4 {
            font-size: 1.2rem !important;
        }
        
        /* ========== BODY MOBILE KECIL ========== */
        .profile-edit-body {
            padding: 25px 20px !important;
        }
        
        /* ========== SECTION TITLE MOBILE KECIL ========== */
        .section-title {
            font-size: 1rem !important;
            margin-bottom: 12px !important;
            gap: 8px;
        }
        
        /* ========== FORM GROUP MOBILE KECIL ========== */
        .form-group-custom {
            margin-bottom: 18px !important;
        }
        
        .form-label-custom {
            font-size: 0.85rem !important;
        }
        
        .form-control-custom {
            padding: 10px 12px !important;
            font-size: 0.9rem !important;
            border-radius: 8px !important;
        }
        
        /* ========== PHOTO SECTION MOBILE KECIL ========== */
        .current-photo-container {
            padding: 12px !important;
            border-radius: 8px;
        }
        
        .current-photo {
            width: 100px !important;
            height: 100px !important;
            border-width: 2.5px;
        }
        
        .photo-upload-area {
            padding: 20px 15px !important;
            min-height: 160px;
        }
        
        .photo-upload-area i {
            font-size: 2rem !important;
            margin-bottom: 8px;
        }
        
        /* ========== BUTTONS MOBILE KECIL ========== */
        .form-actions {
            gap: 10px !important;
            margin-top: 20px !important;
        }
        
        .btn-maroon, .btn-outline-maroon {
            padding: 12px 16px !important;
            font-size: 0.9rem !important;
            border-radius: 8px;
        }
        
        /* ========== ALERT MOBILE KECIL ========== */
        .alert {
            padding: 10px 14px !important;
            margin-bottom: 15px !important;
            border-radius: 8px;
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
        
        /* ========== EDIT PROFILE PAGE MOBILE EKSTRA KECIL ========== */
        .edit-profile-page {
            padding: 10px 0 !important;
            margin: 0 6px;
        }
        
        /* ========== CARD MOBILE EKSTRA KECIL ========== */
        .profile-edit-card {
            border-radius: 12px !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }
        
        /* ========== HEADER MOBILE EKSTRA KECIL ========== */
        .profile-edit-header {
            padding: 18px 12px !important;
        }
        
        .profile-edit-header h4 {
            font-size: 1.1rem !important;
        }
        
        /* ========== BODY MOBILE EKSTRA KECIL ========== */
        .profile-edit-body {
            padding: 20px 15px !important;
        }
        
        /* ========== SECTION TITLE MOBILE EKSTRA KECIL ========== */
        .section-title {
            font-size: 0.95rem !important;
            margin-bottom: 10px !important;
            gap: 6px;
        }
        
        /* ========== FORM GROUP MOBILE EKSTRA KECIL ========== */
        .form-group-custom {
            margin-bottom: 15px !important;
        }
        
        .form-label-custom {
            font-size: 0.8rem !important;
        }
        
        .form-control-custom {
            padding: 8px 10px !important;
            font-size: 0.85rem !important;
            border-radius: 6px !important;
            border-width: 1px;
        }
        
        /* ========== PHOTO SECTION MOBILE EKSTRA KECIL ========== */
        .current-photo-container {
            padding: 10px !important;
            border-radius: 6px;
        }
        
        .current-photo {
            width: 80px !important;
            height: 80px !important;
            border-width: 2px;
        }
        
        .photo-upload-area {
            padding: 15px 10px !important;
            min-height: 140px;
            border-width: 1px dashed;
        }
        
        .photo-upload-area i {
            font-size: 1.8rem !important;
        }
        
        /* ========== BUTTONS MOBILE EKSTRA KECIL ========== */
        .form-actions {
            gap: 8px !important;
            margin-top: 15px !important;
        }
        
        .btn-maroon, .btn-outline-maroon {
            padding: 10px 14px !important;
            font-size: 0.85rem !important;
            border-radius: 6px;
        }
        
        /* ========== ALERT MOBILE EKSTRA KECIL ========== */
        .alert {
            padding: 8px 12px !important;
            margin-bottom: 12px !important;
            border-radius: 6px;
        }
        
        .invalid-feedback {
            font-size: 0.7rem !important;
        }
        
        /* File input text smaller */
        .photo-upload-area p {
            font-size: 0.8rem !important;
            margin: 0;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .edit-profile-page {
            padding: 20px 0;
        }

        .profile-edit-header {
            padding: 25px 20px;
        }

        .profile-edit-header h4 {
            font-size: 1.3rem;
        }

        .profile-edit-body {
            padding: 30px 25px;
        }

        .section-title {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .form-group-custom {
            margin-bottom: 20px;
        }

        .form-control-custom {
            padding: 12px 14px;
            font-size: 0.95rem;
        }

        /* Layout mobile untuk foto */
        .photo-section-desktop {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .current-photo-container {
            padding: 15px;
        }

        .current-photo {
            width: 120px;
            height: 120px;
        }

        .photo-upload-area {
            padding: 25px 20px;
        }

        .photo-upload-area i {
            font-size: 2.5rem;
        }

        .form-actions {
            flex-direction: column-reverse;
            gap: 10px;
        }

        .btn-maroon, .btn-outline-maroon {
            width: 100%;
            text-align: center;
            padding: 14px 20px;
            margin: 0;
        }
    }

    @media (max-width: 576px) {
        .profile-edit-body {
            padding: 25px 20px;
        }

        .profile-edit-header {
            padding: 20px 15px;
        }

        .profile-edit-header h4 {
            font-size: 1.2rem;
        }

        .section-title {
            font-size: 1rem;
        }

        .form-control-custom {
            padding: 10px 12px;
            font-size: 0.9rem;
        }

        .current-photo {
            width: 100px;
            height: 100px;
        }

        .photo-upload-area {
            padding: 20px 15px;
        }

        .photo-upload-area i {
            font-size: 2rem;
        }

        .btn-maroon, .btn-outline-maroon {
            padding: 12px 16px;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 400px) {
        .profile-edit-body {
            padding: 20px 15px;
        }

        .form-control-custom {
            padding: 8px 10px;
            font-size: 0.85rem;
        }

        .photo-upload-area {
            padding: 15px 10px;
        }

        .current-photo {
            width: 80px;
            height: 80px;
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
        
        .photo-upload-area:hover {
            border-color: var(--border);
            background: var(--gray-light);
        }
        
        .photo-upload-area:active {
            border-color: var(--maroon);
            background: rgba(139, 0, 0, 0.02);
        }
    }
</style>
@endsection

@section('content')
<div class="edit-profile-page">
    <div class="container">
        <div class="profile-edit-card">
            <div class="profile-edit-header">
                <h4><i class="fas fa-user-edit me-2"></i>Edit Profil</h4>
            </div>

            <div class="profile-edit-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
                    </div>
                @endif

                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Informasi Pribadi Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-user-circle"></i>
                            Informasi Pribadi
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Nama Lengkap</label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control-custom @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" 
                                   placeholder="Masukkan nama lengkap Anda"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Nomor Telepon</label>
                            <input type="text" 
                                   name="phone" 
                                   class="form-control-custom @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   placeholder="Contoh: 081234567890">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Alamat Lengkap</label>
                            <textarea name="address" 
                                      class="form-control-custom @error('address') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Masukkan alamat lengkap Anda">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Foto Profil Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-camera"></i>
                            Foto Profil
                        </div>

                        <div class="photo-section-desktop">
                            <!-- Current Photo -->
                            <div class="current-photo-container">
                                @if($user->photo)
                                    <img src="{{ asset('uploads/profile/' . $user->photo) }}" 
                                         class="current-photo" 
                                         alt="Foto Profil Saat Ini">
                                    <p class="text-muted mb-0">Foto profil saat ini</p>
                                @else
                                    <div class="text-center">
                                        <i class="fas fa-user-circle text-muted" style="font-size: 4rem;"></i>
                                        <p class="text-muted mt-2 mb-0">Belum ada foto profil</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Upload Area -->
                            <div class="file-input-wrapper">
                                <div class="photo-upload-area">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <h6 class="mb-2">Unggah Foto Profil</h6>
                                    <p class="text-muted mb-3">Klik untuk memilih foto</p>
                                    <span class="btn btn-outline-maroon">
                                        <i class="fas fa-folder-open me-2"></i>Pilih File
                                    </span>
                                    <input type="file" name="photo" class="form-control-custom" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="{{ route('user.profile') }}" class="btn btn-outline-maroon">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Profil
                        </a>
                        <button type="submit" class="btn btn-maroon">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // File input preview
        const fileInput = document.querySelector('input[type="file"]');
        const uploadArea = document.querySelector('.photo-upload-area');
        
        if (fileInput && uploadArea) {
            fileInput.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name;
                if (fileName) {
                    uploadArea.querySelector('h6').textContent = 'File dipilih: ' + fileName;
                    uploadArea.style.borderColor = 'var(--maroon)';
                    uploadArea.style.background = 'rgba(139, 0, 0, 0.05)';
                }
            });

            // Drag and drop functionality
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                uploadArea.style.borderColor = 'var(--maroon)';
                uploadArea.style.background = 'rgba(139, 0, 0, 0.1)';
            }

            function unhighlight() {
                uploadArea.style.borderColor = 'var(--border)';
                uploadArea.style.background = 'var(--gray-light)';
            }

            uploadArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;
                
                if (files[0]) {
                    uploadArea.querySelector('h6').textContent = 'File dipilih: ' + files[0].name;
                    uploadArea.style.borderColor = 'var(--maroon)';
                    uploadArea.style.background = 'rgba(139, 0, 0, 0.05)';
                }
            }
        }

        // Form validation enhancement
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
                submitBtn.disabled = true;
            });
        }
    });
</script>
@endsection