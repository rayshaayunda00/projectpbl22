@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('styles')
<style>
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #800000, #a00000);
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: white;
    }
    
    .stats-number {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #1f2937, #374151);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .stats-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-modern {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    .table-modern th {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        font-weight: 700;
        color: #374151;
        padding: 16px 20px;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-modern td {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
    }
    
    .table-modern tbody tr {
        transition: all 0.3s ease;
    }
    
    .table-modern tbody tr:hover {
        background: #f8fafc;
    }
    
    .product-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    
    .product-image:hover {
        transform: scale(1.1);
        border-color: #800000;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 70px;
        justify-content: center;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-action.btn-info { background: #0dcaf0 !important; color: white !important; }
    .btn-action.btn-warning { background: #ffc107 !important; color: black !important; }
    .btn-action.btn-danger { background: #dc3545 !important; color: white !important; }
    
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.4;
    }
    
    .size-badge {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        margin: 2px;
        display: inline-block;
    }
    
    .dropdown-custom .dropdown-toggle {
        background: rgba(128, 0, 0, 0.1);
        border: 1px solid rgba(128, 0, 0, 0.2);
        color: #800000;
        font-weight: 600;
    }
    
    .dropdown-custom .dropdown-toggle:hover {
        background: rgba(128, 0, 0, 0.2);
        border-color: rgba(128, 0, 0, 0.3);
    }
    
    .dropdown-custom .dropdown-menu {
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        border-radius: 8px;
    }
    
    .dropdown-custom .dropdown-item {
        padding: 10px 15px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .dropdown-custom .dropdown-item:hover {
        background: #800000;
        color: white;
    }
    
    /* Best Seller Badge Style */
    .best-seller-badge {
        background: linear-gradient(135deg, #d4af37, #f7ef8a);
        color: #000;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 3px 10px rgba(212, 175, 55, 0.3);
        border: 2px solid #d4af37;
    }
    
    .best-seller-icon {
        color: #ff6b6b;
    }
    
    .no-best-seller {
        color: #94a3b8;
        font-style: italic;
    }
    
    /* Pagination Styles - DIPERBAIKI */
    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 0;
    }
    
    .pagination-custom .page-item {
        margin: 0 2px;
    }
    
    .pagination-custom .page-link {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 8px 14px;
        font-weight: 600;
        color: #495057;
        background: white;
        transition: all 0.2s ease;
        min-width: 42px;
        text-align: center;
    }
    
    .pagination-custom .page-link:hover {
        background: #f8f9fa;
        border-color: #800000;
        color: #800000;
        transform: translateY(-1px);
    }
    
    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #800000, #a00000);
        border-color: #800000;
        color: white;
    }
    
    .pagination-custom .page-item.disabled .page-link {
        color: #adb5bd;
        background: #f8f9fa;
        border-color: #e9ecef;
        cursor: not-allowed;
    }
    
    .pagination-info {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
        margin-right: 20px;
    }
    
    .pagination-container {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 15px 25px;
        border-top: 1px solid #e9ecef;
    }
    
    @media (max-width: 768px) {
        .stats-card {
            margin-bottom: 15px;
            padding: 20px;
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }
        
        .stats-number {
            font-size: 1.8rem;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }
        
        .btn-action {
            width: 100%;
            min-width: auto;
        }
        
        .table-modern {
            font-size: 0.9rem;
        }
        
        .best-seller-badge {
            font-size: 0.7rem;
            padding: 4px 8px;
        }
        
        .pagination-container {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .pagination-info {
            margin-right: 0;
            margin-bottom: 10px;
        }
        
        .pagination-custom .page-link {
            padding: 6px 10px;
            min-width: 36px;
            font-size: 0.85rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold" style="color: #800000;">Manajemen Produk</h2>
                    <p class="text-muted mb-0">Kelola produk dan inventory toko Anda</p>
                </div>
                <div>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Produk -->
    <div class="row mb-4">
        <!-- Card Total Produk dengan Dropdown -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #800000, #a00000);">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stats-number" id="totalProduk">{{ $statistik['total'] }}</div>
                <div class="stats-label" id="kategoriLabel">Semua Produk</div>
                
                <div class="dropdown dropdown-custom mt-3">
                    <button class="btn btn-sm dropdown-toggle w-100" type="button" id="kategoriDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter me-2"></i>Pilih Kategori
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="kategoriDropdown">
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="semua">
                            <i class="fas fa-th me-2"></i>Semua Produk
                        </a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="anak">
                            <i class="fas fa-child me-2"></i>Anak-anak
                        </a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="remaja">
                            <i class="fas fa-user me-2"></i>Remaja
                        </a></li>
                        <li><a class="dropdown-item kategori-item" href="#" data-kategori="dewasa">
                            <i class="fas fa-user-tie me-2"></i>Dewasa
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Card Pre-Order -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #198754, #20c997);">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stats-number">{{ $statistik['preorder'] }}</div>
                <div class="stats-label">Produk Pre-Order</div>
                <p class="text-muted mb-0 mt-2 small">Menunggu produksi</p>
            </div>
        </div>
        
        <!-- Card Ready Stock -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #0dcaf0, #6ea8fe);">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stats-number">{{ $statistik['ready'] }}</div>
                <div class="stats-label">Produk Ready Stock</div>
                <p class="text-muted mb-0 mt-2 small">Siap dikirim</p>
            </div>
        </div>
        
        <!-- Card Best Seller -->
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #d4af37, #f7ef8a);">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="stats-number">{{ $statistik['best_seller'] ?? 0 }}</div>
                <div class="stats-label">Best Seller</div>
                <p class="text-muted mb-0 mt-2 small">Produk terlaris</p>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-modern">
                <div class="table-header bg-light px-4 py-3 border-bottom">
                    <h5 class="mb-0 fw-semibold text-dark">
                        <i class="fas fa-list me-2 text-primary"></i>
                        Daftar Produk
                    </h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga & Stok</th>
                                <th>Bahan</th>
                                <th>Status</th>
                                <th>Best Seller</th>
                                <th>Ukuran</th>
                                <th>Gambar</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $index => $p)
                            <tr>
                                <td class="ps-4 fw-bold">{{ ($produk->currentPage() - 1) * $produk->perPage() + $index + 1 }}</td>
                                
                                <td>
                                    <div>
                                        <h6 class="mb-1 fw-semibold text-dark">{{ $p->nama_produk }}</h6>
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($p->deskripsi, 50) }}
                                        </small>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $p->kategori }}
                                    </span>
                                </td>
                                
                                <td>
                                    <div>
                                        <strong class="text-primary">
                                            @if($p->harga)
                                                Rp {{ number_format($p->harga,0,',','.') }}
                                            @else
                                                <em class="text-muted">-</em>
                                            @endif
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            Stok: {{ $p->stok ?? '0' }}
                                        </small>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="text-dark">{{ $p->bahan }}</span>
                                </td>
                                
                                <td>
                                    @if($p->pre_order)
                                        <span class="badge bg-success rounded-pill py-2 px-3">
                                            <i class="fas fa-clock me-1"></i>Pre-Order
                                        </span>
                                    @else
                                        <span class="badge bg-info rounded-pill py-2 px-3">
                                            <i class="fas fa-check me-1"></i>Ready
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Kolom Best Seller -->
                                <td>
                                    @if($p->is_best_seller)
                                        <span class="best-seller-badge">
                                            <i class="fas fa-fire best-seller-icon"></i>
                                            Best Seller
                                        </span>
                                    @else
                                        <span class="no-best-seller">-</span>
                                    @endif
                                </td>
                                
                                <td>
                                    @forelse($p->sizes as $s)
                                        <div class="size-badge">
                                            <strong>{{ $s->nama_ukuran }}</strong><br>
                                            <small>Stok: {{ $s->stok ?? '0' }}</small><br>
                                            <small>Rp {{ $s->harga ? number_format($s->harga,0,',','.') : '-' }}</small>
                                        </div>
                                    @empty
                                        <span class="text-muted small">Tidak ada ukuran</span>
                                    @endforelse
                                </td>
                                
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse($p->photos as $photo)
                                            <img src="{{ asset('storage/'.$photo->path_gambar) }}" 
                                                 alt="Foto Produk" 
                                                 class="product-image"
                                                 data-bs-toggle="tooltip" 
                                                 data-bs-title="Foto Produk">
                                        @empty
                                            <span class="text-muted small">Tidak ada foto</span>
                                        @endforelse
                                        
                                        @if($p->panduan_ukuran)
                                            <a href="{{ asset('storage/'.$p->panduan_ukuran) }}" target="_blank" class="d-block">
                                                <img src="{{ asset('storage/'.$p->panduan_ukuran) }}" 
                                                     alt="Panduan Ukuran" 
                                                     class="product-image"
                                                     data-bs-toggle="tooltip" 
                                                     data-bs-title="Panduan Ukuran">
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="text-center pe-4">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.products.show', $p->id) }}" 
                                           class="btn-action btn-info" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>
                                        
                                        <a href="{{ route('admin.products.edit', $p->id) }}" 
                                           class="btn-action btn-warning"
                                           title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action btn-danger"
                                                    title="Hapus Produk"
                                                    onclick="return confirm('Yakin hapus produk {{ $p->nama_produk }}?')">
                                                <i class="fas fa-trash"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-cube"></i>
                                        <h5 class="fw-semibold mt-3">Belum ada produk</h5>
                                        <p class="mb-0">Mulai dengan menambahkan produk pertama Anda</p>
                                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus me-2"></i>Tambah Produk Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination - DIPERBAIKI -->
                @if($produk->hasPages())
                <div class="pagination-container">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="pagination-info">
                            Menampilkan <strong>{{ $produk->firstItem() ?? 0 }}</strong> - 
                            <strong>{{ $produk->lastItem() ?? 0 }}</strong> dari 
                            <strong>{{ $produk->total() }}</strong> produk
                        </div>
                        
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-custom">
                                {{-- Previous Page Link --}}
                                @if ($produk->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link" aria-hidden="true">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $produk->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif
                                
                                {{-- Pagination Elements --}}
                                @php
                                    // Custom pagination logic to show limited page numbers
                                    $current = $produk->currentPage();
                                    $last = $produk->lastPage();
                                    $start = max(1, $current - 1);
                                    $end = min($last, $current + 1);
                                    
                                    // Adjust start and end to show 3 pages if possible
                                    if ($end - $start < 2) {
                                        if ($start > 1) {
                                            $start = max(1, $end - 2);
                                        } elseif ($end < $last) {
                                            $end = min($last, $start + 2);
                                        }
                                    }
                                    
                                    // Always show page 1
                                    if ($start > 1) {
                                        echo '<li class="page-item"><a class="page-link" href="' . $produk->url(1) . '">1</a></li>';
                                        if ($start > 2) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                    }
                                    
                                    // Show page numbers
                                    for ($page = $start; $page <= $end; $page++) {
                                        if ($page == $current) {
                                            echo '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . $produk->url($page) . '">' . $page . '</a></li>';
                                        }
                                    }
                                    
                                    // Always show last page if needed
                                    if ($end < $last) {
                                        if ($end < $last - 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="' . $produk->url($last) . '">' . $last . '</a></li>';
                                    }
                                @endphp
                                
                                {{-- Next Page Link --}}
                                @if ($produk->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $produk->nextPageUrl() }}" aria-label="Next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link" aria-hidden="true">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dropdown kategori functionality
    const kategoriItems = document.querySelectorAll('.kategori-item');
    const totalProdukElement = document.getElementById('totalProduk');
    const kategoriLabelElement = document.getElementById('kategoriLabel');
    const dropdownToggle = document.getElementById('kategoriDropdown');
    
    // Data statistik dari PHP
    const statistik = {
        'semua': {{ $statistik['total'] }},
        'anak': {{ $statistik['anak'] }},
        'remaja': {{ $statistik['remaja'] }},
        'dewasa': {{ $statistik['dewasa'] }}
    };
    
    // Label untuk setiap kategori
    const kategoriLabels = {
        'semua': 'Semua Produk',
        'anak': 'Produk Anak-anak',
        'remaja': 'Produk Remaja',
        'dewasa': 'Produk Dewasa'
    };
    
    // Tambahkan event listener untuk setiap item dropdown
    kategoriItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            const kategori = this.getAttribute('data-kategori');
            const total = statistik[kategori];
            const label = kategoriLabels[kategori];
            
            // Update tampilan
            totalProdukElement.textContent = total;
            kategoriLabelElement.textContent = label;
            
            // Update teks dropdown dengan ikon
            const icon = this.querySelector('i').cloneNode(true);
            const text = document.createTextNode(' ' + this.textContent.trim());
            
            dropdownToggle.innerHTML = '';
            dropdownToggle.appendChild(icon);
            dropdownToggle.appendChild(text);
        });
    });

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Loading state untuk tombol hapus
    const deleteForms = document.querySelectorAll('form[action*="destroy"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            const originalHTML = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
            button.disabled = true;
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
            }, 3000);
        });
    });
});
</script>
@endsection