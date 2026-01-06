@extends('layouts.admin')

@section('title', 'Detail Ulasan - ' . $review->user->name)

@section('styles')
<style>
    .review-detail-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    .review-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 12px 12px 0 0;
    }
    .review-media {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 10px;
    }
    .media-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
        aspect-ratio: 1;
    }
    .media-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .media-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
    }
    .media-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
    }
    .media-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        border-radius: 12px;
    }
    .media-item:hover .media-overlay {
        opacity: 1;
    }
    .media-icon {
        color: white;
        font-size: 1.5rem;
    }
    .media-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .rating-stars {
        color: #ffc107;
        font-size: 1.2rem;
    }
    .user-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
    }
    .info-label {
        font-weight: 600;
        color: #495057;
        min-width: 120px;
    }
    .review-text {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        line-height: 1.6;
    }
    
    /* Custom Order Styles */
    .custom-order-icon {
        background: linear-gradient(135deg, #8B0000, #a52a2a);
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .custom-order-badge {
        background: linear-gradient(135deg, #8B0000, #a52a2a);
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 8px;
    }
    .custom-detail-section {
        background: rgba(139, 0, 0, 0.05);
        border-radius: 8px;
        padding: 15px;
        border-left: 4px solid #8B0000;
        margin-top: 10px;
    }
    .custom-detail-label {
        font-size: 0.75rem;
        color: #8B0000;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .custom-detail-value {
        font-size: 0.9rem;
        color: #495057;
        line-height: 1.4;
    }
    
    /* Modal Styles */
    .media-modal .modal-dialog {
        max-width: 90%;
        max-height: 90vh;
    }
    .media-modal .modal-content {
        background: transparent;
        border: none;
    }
    .media-modal .modal-body {
        padding: 0;
        text-align: center;
        background: rgba(0,0,0,0.9);
    }
    .media-modal img,
    .media-modal video {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }
    .media-modal .btn-close {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1060;
    }
    .media-navigation {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 20px;
        transform: translateY(-50%);
        z-index: 1050;
    }
    .nav-btn {
        background: rgba(255,255,255,0.2);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }
    .nav-btn:hover {
        background: rgba(255,255,255,0.3);
        transform: scale(1.1);
    }
    .media-counter {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Detail Ulasan</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.reviews.index') }}">Rating & Ulasan</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="review-detail-card">
                <!-- Header -->
                <div class="review-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <img src="{{ $review->user->photo ? asset('uploads/profile/' . $review->user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($review->user->name) . '&background=fff&color=667eea&size=100' }}" 
                                     class="user-avatar me-3" alt="{{ $review->user->name }}">
                                <div>
                                    <h3 class="mb-1">{{ $review->user->name }}</h3>
                                    <p class="mb-1 opacity-75">{{ $review->user->email }}</p>
                                    <div class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $review->rating ? '' : '-half-alt' }}"></i>
                                        @endfor
                                        <span class="ms-2">({{ $review->rating }}/5)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.reviews.index') }}" class="btn btn-light">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus ulasan ini?')">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-4">
                    <div class="row">
                        <!-- Informasi Produk -->
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3"><i class="fas fa-shopping-bag me-2 text-primary"></i>Informasi Produk</h5>
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        // Cek apakah ini custom order atau regular order
                                        $isCustomOrder = $review->orderItem && $review->orderItem->order && $review->orderItem->order->jenis_pesanan == 'custom';
                                    @endphp
                                    
                                    @if($isCustomOrder)
                                    <!-- Tampilan untuk Custom Order -->
                                    <div class="d-flex align-items-center">
                                        <div class="custom-order-icon me-3">
                                            <i class="fas fa-palette"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                {{ $review->orderItem->jenis_produk ?? 'Produk Custom' }}
                                                <span class="custom-order-badge">
                                                    <i class="fas fa-palette me-1"></i>Custom
                                                </span>
                                            </h6>
                                            <p class="text-muted mb-0">Pesanan Kustom</p>
                                            
                                            <!-- Detail Custom Order -->
                                            @if($review->orderItem && $review->orderItem->deskripsi_custom)
                                            <div class="custom-detail-section mt-2">
                                                <div class="custom-detail-label">Deskripsi Custom:</div>
                                                <div class="custom-detail-value">{{ $review->orderItem->deskripsi_custom }}</div>
                                            </div>
                                            @endif

                                            <!-- Informasi Ukuran untuk Custom Order -->
                                            @if($review->orderItem && $review->orderItem->ukuran)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <strong>Ukuran:</strong> {{ $review->orderItem->ukuran }}
                                                </small>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @elseif($review->product)
                                    <!-- Tampilan untuk Regular Order -->
                                    <div class="d-flex align-items-center">
                                        @php
                                            $productPhoto = null;
                                            if ($review->product->photos && $review->product->photos->count() > 0) {
                                                $productPhoto = asset('storage/' . $review->product->photos->first()->path_gambar);
                                            }
                                        @endphp
                                        <img src="{{ $productPhoto ?: 'https://via.placeholder.com/80/667eea/fff?text=Produk' }}" 
                                             class="rounded me-3" width="60" height="60" alt="{{ $review->product->nama_produk }}">
                                        <div>
                                            <h6 class="mb-1">{{ $review->product->nama_produk }}</h6>
                                            <p class="text-muted mb-0">ID: {{ $review->product->id }}</p>
                                            
                                            @if($review->orderItem && $review->orderItem->size)
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    <strong>Ukuran:</strong> {{ $review->orderItem->size->ukuran ?? $review->orderItem->ukuran }}
                                                </small>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @else
                                    <!-- Fallback jika tidak ada data produk -->
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                        <p>Data produk tidak tersedia</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Ulasan -->
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-info"></i>Informasi Ulasan</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="info-label">ID Ulasan:</span>
                                        <span class="fw-bold">#{{ $review->id }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="info-label">Tanggal Dibuat:</span>
                                        <span>{{ $review->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="info-label">Terakhir Diupdate:</span>
                                        <span>{{ $review->updated_at->format('d M Y H:i') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="info-label">Status:</span>
                                        <span class="badge bg-success">Aktif</span>
                                    </div>
                                    @if($isCustomOrder)
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="info-label">Jenis Pesanan:</span>
                                        <span class="badge bg-gradient" style="background: linear-gradient(135deg, #8B0000, #a52a2a);">
                                            <i class="fas fa-palette me-1"></i>Custom
                                        </span>
                                    </div>
                                    @else
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="info-label">Jenis Pesanan:</span>
                                        <span class="badge bg-primary">
                                            <i class="fas fa-box me-1"></i>Regular
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Isi Ulasan -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3"><i class="fas fa-comment me-2 text-success"></i>Isi Ulasan</h5>
                            <div class="review-text">
                                @if($review->review_text)
                                    <p class="mb-0">{{ $review->review_text }}</p>
                                @else
                                    <p class="text-muted text-center mb-0">
                                        <i class="fas fa-comment-slash me-2"></i>Tidak ada teks ulasan
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Media Ulasan -->
                    @php
                        // Menggunakan accessor media_urls dari model
                        $mediaUrls = $review->media_urls;
                    @endphp
                    @if(!empty($mediaUrls))
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">
                                <i class="fas fa-images me-2 text-warning"></i>Media Ulasan 
                                <span class="badge bg-primary ms-2">{{ count($mediaUrls) }} file</span>
                            </h5>
                            <div class="review-media">
                                @foreach($mediaUrls as $index => $mediaUrl)
                                @php
                                    $extension = pathinfo($mediaUrl, PATHINFO_EXTENSION);
                                    $isVideo = in_array(strtolower($extension), ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm']);
                                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                                @endphp
                                <div class="media-item" onclick="openMediaModal({{ $index }})">
                                    @if($isImage)
                                        <img src="{{ $mediaUrl }}" 
                                             alt="Review Media {{ $index + 1 }}"
                                             class="media-image">
                                        <div class="media-overlay">
                                            <i class="fas fa-search-plus media-icon"></i>
                                        </div>
                                    @elseif($isVideo)
                                        <video class="media-video" muted>
                                            <source src="{{ $mediaUrl }}" type="video/{{ $extension }}">
                                        </video>
                                        <div class="media-overlay">
                                            <i class="fas fa-play-circle media-icon"></i>
                                        </div>
                                        <div class="media-badge">Video</div>
                                    @else
                                        <div class="media-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-file fa-2x text-muted"></i>
                                        </div>
                                        <div class="media-overlay">
                                            <i class="fas fa-download media-icon"></i>
                                        </div>
                                        <div class="media-badge">File</div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Informasi Customer -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3"><i class="fas fa-user me-2 text-primary"></i>Informasi Customer</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="info-label">Nama:</span>
                                                <span>{{ $review->user->name }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="info-label">Email:</span>
                                                <span>{{ $review->user->email }}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="info-label">Telepon:</span>
                                                <span>{{ $review->user->phone ?? '-' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="info-label">Bergabung:</span>
                                                <span>{{ $review->user->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @if($review->user)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('admin.customers.show', $review->user) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i> Lihat Profil Customer
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Media Modal -->
<div class="modal fade media-modal" id="mediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="modal-body">
                <div id="mediaCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" id="carousel-inner">
                        <!-- Media items will be dynamically inserted here -->
                    </div>
                    
                    <!-- Navigation -->
                    @if(count($mediaUrls) > 1)
                    <div class="media-navigation">
                        <button class="nav-btn carousel-control-prev" type="button" data-bs-target="#mediaCarousel" data-bs-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="nav-btn carousel-control-next" type="button" data-bs-target="#mediaCarousel" data-bs-slide="next">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    
                    <!-- Counter -->
                    <div class="media-counter">
                        <span id="currentMedia">1</span> / <span id="totalMedia">{{ count($mediaUrls) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let mediaItems = @json($mediaUrls);
    let currentMediaIndex = 0;

    function openMediaModal(index) {
        currentMediaIndex = index;
        updateCarousel();
        const modal = new bootstrap.Modal(document.getElementById('mediaModal'));
        modal.show();
    }

    function updateCarousel() {
        const carouselInner = document.getElementById('carousel-inner');
        carouselInner.innerHTML = '';

        mediaItems.forEach((mediaUrl, index) => {
            const extension = mediaUrl.split('.').pop().toLowerCase();
            const isVideo = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'].includes(extension);
            
            const carouselItem = document.createElement('div');
            carouselItem.className = `carousel-item ${index === currentMediaIndex ? 'active' : ''}`;
            
            if (isVideo) {
                carouselItem.innerHTML = `
                    <video class="d-block w-100" controls autoplay>
                        <source src="${mediaUrl}" type="video/${extension}">
                        Browser Anda tidak mendukung pemutar video.
                    </video>
                `;
            } else {
                carouselItem.innerHTML = `
                    <img src="${mediaUrl}" class="d-block w-100" alt="Media ${index + 1}">
                `;
            }
            
            carouselInner.appendChild(carouselItem);
        });

        // Initialize carousel if multiple items
        if (mediaItems.length > 1) {
            const carousel = new bootstrap.Carousel(document.getElementById('mediaCarousel'));
        }
    }

    function updateCounter() {
        document.getElementById('currentMedia').textContent = currentMediaIndex + 1;
        document.getElementById('totalMedia').textContent = mediaItems.length;
    }

    // Event listeners for carousel
    document.addEventListener('DOMContentLoaded', function() {
        const mediaCarousel = document.getElementById('mediaCarousel');
        if (mediaCarousel) {
            mediaCarousel.addEventListener('slid.bs.carousel', function(event) {
                currentMediaIndex = event.to;
                updateCounter();
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('mediaModal');
            if (modal && modal.classList.contains('show')) {
                if (e.key === 'ArrowLeft') {
                    currentMediaIndex = currentMediaIndex > 0 ? currentMediaIndex - 1 : mediaItems.length - 1;
                    updateCarousel();
                    updateCounter();
                } else if (e.key === 'ArrowRight') {
                    currentMediaIndex = currentMediaIndex < mediaItems.length - 1 ? currentMediaIndex + 1 : 0;
                    updateCarousel();
                    updateCounter();
                } else if (e.key === 'Escape') {
                    bootstrap.Modal.getInstance(modal).hide();
                }
            }
        });

        // Close modal when clicking on backdrop
        document.getElementById('mediaModal').addEventListener('click', function(e) {
            if (e.target === this) {
                bootstrap.Modal.getInstance(this).hide();
            }
        });
    });
</script>
@endsection