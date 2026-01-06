@extends('layouts.app')
@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Blog - Poppy Suhaimi Craft')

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

    /* Breadcrumb Styles - Consistent with other pages */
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

    /* Desktop & Mobile: Selalu gunakan ">" */
    .breadcrumb-item + .breadcrumb-item::before {
        content: ">" !important; /* Selalu menggunakan > */
        color: var(--gray-medium);
        padding: 0 8px;
        font-weight: normal;
    }

    /* Global Styles */
    .blog-page {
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

    /* Blog Content */
    .blog-content {
        padding: 40px 0;
    }

    .blog-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(139, 0, 0, 0.15);
    }

    .blog-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .blog-card:hover .blog-image {
        transform: scale(1.05);
    }

    .blog-card-body {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 12px;
        font-size: 1.3rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .blog-excerpt {
        color: var(--gray-dark);
        line-height: 1.6;
        margin-bottom: 20px;
        font-size: 0.95rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .blog-btn {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: auto;
        font-size: 0.9rem;
        width: fit-content;
    }

    .blog-btn:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.2);
    }

    .blog-btn i {
        font-size: 0.8rem;
    }

    .image-container {
        overflow: hidden;
        position: relative;
    }

    .image-container::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--maroon), var(--gold));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .blog-card:hover .image-container::after {
        transform: scaleX(1);
    }

    /* Empty State */
    .empty-blog {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-blog i {
        font-size: 4rem;
        color: var(--maroon-light);
        margin-bottom: 20px;
        opacity: 0.7;
    }

    .empty-blog h3 {
        color: var(--maroon-dark);
        margin-bottom: 10px;
    }

    .empty-blog p {
        color: var(--gray-medium);
        font-size: 1.1rem;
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
        
        /* ========== BREADCRUMB MOBILE - TETAP DI KIRI DENGAN ">" ========== */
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
            content: ">" !important; /* Tetap menggunakan > */
            padding: 0 4px !important;
            font-size: 0.6rem !important;
            color: var(--gray-medium) !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.7rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.7rem !important;
        }
        
        /* ========== BLOG CONTENT MOBILE ========== */
        .blog-content {
            padding: 20px 0 30px !important;
        }
        
        /* ========== BLOG CARD MOBILE ========== */
        .blog-card {
            margin: 0 10px 15px !important;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }
        
        .blog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.12);
        }
        
        .blog-image {
            height: 180px !important;
        }
        
        .blog-card:hover .blog-image {
            transform: scale(1.03);
        }
        
        .blog-card-body {
            padding: 18px !important;
        }
        
        .blog-title {
            font-size: 1rem !important;
            line-height: 1.3;
            margin-bottom: 10px;
            -webkit-line-clamp: 2;
        }
        
        .blog-excerpt {
            font-size: 0.85rem !important;
            line-height: 1.5;
            margin-bottom: 15px;
            -webkit-line-clamp: 3;
        }
        
        .blog-btn {
            width: 100% !important;
            padding: 9px 20px !important;
            font-size: 0.85rem !important;
            border-radius: 20px;
            margin-top: 5px;
        }
        
        .blog-btn:hover {
            transform: translateY(-1px);
        }
        
        .blog-btn i {
            font-size: 0.75rem !important;
        }
        
        .image-container::after {
            height: 1.5px;
        }
        
        /* ========== EMPTY STATE MOBILE ========== */
        .empty-blog {
            padding: 40px 15px !important;
            margin: 0 10px;
        }
        
        .empty-blog i {
            font-size: 3rem !important;
            margin-bottom: 15px;
        }
        
        .empty-blog h3 {
            font-size: 1.2rem !important;
            margin-bottom: 8px;
        }
        
        .empty-blog p {
            font-size: 0.9rem !important;
            line-height: 1.5;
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
        
        /* ========== BREADCRUMB MOBILE KECIL - TETAP DENGAN ">" ========== */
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
            content: ">" !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.65rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE KECIL ========== */
        .page-title {
            font-size: 1.2rem !important;
        }
        
        .page-subtitle {
            font-size: 0.75rem !important;
        }
        
        /* ========== BLOG CARD MOBILE KECIL ========== */
        .blog-card {
            margin: 0 8px 12px !important;
            border-radius: 10px;
        }
        
        .blog-image {
            height: 160px !important;
        }
        
        .blog-card-body {
            padding: 16px !important;
        }
        
        .blog-title {
            font-size: 0.95rem !important;
            margin-bottom: 8px;
        }
        
        .blog-excerpt {
            font-size: 0.8rem !important;
            margin-bottom: 12px;
        }
        
        .blog-btn {
            padding: 8px 18px !important;
            font-size: 0.8rem !important;
            border-radius: 18px;
        }
        
        /* ========== EMPTY STATE MOBILE KECIL ========== */
        .empty-blog {
            padding: 30px 12px !important;
            margin: 0 8px;
        }
        
        .empty-blog i {
            font-size: 2.5rem !important;
            margin-bottom: 12px;
        }
        
        .empty-blog h3 {
            font-size: 1.1rem !important;
        }
        
        .empty-blog p {
            font-size: 0.85rem !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL - TETAP DENGAN ">" ========== */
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
            content: ">" !important;
        }
        
        .breadcrumb-item a {
            font-size: 0.6rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.6rem !important;
        }
        
        /* ========== PAGE HEADER MOBILE EKSTRA KECIL ========== */
        .page-title {
            font-size: 1.1rem !important;
        }
        
        .page-subtitle {
            font-size: 0.7rem !important;
        }
        
        /* ========== BLOG CARD MOBILE EKSTRA KECIL ========== */
        .blog-card {
            margin: 0 6px 10px !important;
            border-radius: 8px;
        }
        
        .blog-image {
            height: 140px !important;
        }
        
        .blog-card-body {
            padding: 14px !important;
        }
        
        .blog-title {
            font-size: 0.9rem !important;
            margin-bottom: 6px;
            -webkit-line-clamp: 2;
        }
        
        .blog-excerpt {
            font-size: 0.75rem !important;
            margin-bottom: 10px;
            -webkit-line-clamp: 3;
        }
        
        .blog-btn {
            padding: 7px 16px !important;
            font-size: 0.75rem !important;
            border-radius: 16px;
        }
        
        .blog-btn i {
            font-size: 0.7rem !important;
        }
        
        /* ========== EMPTY STATE MOBILE EKSTRA KECIL ========== */
        .empty-blog {
            padding: 25px 10px !important;
            margin: 0 6px;
        }
        
        .empty-blog i {
            font-size: 2rem !important;
            margin-bottom: 10px;
        }
        
        .empty-blog h3 {
            font-size: 1rem !important;
        }
        
        .empty-blog p {
            font-size: 0.8rem !important;
        }
        
        /* Grid mobile: 1 kolom untuk layar sangat kecil */
        .row-cols-md-3 {
            grid-template-columns: 1fr !important;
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

        .blog-content {
            padding: 30px 0;
        }

        .blog-card {
            margin-bottom: 25px;
            border-radius: 12px;
        }

        .blog-card-body {
            padding: 20px;
        }

        .blog-title {
            font-size: 1.2rem;
        }

        .blog-image {
            height: 200px;
        }

        .blog-btn {
            width: 100%;
            padding: 12px 25px;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.4rem;
        }

        .breadcrumb {
            font-size: 0.8rem;
        }

        .blog-card-body {
            padding: 18px;
        }

        .blog-title {
            font-size: 1.1rem;
        }

        .blog-excerpt {
            font-size: 0.9rem;
        }

        .blog-image {
            height: 180px;
        }
    }

    @media (max-width: 400px) {
        .blog-image {
            height: 160px;
        }
    }
</style>

@section('content')
<div class="blog-page">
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
            <li class="breadcrumb-item active">Blog</li>
        </ol>
    </nav>
</div>
            
            <div class="text-center">
                <h1 class="page-title">📝 Blog Produk Rajutan</h1>
                <p class="page-subtitle">Tips, inspirasi, dan cerita seputar kerajinan tangan kami</p>
            </div>
        </div>
    </div>

    <!-- Blog Content -->
    <div class="container">
        <section class="blog-content">
            @if(count($blogs) > 0)
                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="blog-card">
                                <div class="image-container">
                                    <img src="{{ asset('storage/images/' . $blog['image']) }}" 
                                         class="blog-image" 
                                         alt="{{ $blog['title'] }}"
                                         onerror="this.src='https://via.placeholder.com/400x220/FFF8F0/8B0000?text=Poppy+Suhaimi+Craft'">
                                </div>
                                <div class="blog-card-body">
                                    <h3 class="blog-title">{{ $blog['title'] }}</h3>
                                    <p class="blog-excerpt">
                                        {{ Str::limit($blog['excerpt'], 120) }}
                                    </p>
                                    <a href="{{ route('blog.show', $blog['slug']) }}" 
                                       class="blog-btn">
                                        <i class="fas fa-arrow-right"></i> Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach 
                </div>
            @else
                <div class="empty-blog">
                    <i class="fas fa-newspaper"></i>
                    <h3>Belum Ada Artikel</h3>
                    <p>Blog sedang dalam persiapan, stay tuned!</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection