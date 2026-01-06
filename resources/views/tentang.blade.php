@extends('layouts.app')

@section('title', 'Tentang - Poppy Suhaimi Craft')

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

    /* Global Styles */
    .about-page {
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

    /* Breadcrumb Styles */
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

    /* Timeline Section */
    .timeline-section {
        padding: 40px 0 60px;
    }

    .timeline-title {
        text-align: center;
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 40px;
        font-size: 1.8rem;
    }

    .timeline-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border-left: 5px solid var(--maroon);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .timeline-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -5px;
        width: 5px;
        height: 100%;
        background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .timeline-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(139, 0, 0, 0.15);
    }

    .timeline-card:hover::before {
        opacity: 1;
    }

    .year-badge {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-light));
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-block;
        margin-bottom: 15px;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
    }

    .card-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 15px;
        font-size: 1.3rem;
        line-height: 1.4;
    }

    .card-description {
        color: var(--gray-dark);
        line-height: 1.7;
        font-size: 1rem;
        margin: 0;
    }

    /* Timeline Connector for Desktop */
    @media (min-width: 768px) {
        .timeline-row {
            position: relative;
        }

        .timeline-row::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, var(--maroon), var(--maroon-light));
            transform: translateX(-50%);
            z-index: 1;
        }

        .timeline-card {
            position: relative;
            z-index: 2;
        }

        .timeline-card:nth-child(odd) {
            margin-right: calc(50% + 30px);
        }

        .timeline-card:nth-child(even) {
            margin-left: calc(50% + 30px);
        }
    }

    /* Responsive Design */
    @media (max-width: 767px) {
        .timeline-row::before {
            display: none;
        }

        .timeline-card {
            margin: 0 0 25px 0 !important;
        }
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
        
        /* ========== TIMELINE SECTION MOBILE ========== */
        .timeline-section {
            padding: 20px 0 40px !important;
        }
        
        .timeline-title {
            font-size: 1.3rem !important;
            margin-bottom: 25px !important;
            padding: 0 10px;
        }
        
        /* ========== TIMELINE CARD MOBILE ========== */
        .timeline-card {
            padding: 20px !important;
            margin: 0 10px 15px !important;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
            border-left-width: 4px;
        }
        
        .timeline-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.12);
        }
        
        .year-badge {
            padding: 6px 16px !important;
            font-size: 0.9rem !important;
            margin-bottom: 10px;
            border-radius: 20px;
        }
        
        .card-title {
            font-size: 1rem !important;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        
        .card-description {
            font-size: 0.85rem !important;
            line-height: 1.6;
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
        
        /* ========== TIMELINE CARD MOBILE KECIL ========== */
        .timeline-title {
            font-size: 1.2rem !important;
            margin-bottom: 20px !important;
        }
        
        .timeline-card {
            padding: 18px !important;
            margin: 0 8px 12px !important;
            border-radius: 10px;
        }
        
        .year-badge {
            font-size: 0.85rem !important;
            padding: 5px 14px !important;
        }
        
        .card-title {
            font-size: 0.95rem !important;
        }
        
        .card-description {
            font-size: 0.8rem !important;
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
        
        /* ========== TIMELINE CARD MOBILE EKSTRA KECIL ========== */
        .timeline-title {
            font-size: 1.1rem !important;
            padding: 0 6px;
        }
        
        .timeline-card {
            padding: 16px !important;
            margin: 0 6px 10px !important;
            border-radius: 8px;
            border-left-width: 3px;
        }
        
        .year-badge {
            font-size: 0.8rem !important;
            padding: 4px 12px !important;
        }
        
        .card-title {
            font-size: 0.9rem !important;
        }
        
        .card-description {
            font-size: 0.75rem !important;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 767px) {
        .timeline-row::before {
            display: none;
        }

        .timeline-card {
            margin: 0 0 25px 0 !important;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 20px 0 15px;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .timeline-title {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .timeline-card {
            padding: 25px;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.4rem;
        }

        .breadcrumb {
            font-size: 0.8rem;
        }

        .timeline-card {
            padding: 20px;
        }

        .card-title {
            font-size: 1.2rem;
        }

        .year-badge {
            font-size: 1rem;
            padding: 6px 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="about-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <!-- Breadcrumb di kiri atas -->
            <div class="breadcrumb-section">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active">Tentang</li>
                    </ol>
                </nav>
            </div>
            
            <div class="text-center">
                <h1 class="page-title">📖 Tentang Kami</h1>
                <p class="page-subtitle">Perjalanan Poppy Suhaimi Craft dari Masa ke Masa</p>
            </div>
        </div>
    </div>

    <!-- Timeline Section -->
    <div class="container">
        <section class="timeline-section">
            
            <div class="timeline-row">
                <!-- 2018 Card -->
                <div class="timeline-card">
                    <div class="year-badge">2018</div>
                    <h3 class="card-title">Awal Mula Berdiri</h3>
                    <p class="card-description">
                        Poppy Suhaimi Craft yang didirikan oleh Ibu Imelda Lovita ini resmi berdiri dengan fokus pada produk kerajinan tangan dari bahan daur ulang yang dirajut dengan teknik tradisional.
                    </p>
                </div>

                <!-- 2019 Card -->
                <div class="timeline-card">
                    <div class="year-badge">2019</div>
                    <h3 class="card-title">Pengembangan Produk</h3>
                    <p class="card-description">
                        Mulai memperluas variasi produk termasuk tas handmade, tempat tumbler, dan kopiah tradisional dengan desain yang lebih modern.
                    </p>
                </div>

                <!-- 2020 Card -->
                <div class="timeline-card">
                    <div class="year-badge">2020</div>
                    <h3 class="card-title">Ekspansi Digital</h3>
                    <p class="card-description">
                        Memulai penjualan melalui platform e-commerce seperti Shopee dan TikTok Shop untuk menjangkau lebih banyak pelanggan di seluruh Indonesia.
                    </p>
                </div>

                <!-- 2021 - Sekarang Card -->
                <div class="timeline-card">
                    <div class="year-badge">2021 - Sekarang</div>
                    <h3 class="card-title">Konsistensi Kualitas</h3>
                    <p class="card-description">
                        Terus menjaga kualitas handmade premium dan memperluas jaringan pemasaran melalui media sosial dan pesan langsung.
                    </p>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection