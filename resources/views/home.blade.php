@extends('layouts.app')

@section('styles')
<style>
    /* Custom button */
    .btn-maroon {
        background: var(--maroon);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-maroon:hover {
        background: var(--maroon-dark);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(139, 0, 0, 0.15);
    }
    
    .btn-outline-maroon {
        border: 2px solid var(--maroon);
        color: var(--maroon);
        padding: 8px 23px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-maroon:hover {
        background: var(--maroon);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(139, 0, 0, 0.15);
    }
    
    /* Hero Section */
    .hero {
        padding: 100px 0 80px;
        background: linear-gradient(135deg, var(--cream) 0%, #fff 100%);
        position: relative;
        overflow: hidden;
    }
    
    .hero:before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(139, 0, 0, 0.05);
        top: -150px;
        right: -150px;
    }
    
    .hero:after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(212, 175, 55, 0.05);
        bottom: -100px;
        left: -100px;
    }
    
    .hero .badge {
        font-weight: 500;
        letter-spacing: 1.5px;
        padding: 8px 15px;
        border-radius: 30px;
        background: linear-gradient(45deg, var(--maroon-light), var(--maroon)) !important;
        color: white;
    }
    
    .hero h1 {
        font-size: 3.2rem;
        font-weight: 800;
        margin: 20px 0;
        line-height: 1.2;
        color: var(--maroon-dark);
    }
    
    .hero h1 span.poppy {
        color: var(--maroon);
    }
    
    .hero h1 span.craft {
        color: #000;
    }
    
    .hero p {
        font-size: 1.15rem;
        margin-bottom: 30px;
        color: #666;
        max-width: 90%;
    }
    
    .hero-cta {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .hero-img-container {
        position: relative;
        z-index: 2;
    }
     .hero-img-container img {
        /* ----- PERUBAHAN ADA DI SINI ----- */
        max-width: 80%; /* Mengurangi lebar gambar menjadi 80% dari container-nya */
        height: auto; /* Memastikan rasio aspek tetap terjaga */
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(139, 0, 0, 0.1);
        transition: all 0.5s ease;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .hero h1 {
            font-size: 2.6rem;
        }
        
        .hero-img-container {
            margin-top: 40px;
        }
    }
    
    @media (max-width: 768px) {
        .hero {
            padding: 80px 0 60px;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 2.2rem;
        }
        
        .hero p {
            max-width: 100%;
            font-size: 1rem;
        }
        
        .hero-cta {
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 animate-fadeInUp">
                <span class="badge mb-3">HANDMADE PREMIUM</span>
                <h1><span class="poppy">Poppy Suhaimi</span> <span class="craft">Craft</span></h1>
                <p>Produk rajut handmade lokal, memadukan tradisi dengan tren masa kini. Dibuat dengan penuh cinta oleh pengrajin UMKM untuk Anda.</p>
                <div class="hero-cta">
                    <a href="#" class="btn btn-maroon btn-lg">Jelajahi Koleksi</a>
                   <a href="{{ route('tentang') }}" class="btn btn-outline-maroon btn-lg">Tentang Kami</a>
                </div>
            </div>
            <div class="col-md-6 text-center hero-img-container animate-fadeInUp" style="animation-delay: 0.3s">
                <img src="{{ asset('storage/images/poppy.png') }}" 
                     class="img-fluid rounded" 
                     alt="Poppy Suhaimi Craft">
            </div>
        </div>
    </div>
</section>

{{-- Section Best Seller --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">🌟 Produk Best Seller 🌟</h2>
            <a href="{{ route('product.index') }}" class="btn btn-outline-maroon">
                Lihat Semua →
            </a>
        </div>

        <div class="row">
            @forelse($bestSellers as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        <img src="{{ $product->photos->first() 
                            ? asset('storage/' . $product->photos->first()->path_gambar) 
                            : 'https://via.placeholder.com/400x400?text=No+Image' }}" 
                            class="card-img-top rounded-top-4" 
                            alt="{{ $product->nama_produk }}" 
                            style="object-fit: cover; height: 250px;">

                        <div class="card-body d-flex flex-column">
                            <h6 class="text-muted">{{ $product->kategori }}</h6>
                            <h5 class="fw-bold">{{ $product->nama_produk }}</h5>
                            <p class="text-maroon fw-semibold mb-1">
                                Rp {{ number_format($product->minPrice(), 0, ',', '.') }}
                            </p>
                            <small class="text-secondary">Stok: {{ $product->stokTotal() }}</small>

                            <div class="mt-auto d-flex gap-2 pt-3">
                                @auth
                                    <a href="{{ route('order.beli', $product->id) }}" 
                                       class="btn btn-maroon flex-fill">Beli</a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-maroon w-100">Keranjang</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-maroon flex-fill">Beli</a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-maroon flex-fill">Keranjang</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Belum ada produk best seller.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Section Custom Order --}}
<section class="text-center py-5 bg-white">
    <div class="container">
        <span class="d-inline-block text-uppercase fw-semibold text-secondary border border-secondary rounded-pill px-3 py-1 mb-3">
            🎨 CUSTOM ORDER
        </span>

        <h2 class="fw-bold mb-3" style="color: var(--maroon-dark);">
            Pesan Sesuai Keinginan Anda
        </h2>

        <p class="text-muted mb-4">
            Buat produk kerajinan tangan yang sesuai dengan kebutuhan dan selera Anda.<br>
            Dikerjakan oleh pengrajin berpengalaman dengan kualitas terjamin.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('custom.order') }}" class="btn btn-maroon px-4 py-2 fw-semibold">
                Mulai Custom Order
            </a>
            <a href="{{ route('product.index') }}" class="btn btn-outline-maroon px-4 py-2 fw-semibold">
                Lihat Koleksi
            </a>
        </div>

      
</section>


<!-- Section Mengapa Memilih Kami -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="color: var(--maroon-dark);">
            Mengapa Memilih Kami
        </h2>
        <p class="text-muted mb-5">
            Komitmen kami terhadap kualitas dan kepuasan pelanggan
        </p>

        <div class="row justify-content-center">
            <!-- Handmade Premium -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 hover-card">
                    <div style="font-size: 2.2rem;">✋</div>
                    <h5 class="fw-bold mt-3">Handmade Premium</h5>
                    <p class="text-muted">
                        Setiap produk dibuat dengan tangan oleh pengrajin berpengalaman
                        dengan perhatian penuh pada detail.
                    </p>
                </div>
            </div>

            <!-- Kualitas Terjamin -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 hover-card">
                    <div style="font-size: 2.2rem;">✓</div>
                    <h5 class="fw-bold mt-3">Kualitas Terjamin</h5>
                    <p class="text-muted">
                        Menggunakan bahan terbaik dan proses kontrol kualitas yang ketat
                        di setiap tahap produksi.
                    </p>
                </div>
            </div>

            <!-- Desain Autentik -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 hover-card">
                    <div style="font-size: 2.2rem;">🎨</div>
                    <h5 class="fw-bold mt-3">Desain Autentik</h5>
                    <p class="text-muted">
                        Memadukan keindahan tradisional dengan sentuhan modern yang elegan
                        dan timeless.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Efek hover pada card */
    .hover-card {
        transition: all 0.3s ease;
        background: #fff;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(139, 0, 0, 0.1);
    }
</style>

@endsection


@section('scripts')
<script>
    // Script khusus untuk halaman home jika diperlukan
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Home page loaded');
    });
</script>
@endsection