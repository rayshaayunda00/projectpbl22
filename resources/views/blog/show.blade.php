@extends('layouts.app')
@php
    use Illuminate\Support\Str;
@endphp
@section('title', $blog['title'] . ' - Poppy Suhaimi Craft')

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
        content: ">" !important;
        color: var(--gray-medium);
        padding: 0 8px;
        font-weight: normal;
    }

    /* Global Styles */
    .blog-detail-page {
        background: #ffffff;
        min-height: 100vh;
    }

    .page-header {
        padding: 25px 0 20px;
        margin-bottom: 30px;
        background: linear-gradient(135deg, var(--cream) 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border);
    }

    /* Back Button */
    .back-btn {
        background: linear-gradient(135deg, var(--maroon), var(--maroon-dark));
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-bottom: 25px;
    }

    .back-btn:hover {
        background: linear-gradient(135deg, var(--maroon-dark), var(--maroon));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.2);
    }

    /* Blog Content */
    .blog-detail-content {
        padding: 0 0 40px;
    }

    .blog-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 0 20px;
    }

    .blog-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 15px;
        font-size: 2.2rem;
        line-height: 1.3;
    }

    .blog-meta {
        color: var(--gray-medium);
        font-size: 1rem;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-item i {
        color: var(--maroon);
        font-size: 0.9rem;
    }

    /* Blog Images - Minimalis Layout di Desktop */
    .blog-images-container {
        margin: 30px 0; /* Reduced from 40px for more minimal desktop */
    }

    .blog-image-wrapper {
        margin-bottom: 20px; /* Reduced from 25px */
    }

    .blog-image-wrapper:last-child {
        margin-bottom: 0;
    }

    .blog-image-container {
        border-radius: 10px; /* Reduced from 12px for minimalism */
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06); /* Lighter shadow for minimalism */
        transition: all 0.3s ease;
        background: var(--cream);
        border: 1px solid var(--border); /* Added subtle border */
    }

    .blog-image-container:hover {
        transform: translateY(-2px); /* Reduced from -3px */
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.1); /* Softer shadow */
        border-color: var(--maroon-light); /* Highlight border on hover */
    }

    .blog-image {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.4s ease; /* Slightly slower transition */
    }

    .blog-image-container:hover .blog-image {
        transform: scale(1.01); /* Very subtle scale for minimalism */
    }

    .image-caption {
        text-align: center;
        color: var(--gray-medium);
        font-size: 0.85rem; /* Slightly smaller */
        margin-top: 8px; /* Reduced from 10px */
        font-style: italic;
        padding: 0 15px;
        line-height: 1.4;
    }

    /* Blog Content Styling */
    .blog-body {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px 20px;
    }

    .blog-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--gray-dark);
        text-align: justify;
        margin-bottom: 20px;
    }

    .blog-content p {
        margin-bottom: 1.3rem; /* Slightly reduced for minimalism */
    }

    .blog-content p:last-child {
        margin-bottom: 0;
    }

    .blog-content strong {
        color: var(--maroon-dark);
        font-weight: 600;
    }

    .blog-content em {
        color: var(--maroon-light);
        font-style: italic;
    }

    .highlight-box {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(139, 0, 0, 0.02));
        padding: 25px; /* Reduced from 30px */
        border-radius: 10px; /* Reduced from 12px */
        border-left: 3px solid var(--maroon); /* Thinner border */
        margin: 25px 0; /* Reduced from 35px */
        font-style: italic;
        font-size: 1.1rem; /* Slightly smaller */
        line-height: 1.6;
        text-align: center;
        color: var(--maroon-dark);
    }

    /* Content Sections */
    .content-section {
        margin-bottom: 25px; /* Reduced from 30px */
    }

    .content-section:last-child {
        margin-bottom: 0;
    }

    /* Related Articles */
    .related-section {
        background: var(--cream);
        padding: 30px 0; /* Reduced from 40px */
        margin-top: 30px; /* Reduced from 40px */
        border-top: 1px solid var(--border);
    }

    .related-title {
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 25px; /* Reduced from 30px */
        font-size: 1.4rem; /* Reduced from 1.5rem */
        text-align: center;
    }

    .related-card {
        background: white;
        border-radius: 10px; /* Reduced from 12px */
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06); /* Lighter shadow */
        transition: all 0.3s ease;
        height: 100%;
        text-decoration: none;
        color: inherit;
        display: block;
        border: 1px solid var(--border); /* Added subtle border */
    }

    .related-card:hover {
        transform: translateY(-4px); /* Reduced from -5px */
        box-shadow: 0 6px 20px rgba(139, 0, 0, 0.12); /* Softer shadow */
        text-decoration: none;
        color: inherit;
        border-color: var(--maroon-light);
    }

    .related-image {
        width: 100%;
        height: 140px; /* Reduced from 150px */
        object-fit: cover;
    }

    .related-card-body {
        padding: 18px; /* Reduced from 20px */
    }

    .related-card-title {
        font-weight: 600;
        color: var(--maroon-dark);
        margin-bottom: 8px; /* Reduced from 10px */
        font-size: 1rem; /* Reduced from 1.1rem */
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .related-card-excerpt {
        color: var(--gray-medium);
        font-size: 0.85rem; /* Reduced from 0.9rem */
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Footer Spacing */
    .footer-spacer {
        height: 25px; /* Reduced from 30px */
        width: 100%;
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
            content: ">" !important;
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
        
        /* ========== BLOG HEADER MOBILE ========== */
        .blog-header {
            padding: 0 15px !important;
            margin-bottom: 30px !important;
        }
        
        .blog-title {
            font-size: 1.5rem !important;
            line-height: 1.2;
            margin-bottom: 12px;
        }
        
        .blog-meta {
            font-size: 0.8rem !important;
            gap: 12px !important;
            flex-wrap: wrap;
        }
        
        .meta-item {
            gap: 4px;
        }
        
        .meta-item i {
            font-size: 0.8rem !important;
        }
        
        /* ========== BACK BUTTON MOBILE ========== */
        .back-btn {
            width: 100% !important;
            justify-content: center;
            padding: 12px 20px !important;
            margin-bottom: 20px !important;
            font-size: 0.9rem !important;
            margin: 0 10px 15px !important;
        }
        
        .back-btn:hover {
            transform: translateY(-1px);
        }
        
        /* ========== BLOG BODY MOBILE ========== */
        .blog-body {
            padding: 0 15px 15px !important;
        }
        
        .blog-content {
            font-size: 0.95rem !important;
            line-height: 1.6;
            text-align: left;
            margin-bottom: 15px;
        }
        
        .blog-content p {
            margin-bottom: 1.2rem;
        }
        
        /* ========== HIGHLIGHT BOX MOBILE ========== */
        .highlight-box {
            padding: 20px !important;
            font-size: 0.95rem !important;
            line-height: 1.5;
            margin: 20px 0 !important;
            border-left-width: 2px;
            border-radius: 8px;
        }
        
        /* ========== BLOG IMAGES MOBILE ========== */
        .blog-images-container {
            margin: 25px 0 !important;
        }
        
        .blog-image-wrapper {
            margin-bottom: 15px !important;
        }
        
        .blog-image-container {
            border-radius: 8px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-width: 1px;
        }
        
        .blog-image-container:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.08);
        }
        
        .image-caption {
            font-size: 0.75rem !important;
            margin-top: 6px;
            padding: 0 10px;
            line-height: 1.3;
        }
        
        /* ========== CONTENT SECTIONS MOBILE ========== */
        .content-section {
            margin-bottom: 20px !important;
        }
        
        /* ========== RELATED ARTICLES MOBILE ========== */
        .related-section {
            padding: 25px 0 !important;
            margin-top: 25px !important;
        }
        
        .related-title {
            font-size: 1.2rem !important;
            margin-bottom: 20px !important;
            padding: 0 15px;
        }
        
        .related-card {
            margin: 0 10px 15px !important;
            border-radius: 8px;
        }
        
        .related-image {
            height: 120px !important;
        }
        
        .related-card-body {
            padding: 15px !important;
        }
        
        .related-card-title {
            font-size: 0.9rem !important;
            margin-bottom: 6px;
        }
        
        .related-card-excerpt {
            font-size: 0.75rem !important;
            line-height: 1.4;
        }
        
        /* ========== FOOTER SPACER MOBILE ========== */
        .footer-spacer {
            height: 20px !important;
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
        
        /* ========== BREADCRUMB MOBILE KECIL ========== */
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
        
        .breadcrumb-item a {
            font-size: 0.65rem !important;
        }
        
        .breadcrumb-item.active {
            font-size: 0.65rem !important;
        }
        
        /* ========== BLOG TITLE MOBILE KECIL ========== */
        .blog-title {
            font-size: 1.3rem !important;
            margin-bottom: 10px;
        }
        
        /* ========== BLOG META MOBILE KECIL ========== */
        .blog-meta {
            flex-direction: column !important;
            gap: 6px !important;
            font-size: 0.75rem !important;
        }
        
        /* ========== BLOG CONTENT MOBILE KECIL ========== */
        .blog-body {
            padding: 0 12px 12px !important;
        }
        
        .blog-content {
            font-size: 0.9rem !important;
            line-height: 1.5;
            margin-bottom: 12px;
        }
        
        .blog-content p {
            margin-bottom: 1rem;
        }
        
        /* ========== HIGHLIGHT BOX MOBILE KECIL ========== */
        .highlight-box {
            padding: 16px !important;
            font-size: 0.85rem !important;
            margin: 16px 0 !important;
            border-radius: 6px;
        }
        
        /* ========== IMAGES MOBILE KECIL ========== */
        .blog-images-container {
            margin: 20px 0 !important;
        }
        
        .blog-image-container {
            border-radius: 6px !important;
        }
        
        .image-caption {
            font-size: 0.7rem !important;
            margin-top: 5px;
        }
        
        /* ========== RELATED ARTICLES MOBILE KECIL ========== */
        .related-section {
            padding: 20px 0 !important;
            margin-top: 20px !important;
        }
        
        .related-title {
            font-size: 1.1rem !important;
            margin-bottom: 15px !important;
        }
        
        .related-card {
            margin: 0 8px 12px !important;
            border-radius: 6px;
        }
        
        .related-image {
            height: 100px !important;
        }
        
        .related-card-body {
            padding: 12px !important;
        }
        
        .related-card-title {
            font-size: 0.85rem !important;
        }
        
        .related-card-excerpt {
            font-size: 0.7rem !important;
        }
        
        /* ========== BACK BUTTON MOBILE KECIL ========== */
        .back-btn {
            padding: 10px 16px !important;
            font-size: 0.85rem !important;
            margin: 0 8px 12px !important;
            border-radius: 20px;
        }
        
        /* ========== FOOTER SPACER MOBILE KECIL ========== */
        .footer-spacer {
            height: 15px !important;
        }
    }
    
    /* Mobile ekstra kecil (max-width: 400px) */
    @media (max-width: 400px) {
        html {
            font-size: 12px;
        }
        
        /* ========== BREADCRUMB MOBILE EKSTRA KECIL ========== */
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
        
        /* ========== BLOG HEADER MOBILE EKSTRA KECIL ========== */
        .blog-header {
            padding: 0 10px !important;
            margin-bottom: 20px !important;
        }
        
        .blog-title {
            font-size: 1.1rem !important;
            margin-bottom: 8px;
        }
        
        .blog-meta {
            font-size: 0.7rem !important;
            gap: 4px !important;
        }
        
        /* ========== BLOG CONTENT MOBILE EKSTRA KECIL ========== */
        .blog-body {
            padding: 0 8px 8px !important;
        }
        
        .blog-content {
            font-size: 0.85rem !important;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        
        /* ========== IMAGES MOBILE EKSTRA KECIL ========== */
        .blog-images-container {
            margin: 15px 0 !important;
        }
        
        .blog-image-wrapper {
            margin-bottom: 12px !important;
        }
        
        .image-caption {
            font-size: 0.65rem !important;
        }
        
        /* ========== RELATED ARTICLES MOBILE EKSTRA KECIL ========== */
        .related-section {
            padding: 15px 0 !important;
        }
        
        .related-card {
            margin: 0 6px 10px !important;
        }
        
        .related-image {
            height: 90px !important;
        }
        
        /* ========== BACK BUTTON MOBILE EKSTRA KECIL ========== */
        .back-btn {
            padding: 9px 14px !important;
            font-size: 0.8rem !important;
            margin: 0 6px 10px !important;
        }
        
        /* ========== FOOTER SPACER MOBILE EKSTRA KECIL ========== */
        .footer-spacer {
            height: 10px !important;
        }
        
        /* Grid 1 kolom untuk layar sangat kecil */
        .row-cols-md-3 {
            grid-template-columns: 1fr !important;
        }
    }

    /* Responsive Design - Existing styles kept for compatibility */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px 0 15px;
        }

        .blog-title {
            font-size: 1.8rem;
        }

        .blog-meta {
            font-size: 0.9rem;
            gap: 15px;
        }

        .blog-content {
            font-size: 1rem;
            text-align: left;
            margin-bottom: 15px;
        }

        .highlight-box {
            padding: 25px;
            font-size: 1.05rem;
            margin: 25px 0;
        }

        .blog-images-container {
            margin: 30px 0;
        }

        .blog-image-wrapper {
            margin-bottom: 20px;
        }

        .blog-body {
            padding: 0 20px 15px;
        }

        .content-section {
            margin-bottom: 25px;
        }

        .related-section {
            padding: 30px 0;
            margin-top: 30px;
        }

        .related-title {
            font-size: 1.3rem;
        }

        .footer-spacer {
            height: 20px;
        }
    }

    @media (max-width: 576px) {
        .blog-title {
            font-size: 1.5rem;
        }

        .blog-meta {
            flex-direction: column;
            gap: 8px;
        }

        .blog-body {
            padding: 0 15px 10px;
        }

        .blog-content {
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .highlight-box {
            padding: 20px;
            font-size: 1rem;
            margin: 20px 0;
        }

        .back-btn {
            width: 100%;
            justify-content: center;
            padding: 12px 25px;
        }

        .blog-image-container {
            border-radius: 10px;
        }

        .image-caption {
            font-size: 0.85rem;
        }

        .content-section {
            margin-bottom: 20px;
        }

        .related-card-body {
            padding: 15px;
        }

        .related-card-title {
            font-size: 1rem;
        }

        .related-image {
            height: 120px;
        }

        .footer-spacer {
            height: 15px;
        }
    }

    @media (max-width: 400px) {
        .blog-title {
            font-size: 1.3rem;
        }

        .blog-header {
            padding: 0 10px;
        }

        .blog-body {
            padding: 0 10px 5px;
        }

        .blog-images-container {
            margin: 25px 0;
        }

        .content-section {
            margin-bottom: 15px;
        }

        .footer-spacer {
            height: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="blog-detail-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb-section">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('blog.index') }}">Blog</a>
                        </li>
                        <li class="breadcrumb-item active">{{ Str::limit($blog['title'], 25) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        

        <section class="blog-detail-content">
            <!-- Blog Header -->
            <div class="blog-header">
                <h1 class="blog-title">{{ $blog['title'] }}</h1>
                <div class="blog-meta">
                    <div class="meta-item">
                        <i class="far fa-calendar"></i>
                        <span>Dipublikasikan: {{ date('d M Y', strtotime($blog['created_at'] ?? now())) }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-clock"></i>
                        <span>5 min read</span>
                    </div>
                </div>
            </div>

            <!-- Blog Images Container - Minimalis Layout -->
            <div class="blog-body">
                <div class="blog-images-container">
                    <!-- Main Image -->
                    <div class="blog-image-wrapper">
                        <div class="blog-image-container">
                            <img src="{{ asset('storage/images/' . $blog['image']) }}" 
                                 class="blog-image" 
                                 alt="{{ $blog['title'] }}"
                                 onerror="this.src='https://via.placeholder.com/800x450/FFF8F0/8B0000?text=Poppy+Suhaimi+Craft'">
                        </div>
                        <div class="image-caption">Gambar Produk: {{ $blog['title'] }}</div>
                    </div>

                    <!-- Second Image -->
                    @if(!empty($blog['image2']))
                    <div class="blog-image-wrapper">
                        <div class="blog-image-container">
                            <img src="{{ asset('storage/images/' . $blog['image2']) }}" 
                                 class="blog-image" 
                                 alt="{{ $blog['title'] }} - Detail"
                                 onerror="this.src='https://via.placeholder.com/800x450/FFF8F0/8B0000?text=Poppy+Suhaimi+Craft'">
                        </div>
                        <div class="image-caption">Gambar Detail: {{ $blog['title'] }}</div>
                    </div>
                    @endif
                </div>

                <!-- Blog Content -->
                <div class="content-section">
                    <div class="blog-content">
                        {!! nl2br(e($blog['content'])) !!}
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Articles -->
        @if(isset($relatedBlogs) && count($relatedBlogs) > 0)
        <section class="related-section">
            <div class="container">
                <h3 class="related-title">📚 Artikel Terkait</h3>
                <div class="row">
                    @foreach($relatedBlogs as $relatedBlog)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="{{ route('blog.show', $relatedBlog['slug']) }}" class="related-card">
                            <img src="{{ asset('storage/images/' . $relatedBlog['image']) }}" 
                                 class="related-image" 
                                 alt="{{ $relatedBlog['title'] }}"
                                 onerror="this.src='https://via.placeholder.com/400x200/FFF8F0/8B0000?text=Poppy+Suhaimi+Craft'">
                            <div class="related-card-body">
                                <h4 class="related-card-title">{{ $relatedBlog['title'] }}</h4>
                                <p class="related-card-excerpt">
                                    {{ Str::limit($relatedBlog['excerpt'], 70) }}
                                </p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Footer Spacer -->
        <div class="footer-spacer"></div>
    </div>
</div>
@endsection