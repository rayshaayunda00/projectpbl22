@extends('layouts.app')

@section('title', 'Lokasi Kami - Poppy Suhaimi Craft')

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

    /* Breadcrumb Styles - Same as product page */
    .breadcrumb-section {
        background: transparent;
        padding: 0;
        border-bottom: none;
        margin-bottom: 15px;
        text-align: left;
    }

    .breadcrumb {
        margin: 0;
        padding: 0;
        background: transparent;
        font-size: 0.9rem;
        justify-content: flex-start;
    }

    .breadcrumb-item a {
        color: var(--maroon);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--maroon-dark);
        text-decoration: underline;
    }

    .breadcrumb-item.active {
        color: var(--gray-medium);
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        color: var(--gray-medium);
        padding: 0 8px;
        font-weight: normal;
    }

    /* Global Styles */
    .location-page {
        background: #ffffff;
        min-height: 100vh;
    }

    .page-header {
        padding: 25px 0 20px;
        margin-bottom: 30px;
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border);
    }

    .page-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 8px;
        font-size: 2rem;
    }

    .page-subtitle {
        color: var(--gray-medium);
        font-size: 1rem;
    }

    /* Location Content */
    .location-content {
        padding: 40px 0;
    }

    .map-container {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border);
        transition: all 0.3s ease;
        height: 100%;
    }

    .map-container:hover {
        box-shadow: 0 8px 30px rgba(139, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .map-container iframe {
        width: 100%;
        height: 400px;
        border: none;
        display: block;
    }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 35px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border);
        height: 100%;
    }

    .info-card h3 {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 25px;
        font-size: 1.5rem;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--cream);
    }

    .info-item {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
        transition: all 0.3s ease;
    }

    .info-item:hover {
        border-bottom-color: var(--maroon-light);
        transform: translateX(5px);
    }

    .info-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .info-label {
        color: var(--maroon);
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .info-value {
        color: var(--gray-dark);
        margin: 0;
        line-height: 1.6;
        font-size: 1.05rem;
    }

    .address-link {
        color: var(--gray-dark);
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
        padding: 12px 15px;
        border-radius: 8px;
        background: var(--cream);
        border: 1px solid transparent;
    }

    .address-link:hover {
        color: var(--maroon);
        background: rgba(139, 0, 0, 0.05);
        border-color: var(--maroon-light);
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 0, 0, 0.1);
    }

    .address-icon {
        color: var(--maroon);
        margin-right: 8px;
        font-size: 1.1rem;
    }

    .info-icon {
        color: var(--maroon);
        margin-right: 10px;
        font-size: 1.1rem;
    }

    .operational-hours {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.03), rgba(139, 0, 0, 0.01));
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid var(--maroon);
        margin-top: 10px;
    }

    .operational-hours p {
        margin: 0;
        color: var(--gray-dark);
        line-height: 1.6;
    }

    /* Contact Button */
    .contact-btn {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .contact-btn:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.2);
    }

    .map-btn {
        background: linear-gradient(135deg, var(--gold), #b8941f);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 20px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: 15px;
        font-size: 0.95rem;
    }

    .map-btn:hover {
        background: linear-gradient(135deg, #b8941f, var(--gold));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 768px) {
        /* Skala font global untuk mobile */
        html {
            font-size: 14px;
        }
        
        /* ========== PAGE HEADER MOBILE ========== */
        .page-header {
            padding: 20px 0 15px !important;
            margin-bottom: 20px !important;
            text-align: center;
        }
        
        .page-title {
            font-size: 1.4rem !important;
            line-height: 1.2;
            margin-bottom: 5px;
        }
        
        .page-subtitle {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        /* ========== BREADCRUMB MOBILE - TETAP DI KIRI ========== */
        .breadcrumb-section {
            padding: 0 10px !important;
            margin-bottom: 10px !important;
            text-align: left !important;
        }
        
        .breadcrumb {
            font-size: 0.7rem !important;
            flex-wrap: wrap !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 4px !important;
            font-size: 0.6rem !important;
        }
        
        /* ========== LOCATION CONTENT MOBILE ========== */
        .location-content {
            padding: 20px 0 30px !important;
        }
        
        /* ========== MAP CONTAINER MOBILE ========== */
        .map-container {
            margin: 0 10px 20px !important;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0,0,0,0.08);
        }
        
        .map-container:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 20px rgba(139, 0, 0, 0.1);
        }
        
        .map-container iframe {
            height: 250px !important;
        }
        
        /* ========== INFO CARD MOBILE ========== */
        .info-card {
            padding: 20px !important;
            margin: 0 10px !important;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }
        
        .info-card h3 {
            font-size: 1.2rem !important;
            margin-bottom: 20px !important;
            padding-bottom: 12px;
        }
        
        .info-item {
            margin-bottom: 18px !important;
            padding-bottom: 16px !important;
        }
        
        .info-item:hover {
            transform: translateX(3px);
        }
        
        .info-label {
            font-size: 0.9rem !important;
            margin-bottom: 6px;
        }
        
        .info-value {
            font-size: 0.95rem !important;
            line-height: 1.5;
        }
        
        .address-link {
            padding: 10px 12px !important;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        
        .address-icon, .info-icon {
            font-size: 0.95rem !important;
            margin-right: 8px;
        }
        
        /* ========== OPERATIONAL HOURS MOBILE ========== */
        .operational-hours {
            padding: 15px !important;
            border-left-width: 3px;
            margin-top: 8px;
        }
        
        .operational-hours p {
            font-size: 0.9rem !important;
            line-height: 1.5;
        }
        
        /* ========== BUTTONS MOBILE ========== */
        .contact-btn, .map-btn {
            width: 100% !important;
            justify-content: center;
            padding: 10px 20px !important;
            margin-top: 8px;
            font-size: 0.9rem !important;
        }
        
        .contact-btn {
            border-radius: 20px;
        }
        
        .map-btn {
            border-radius: 18px;
        }
        
        .contact-btn:hover, .map-btn:hover {
            transform: translateY(-1px);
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
        
        /* ========== BREADCRUMB MOBILE KECIL - TETAP DI KIRI ========== */
        .breadcrumb-section {
            padding: 0 8px !important;
            margin-bottom: 8px !important;
        }
        
        .breadcrumb {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 3px !important;
            font-size: 0.55rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE KECIL ========== */
        .page-title {
            font-size: 1.2rem !important;
        }
        
        .page-subtitle {
            font-size: 0.75rem !important;
        }
        
        /* ========== MAP CONTAINER MOBILE KECIL ========== */
        .map-container {
            margin: 0 8px 15px !important;
            border-radius: 10px;
        }
        
        .map-container iframe {
            height: 200px !important;
        }
        
        /* ========== INFO CARD MOBILE KECIL ========== */
        .info-card {
            padding: 18px !important;
            margin: 0 8px !important;
            border-radius: 10px;
        }
        
        .info-card h3 {
            font-size: 1.1rem !important;
            margin-bottom: 18px !important;
            padding-bottom: 10px;
        }
        
        .info-item {
            margin-bottom: 16px !important;
            padding-bottom: 14px !important;
        }
        
        .info-label {
            font-size: 0.85rem !important;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 0.9rem !important;
        }
        
        .address-link {
            padding: 9px 10px !important;
            font-size: 0.85rem;
        }
        
        /* ========== OPERATIONAL HOURS MOBILE KECIL ========== */
        .operational-hours {
            padding: 12px !important;
            margin-top: 6px;
        }
        
        .operational-hours p {
            font-size: 0.85rem !important;
        }
        
        /* ========== BUTTONS MOBILE KECIL ========== */
        .contact-btn, .map-btn {
            padding: 9px 18px !important;
            font-size: 0.85rem !important;
        }
        
        .contact-btn {
            border-radius: 18px;
        }
        
        .map-btn {
            border-radius: 16px;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL - TETAP DI KIRI ========== */
        .breadcrumb-section {
            padding: 0 6px !important;
            margin-bottom: 6px !important;
        }
        
        .breadcrumb {
            font-size: 0.6rem !important;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            padding: 0 2px !important;
            font-size: 0.5rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE EKSTRA KECIL ========== */
        .page-title {
            font-size: 1.1rem !important;
        }
        
        .page-subtitle {
            font-size: 0.7rem !important;
        }
        
        /* ========== MAP CONTAINER MOBILE EKSTRA KECIL ========== */
        .map-container {
            margin: 0 6px 12px !important;
            border-radius: 8px;
        }
        
        .map-container iframe {
            height: 180px !important;
        }
        
        /* ========== INFO CARD MOBILE EKSTRA KECIL ========== */
        .info-card {
            padding: 16px !important;
            margin: 0 6px !important;
            border-radius: 8px;
        }
        
        .info-card h3 {
            font-size: 1rem !important;
            margin-bottom: 16px !important;
            padding-bottom: 8px;
            border-bottom-width: 1px;
        }
        
        .info-item {
            margin-bottom: 14px !important;
            padding-bottom: 12px !important;
        }
        
        .info-label {
            font-size: 0.8rem !important;
            margin-bottom: 4px;
        }
        
        .info-value {
            font-size: 0.85rem !important;
            line-height: 1.4;
        }
        
        .address-link {
            padding: 8px 9px !important;
            font-size: 0.8rem;
            border-radius: 5px;
        }
        
        .address-icon, .info-icon {
            font-size: 0.85rem !important;
            margin-right: 6px;
        }
        
        /* ========== OPERATIONAL HOURS MOBILE EKSTRA KECIL ========== */
        .operational-hours {
            padding: 10px !important;
            margin-top: 5px;
            border-left-width: 2px;
        }
        
        .operational-hours p {
            font-size: 0.8rem !important;
        }
        
        /* ========== BUTTONS MOBILE EKSTRA KECIL ========== */
        .contact-btn, .map-btn {
            padding: 8px 16px !important;
            font-size: 0.8rem !important;
            margin-top: 6px;
        }
        
        .contact-btn {
            border-radius: 16px;
        }
        
        .map-btn {
            border-radius: 14px;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px 0 15px;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .location-content {
            padding: 30px 0;
        }

        .map-container {
            margin-bottom: 25px;
            border-radius: 12px;
        }

        .map-container iframe {
            height: 300px;
        }

        .info-card {
            padding: 25px;
            border-radius: 12px;
        }

        .info-card h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
        }

        .info-item {
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .address-link {
            padding: 10px 12px;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.4rem;
        }

        .breadcrumb {
            font-size: 0.8rem;
        }

        .map-container iframe {
            height: 250px;
        }

        .info-card {
            padding: 20px;
        }

        .info-card h3 {
            font-size: 1.2rem;
        }

        .info-label {
            font-size: 0.95rem;
        }

        .info-value {
            font-size: 1rem;
        }

        .contact-btn,
        .map-btn {
            width: 100%;
            justify-content: center;
            padding: 10px 25px;
        }
    }
</style>
@endsection

@section('content')
<div class="location-page">
    <!-- Page Header - Same as product page -->
    <div class="page-header">
        <div class="container">
            <!-- Breadcrumb di kiri atas - Same as product page -->
            <div class="breadcrumb-section">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active">Lokasi</li>
                    </ol>
                </nav>
            </div>
            
            <div class="text-center">
                <h1 class="page-title">📍 Lokasi Kami</h1>
                <p class="page-subtitle">Kunjungi workshop kami untuk pengalaman berbelanja yang lebih personal</p>
            </div>
        </div>
    </div>

    <!-- Location Content -->
    <div class="container">
        <section class="location-content">
            <div class="row g-4">
                <!-- Map -->
                <div class="col-lg-7">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps?q=Dekat+PAUD+MUTIARA+IV+Gurun+Laweh,+Jl.+Gurun+Laweh+No.8,+RT.04/RW.004,+Gurun+Laweh+Nan+XX,+Kec.+Lubuk+Begalung,+Kota+Padang,+Sumatera+Barat+25221&hl=id&z=16&output=embed" 
                            allowfullscreen 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
                
                <!-- Info Card -->
                <div class="col-lg-5">
                    <div class="info-card">
                        <h3>Poppy Suhaimi Craft Workshop</h3>
                        
                        <div class="info-item">
                            <span class="info-label">📍 Alamat Lengkap</span>
                            <a href="https://www.google.com/maps/search/?api=1&query=Dekat+PAUD+MUTIARA+IV+Gurun+Laweh,+Jl.+Gurun+Laweh+No.8,+RT.04/RW.004,+Gurun+Laweh+Nan+XX,+Kec.+Lubuk+Begalung,+Kota+Padang,+Sumatera+Barat+25221" 
                               target="_blank" 
                               class="address-link">
                                <i class="fas fa-map-marker-alt address-icon"></i>
                                Dekat PAUD MUTIARA IV Gurun Laweh, Jl. Gurun Laweh No.8, RT.04/RW.004, Gurun Laweh Nan XX, Kec. Lubuk Begalung, Kota Padang, Sumatera Barat 25221
                            </a>
                            <a href="https://www.google.com/maps/search/?api=1&query=Dekat+PAUD+MUTIARA+IV+Gurun+Laweh,+Jl.+Gurun+Laweh+No.8,+RT.04/RW.004,+Gurun+Laweh+Nan+XX,+Kec.+Lubuk+Begalung,+Kota+Padang,+Sumatera+Barat+25221" 
                               target="_blank" 
                               class="map-btn">
                                <i class="fas fa-directions"></i> Buka di Google Maps
                            </a>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">📞 Telepon</span>
                            <p class="info-value">{{ $lokasi['phone'] }}</p>
                            <a href="tel:{{ $lokasi['phone'] }}" class="contact-btn">
                                <i class="fas fa-phone"></i> Hubungi Sekarang
                            </a>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">🕒 Jam Operasional</span>
                            <div class="operational-hours">
                                <p>
                                    <strong>{{ $lokasi['hari'] }}</strong><br>
                                    {{ $lokasi['jam'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection