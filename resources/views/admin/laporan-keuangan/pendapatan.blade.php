@extends('layouts.admin')
@php
    use Illuminate\Support\Str;
@endphp
@section('title', 'Laporan Pendapatan')
@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0">Laporan Pendapatan</h2>
            <p class="text-muted mb-0">Kelola dan pantau semua sumber pendapatan</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAddIncome">
                <i class="fas fa-plus-circle me-2"></i>Tambah Manual
            </button>
            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i>Ekspor
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.laporan-keuangan.pendapatan.pdf', request()->only('from','to')) }}">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.laporan-keuangan.pendapatan.excel', request()->only('from','to')) }}">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan-keuangan.pendapatan') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.laporan-keuangan.pendapatan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-redo me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-primary mb-1">Order Selesai</h6>
                            <h3 class="mb-0">Rp {{ number_format($totalOrders, 0, ',', '.') }}</h3>
                            <small class="text-muted">{{ $orders->count() }} transaksi</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-bag fa-2x text-primary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-success mb-1">Pendapatan Manual</h6>
                            <h3 class="mb-0">Rp {{ number_format($totalManual, 0, ',', '.') }}</h3>
                            <small class="text-muted">{{ $manualIncomes->total() }} entri</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-hand-holding-usd fa-2x text-success opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-info mb-1">Total Pendapatan</h6>
                            <h3 class="mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h3>
                            <small class="text-muted">Gabungan semua sumber</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-line fa-2x text-info opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Incomes Table -->
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-money-bill-wave me-2"></i>Pendapatan Manual
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="150">Tanggal</th>
                            <th>Judul</th>
                            <th width="150" class="text-end">Jumlah</th>
                            <th>Keterangan</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($manualIncomes as $income)
                        <tr>
                            <td>
                                <div class="small text-muted">{{ $income->created_at->translatedFormat('d M Y') }}</div>
                                <div class="small">{{ $income->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <strong>{{ $income->title }}</strong>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-success text-white p-2">
                                    Rp {{ number_format($income->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                @if($income->notes)
                                <span class="text-muted small">{{ Str::limit($income->notes, 50) }}</span>
                                @else
                                <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.laporan-keuangan.pendapatan.destroy', $income->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus pendapatan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-money-bill-wave fa-2x mb-3"></i>
                                    <p>Belum ada pendapatan manual</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Enhanced Pagination - DIPERBAIKI -->
            @if($manualIncomes->total() > 10)
            <div class="pagination-container border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap py-3 px-4">
                    <div class="pagination-info text-muted">
                        Menampilkan <strong>{{ $manualIncomes->firstItem() ?? 0 }}</strong> - 
                        <strong>{{ $manualIncomes->lastItem() ?? 0 }}</strong> dari 
                        <strong>{{ $manualIncomes->total() }}</strong> pendapatan manual
                    </div>
                    
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-custom mb-0">
                            {{-- Previous Page Link --}}
                            @if ($manualIncomes->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-hidden="true">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $manualIncomes->previousPageUrl() }}" aria-label="Previous">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif
                            
                            {{-- Pagination Elements --}}
                            @php
                                // Custom pagination logic to show limited page numbers
                                $current = $manualIncomes->currentPage();
                                $last = $manualIncomes->lastPage();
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
                                    echo '<li class="page-item"><a class="page-link" href="' . $manualIncomes->url(1) . '">1</a></li>';
                                    if ($start > 2) {
                                        echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                    }
                                }
                                
                                // Show page numbers
                                for ($page = $start; $page <= $end; $page++) {
                                    if ($page == $current) {
                                        echo '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                                    } else {
                                        echo '<li class="page-item"><a class="page-link" href="' . $manualIncomes->url($page) . '">' . $page . '</a></li>';
                                    }
                                }
                                
                                // Always show last page if needed
                                if ($end < $last) {
                                    if ($end < $last - 1) {
                                        echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="' . $manualIncomes->url($last) . '">' . $last . '</a></li>';
                                }
                            @endphp
                            
                            {{-- Next Page Link --}}
                            @if ($manualIncomes->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $manualIncomes->nextPageUrl() }}" aria-label="Next">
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

    <!-- Orders Table -->
    @if($orders->count() > 0)
    <div class="card shadow mt-4">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-shopping-cart me-2"></i>Pendapatan dari Order
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="150">Tanggal Selesai</th>
                            <th>Invoice</th>
                            <th width="120" class="text-end">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <div class="small text-muted">{{ $order->updated_at->translatedFormat('d M Y') }}</div>
                                <div class="small">{{ $order->updated_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none">
                                    {{ $order->invoice }}
                                </a>
                            </td>
                            <td class="text-end">
                                <span class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Selesai</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal Add Income -->
<div class="modal fade" id="modalAddIncome" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.laporan-keuangan.pendapatan.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Pendapatan Manual
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Judul *</label>
                        <input type="text" name="title" class="form-control" placeholder="Judul" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah (Rp) *</label>
                        <input type="number" name="amount" step="1000" min="0" class="form-control" placeholder="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="datetime-local" name="occurred_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pembelian</label>
                        <select class="form-select" name="category">
                            <option value="">Pilih Kategori</option>
                            <option value="jasa">Offline</option>
                            <option value="investasi">Instagram</option>
                            <option value="hibah">Tiktok</option>
                            <option value="lainnya">Shopee</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Deskripsi pendapatan..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
</script>
@endif
@endsection

@section('styles')
<style>
.table th {
    border-top: none;
    font-weight: 600;
}
.badge.bg-success.text-white {
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Pagination Custom Styling */
.pagination-container {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
}

.pagination-custom {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    margin: 0;
    padding: 0;
    flex-wrap: wrap;
}

.pagination-custom .page-item {
    margin: 0;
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
    border-color: #1cc88a;
    color: #1cc88a;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(28, 200, 138, 0.2);
}

.pagination-custom .page-item.active .page-link {
    background: linear-gradient(135deg, #1cc88a, #2de4a0);
    border-color: #1cc88a;
    color: white;
    box-shadow: 0 4px 8px rgba(28, 200, 138, 0.3);
}

.pagination-custom .page-item.disabled .page-link {
    color: #adb5bd;
    background: #f8f9fa;
    border-color: #e9ecef;
    cursor: not-allowed;
    opacity: 0.6;
}

.pagination-custom .page-link .fa-chevron-left,
.pagination-custom .page-link .fa-chevron-right {
    font-size: 0.8rem;
}

.pagination-custom .page-item.ellipsis {
    display: inline-block;
    padding: 8px 5px;
    color: #6c757d;
    font-weight: 600;
}

.pagination-info {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
    margin-right: 20px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .pagination-container {
        flex-direction: column;
        gap: 15px;
    }
    
    .pagination-info {
        margin-right: 0;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .pagination-custom .page-link {
        padding: 6px 10px;
        min-width: 36px;
        font-size: 0.85rem;
    }
    
    /* Show fewer page numbers on mobile */
    .pagination-custom .page-item:not(.active):not(:first-child):not(:last-child):not(.ellipsis) {
        display: none;
    }
    
    .pagination-custom .page-item.ellipsis {
        display: inline-block !important;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll to top on pagination click
    const paginationLinks = document.querySelectorAll('.pagination-custom a.page-link');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(() => {
                window.scrollTo({
                    top: document.querySelector('.card').offsetTop - 20,
                    behavior: 'smooth'
                });
            }, 100);
        });
    });
});
</script>
@endsection