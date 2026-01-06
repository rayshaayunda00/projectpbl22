@extends('layouts.admin')

@section('title', 'Detail Custom Order - Admin Poppy Suhaimi Craft')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-2">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}" class="text-decoration-none">Kelola Pesanan</a></li>
                                    <li class="breadcrumb-item active text-gray-600">Detail Custom Order</li>
                                </ol>
                            </nav>
                            <div class="d-flex align-items-center">
                                <h4 class="mb-1 text-gray-800 me-3">
                                    <i class="fas fa-palette me-2 text-info"></i>
                                    Detail Custom Order
                                </h4>
                                <span class="badge bg-info fs-6 px-3 py-2">
                                    <i class="fas fa-palette me-1"></i>
                                    CUSTOM ORDER
                                </span>
                            </div>
                            <p class="text-muted mb-0">Invoice: <strong class="text-primary">{{ $order->invoice }}</strong></p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            @if($order->status == 'pending')
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmCustomModal">
                                <i class="fas fa-check me-2"></i>Konfirmasi Order
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status & Timeline -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Status & Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'dikemas' ? 'info' : ($order->status == 'dikirim' ? 'primary' : ($order->status == 'selesai' ? 'success' : 'danger'))) }} fs-6 px-4 py-2 rounded-pill">
                                    <i class="fas {{ $order->status == 'pending' ? 'fa-clock' : ($order->status == 'dikemas' ? 'fa-box' : ($order->status == 'dikirim' ? 'fa-shipping-fast' : ($order->status == 'selesai' ? 'fa-check-circle' : 'fa-times-circle'))) }} me-2"></i>
                                    {{ $order->status == 'pending' ? 'Menunggu Konfirmasi' : ($order->status == 'dikemas' ? 'Dikemas' : ($order->status == 'dikirim' ? 'Dikirim' : ($order->status == 'selesai' ? 'Selesai' : 'Dibatalkan'))) }}
                                </span>
                            </div>
                            <div class="timeline">
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Custom Order Dibuat</h6>
                                        <p class="text-muted mb-0 small">
                                            @if($order->checkout_at)
                                                {{ $order->getCheckoutWithTimezone()->translatedFormat('l, d F Y') }}<br>
                                                {{ $order->getCheckoutWithTimezone()->format('H:i') }} WIB
                                            @else
                                                {{ $order->created_at->translatedFormat('l, d F Y') }}<br>
                                                {{ $order->created_at->format('H:i') }} WIB
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                
                                @if($order->status == 'dikemas' || $order->status == 'dikirim' || $order->status == 'selesai')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-success"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Custom Order Dikonfirmasi</h6>
                                        <p class="text-muted mb-0 small">
                                            @if($order->confirmed_at)
                                                {{ $order->confirmed_at->translatedFormat('l, d F Y') }}<br>
                                                {{ $order->confirmed_at->format('H:i') }} WIB
                                            @else
                                                {{ $order->updated_at->translatedFormat('l, d F Y') }}<br>
                                                {{ $order->updated_at->format('H:i') }} WIB
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($order->status == 'dikirim' || $order->status == 'selesai')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Dikirim</h6>
                                        <p class="text-muted mb-0 small">
                                            @if($order->no_resi)
                                                No. Resi: <strong>{{ $order->no_resi }}</strong><br>
                                                Kurir: {{ $order->kurir }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($order->status == 'selesai')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-success"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Selesai</h6>
                                        <p class="text-muted mb-0 small">
                                            {{ $order->updated_at->translatedFormat('l, d F Y') }}<br>
                                            {{ $order->updated_at->format('H:i') }} WIB
                                        </p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($order->status == 'dibatalkan')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-danger"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Custom Order Dibatalkan</h6>
                                        <p class="text-muted mb-0 small">
                                            @if($order->updated_at)
                                                {{ $order->updated_at->translatedFormat('l, d F Y') }}<br>
                                                {{ $order->updated_at->format('H:i') }} WIB
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-gray-800 mb-3">Aksi</h6>
                            <div class="d-flex flex-column gap-2">
                                @if($order->status == 'pending')
                                <button type="button" class="btn btn-success w-100 py-2" data-bs-toggle="modal" data-bs-target="#confirmCustomModal">
                                    <i class="fas fa-check me-2"></i>Konfirmasi Order
                                </button>
                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-outline-danger w-100 py-2" 
                                            onclick="return confirm('Yakin ingin membatalkan custom order ini?')">
                                        <i class="fas fa-times me-2"></i>Batalkan Order
                                    </button>
                                </form>
                                @elseif($order->status == 'dikemas')
                                <button type="button" class="btn btn-info w-100 py-2" data-bs-toggle="modal" data-bs-target="#shipModal">
                                    <i class="fas fa-shipping-fast me-2"></i>Kirim Pesanan
                                </button>
                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-outline-danger w-100 py-2" 
                                            onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        <i class="fas fa-times me-2"></i>Batalkan Pesanan
                                    </button>
                                </form>
                                @elseif($order->status == 'dikirim')
                                <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-success w-100 py-2">
                                        <i class="fas fa-check-circle me-2"></i>Tandai Selesai
                                    </button>
                                </form>
                                @elseif($order->status == 'selesai')
                                <div class="alert alert-success mb-0 text-center py-2">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Custom order telah selesai
                                </div>
                                @elseif($order->status == 'dibatalkan')
                                <div class="alert alert-danger mb-0 text-center py-2">
                                    <i class="fas fa-times-circle me-2"></i>
                                    Custom order telah dibatalkan
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Custom Order -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-edit me-2 text-primary"></i>
                        Detail Custom Order
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->orderItems->count() > 0)
                        @foreach($order->orderItems as $item)
                        <div class="row border-bottom pb-4 mb-4">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-cube me-2"></i>Informasi Produk Custom
                                </h6>
                                <div class="mb-3">
                                    <label class="form-label small text-muted fw-bold">JENIS PRODUK</label>
                                    <p class="mb-0 text-gray-800 fs-6 fw-semibold">{{ $item->jenis_produk ?? 'Tidak ditentukan' }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted fw-bold">DESKRIPSI DETAIL</label>
                                    <div class="alert alert-light border">
                                        <p class="mb-0 text-gray-800">{{ $item->deskripsi_custom ?? 'Tidak ada deskripsi' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-receipt me-2"></i>Informasi Harga & Quantity
                                </h6>
                                <div class="row">
                                   <div class="col-6 mb-3">
    <label class="form-label small text-muted fw-bold">QUANTITY</label>
    @php
        $firstItem = $order->orderItems->first();
        // GUNAKAN FIELD quantity JIKA qty MASIH 0 (untuk data lama yang bermasalah)
        $currentQty = $firstItem ? ($firstItem->qty > 0 ? $firstItem->qty : $firstItem->quantity) : 0;
    @endphp
    
    @if($order->status == 'pending' && $currentQty == 0)
        <p class="mb-0 text-warning fs-6 fw-bold">
            <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi Admin
        </p>
    @elseif($currentQty > 0)
        <p class="mb-0 text-gray-800 fs-5 fw-bold">{{ $currentQty }} pcs</p>
        <small class="text-muted text-success">
            <i class="fas fa-check me-1"></i>Telah dikonfirmasi admin
        </small>
        
        {{-- Tampilkan debug info untuk sementara --}}
        <div class="mt-1 p-1 bg-light border rounded">
            <small class="text-muted">
                <strong>Debug:</strong> 
                qty={{ $firstItem->qty ?? 0 }}, 
                quantity={{ $firstItem->quantity ?? 0 }}
            </small>
        </div>
    @else
        <p class="mb-0 text-danger fs-6 fw-bold">
            <i class="fas fa-exclamation-triangle me-1"></i>Error: Quantity masih 0
        </p>
    @endif
</div>
                                    
                                    <div class="col-6 mb-3">
                                        <label class="form-label small text-muted fw-bold">HARGA PER PRODUK</label>
                                        @php
                                            $currentHarga = $firstItem ? $firstItem->harga : 0;
                                        @endphp
                                        
                                        @if($order->status == 'pending' && $currentHarga == 0)
                                            <p class="mb-0 text-warning fs-6 fw-bold">
                                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi Admin
                                            </p>
                                        @elseif($currentHarga > 0)
                                            <p class="mb-0 text-gray-800 fs-5 fw-bold">Rp {{ number_format($currentHarga, 0, ',', '.') }}</p>
                                            <small class="text-muted text-success">
                                                <i class="fas fa-check me-1"></i>Telah dikonfirmasi admin
                                            </small>
                                        @else
                                            <p class="mb-0 text-danger fs-6 fw-bold">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Error: Harga masih 0
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <div class="col-12">
                                        <label class="form-label small text-muted fw-bold">SUBTOTAL</label>
                                        @if($order->status == 'pending' && $order->subtotal == 0)
                                            <p class="mb-0 text-warning fs-5 fw-bold">
                                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi Admin
                                            </p>
                                        @elseif($order->subtotal > 0)
                                            <p class="mb-0 text-primary fs-4 fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                            <small class="text-muted text-success">
                                                <i class="fas fa-check me-1"></i>Telah dikonfirmasi admin
                                            </small>
                                        @else
                                            <p class="mb-0 text-danger fs-5 fw-bold">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Error: Subtotal masih 0
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h6 class="text-warning">Detail custom order tidak ditemukan</h6>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Customer -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-user me-2 text-primary"></i>
                        Informasi Customer
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">NAMA CUSTOMER</label>
                        <p class="mb-0 text-gray-800 fs-6">{{ $order->user->name ?? 'Guest' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">EMAIL</label>
                        <p class="mb-0 text-gray-800 fs-6">{{ $order->user->email ?? '-' }}</p>
                    </div>
                    @if($order->user)
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">TERDAFTAR SEJAK</label>
                        <p class="mb-0 text-gray-800">
                            {{ $order->user->created_at->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        Alamat Pengiriman
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->address)
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">NAMA PENERIMA</label>
                        <p class="mb-0 text-gray-800 fs-6 fw-semibold">{{ $order->address->nama_penerima }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">ALAMAT LENGKAP</label>
                        <p class="mb-0 text-gray-800 fs-6">{{ $order->address->alamat_lengkap }}</p>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-map-marker-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0 small">Informasi alamat tidak tersedia</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Pesanan -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Ringkasan Pesanan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">INVOICE</label>
                            <p class="mb-0 text-gray-800 font-monospace fs-6">{{ $order->invoice }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">TANGGAL ORDER</label>
                            <p class="mb-0 text-gray-800">
                                @if($order->checkout_at)
                                    {{ $order->getCheckoutWithTimezone()->translatedFormat('d F Y') }}<br>
                                    <small class="text-muted">{{ $order->getCheckoutWithTimezone()->format('H:i') }} WIB</small>
                                @else
                                    {{ $order->created_at->translatedFormat('d F Y') }}<br>
                                    <small class="text-muted">{{ $order->created_at->format('H:i') }} WIB</small>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">METODE PEMBAYARAN</label>
                            <p class="mb-0">
                                @if($order->status == 'pending')
                                <span class="badge bg-warning rounded-pill px-3 py-2">
                                    <i class="fas fa-clock me-1"></i>
                                    Menunggu Konfirmasi Admin
                                </span>
                                @elseif($order->payment_method == 'cod')
                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    <i class="fas fa-money-bill-wave me-1"></i>
                                    COD
                                </span>
                                @elseif($order->payment_method == 'transfer')
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    <i class="fas fa-university me-1"></i>
                                    Transfer
                                </span>
                                @elseif($order->payment_method == 'qris')
                                <span class="badge bg-info rounded-pill px-3 py-2">
                                    <i class="fas fa-qrcode me-1"></i>
                                    QRIS
                                </span>
                                @else
                                <span class="badge bg-warning rounded-pill px-3 py-2">
                                    <i class="fas fa-clock me-1"></i>
                                    Menunggu
                                </span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">STATUS</label>
                            <p class="mb-0 text-gray-800">
                                Diperbarui: {{ $order->updated_at->translatedFormat('d F Y H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    @if($order->no_resi)
                    <div class="row mt-3 pt-3 border-top">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-bold">NOMOR RESI</label>
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">{{ $order->no_resi }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-bold">KURIR PENGIRIMAN</label>
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">{{ $order->kurir }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Ringkasan Harga -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">SUBTOTAL PRODUK</label>
                            @if($order->subtotal > 0)
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                            @else
                            <p class="mb-0 text-warning fs-6 fw-bold">
                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                            </p>
                            @endif
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">ONGKOS KIRIM</label>
                            @if($order->ongkir > 0)
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</p>
                            @elseif($order->ongkir == 0 && $order->status == 'selesai')
                            <p class="mb-0 text-success fs-6 fw-bold">
                                <i class="fas fa-check me-1"></i>Gratis
                            </p>
                            @else
                            <p class="mb-0 text-warning fs-6 fw-bold">
                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                            </p>
                            @endif
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">TOTAL KESELURUHAN</label>
                            @if($order->total > 0)
                            <p class="mb-0 text-primary fs-4 fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            @else
                            <p class="mb-0 text-warning fs-5 fw-bold">
                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                            </p>
                            @endif
                        </div>
                    </div>

                    <!-- Catatan Admin -->
                    @if($order->catatan_admin)
                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label small text-muted fw-bold">CATATAN ADMIN</label>
                            <div class="alert alert-info">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-info-circle me-3 mt-1"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-gray-800">{{ $order->catatan_admin }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Custom Order -->
@if($order->status == 'pending')
<div class="modal fade" id="confirmCustomModal" tabindex="-1" aria-labelledby="confirmCustomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="confirmCustomModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Konfirmasi Custom Order
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.orders.update-custom', $order->id) }}" method="POST" id="confirmCustomForm">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <p class="text-muted mb-4">Masukkan rincian harga untuk custom order <strong>{{ $order->invoice }}</strong>.</p>
                    
                    <!-- Input Qty -->
                    <div class="mb-3">
                        <label for="qty" class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="qty" name="qty" 
                               required min="1" value="1" placeholder="Masukkan quantity">
                        <div class="form-text">Jumlah produk yang dipesan</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">Pilih Metode</option>
                            <option value="cod">COD (Bayar di Tempat)</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    
                    <!-- PERBAIKAN: Input harga per produk -->
                    <div class="mb-3">
                        <label for="harga_per_produk" class="form-label fw-semibold">Harga per Produk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control format-ribuan" id="harga_per_produk" name="harga_per_produk" 
                                   required placeholder="0" value="">
                            <input type="hidden" id="harga_per_produk_raw" name="harga_per_produk_raw">
                        </div>
                        <div class="form-text">Harga satuan untuk satu produk</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ongkir" class="form-label fw-semibold">Ongkos Kirim <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control format-ribuan" id="ongkir" name="ongkir" 
                                   required placeholder="0" value="">
                            <input type="hidden" id="ongkir_raw" name="ongkir_raw">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan Harga</label>
                        <div class="alert alert-info py-2">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Quantity:</small>
                                    <div class="fw-semibold" id="qtyDisplay">1</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Harga/Produk:</small>
                                    <div class="fw-semibold" id="hargaPerItemDisplay">Rp 0</div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <small class="text-muted">Subtotal:</small>
                                    <div class="fw-semibold" id="subtotalDisplay">Rp 0</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Ongkir:</small>
                                    <div class="fw-semibold" id="ongkirDisplay">Rp 0</div>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Total Keseluruhan:</span>
                                <span class="fw-bold fs-5 text-primary" id="totalDisplay">Rp 0</span>
                            </div>
                            <small class="text-muted" id="calculationDetail">(Harga/Produk × Qty) + Ongkir</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="catatan_admin" class="form-label fw-semibold">Catatan untuk Customer</label>
                        <textarea class="form-control" id="catatan_admin" name="catatan_admin" 
                                  rows="3" placeholder="Opsional: Berikan catatan mengenai harga atau detail pesanan...">{{ old('catatan_admin') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="submitBtn"
                            onclick="return validateCustomOrderForm()">
                        <i class="fas fa-check me-2"></i>Konfirmasi & Siap Dikemas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Modal Kirim Pesanan -->
@if($order->status == 'dikemas')
<div class="modal fade" id="shipModal" tabindex="-1" aria-labelledby="shipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="shipModalLabel">
                    <i class="fas fa-shipping-fast me-2"></i>Kirim Pesanan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.orders.ship', $order->id) }}" method="POST">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <p class="text-muted mb-4">Masukkan informasi pengiriman untuk pesanan <strong>{{ $order->invoice }}</strong>.</p>
                    
                    <div class="mb-3">
                        <label for="no_resi" class="form-label fw-semibold">No. Resi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_resi" name="no_resi" required 
                               placeholder="Contoh: 1234567890ABC"
                               oninput="this.value = this.value.toUpperCase()">
                        <div class="form-text">Masukkan nomor resi dari kurir pengiriman</div>
                    </div>
                    <div class="mb-3">
                        <label for="kurir" class="form-label fw-semibold">Kurir <span class="text-danger">*</span></label>
                        <select class="form-select" id="kurir" name="kurir" required>
                            <option value="">Pilih Kurir</option>
                            <option value="JNE">JNE</option>
                            <option value="J&T">J&T</option>
                            <option value="POS Indonesia">POS Indonesia</option>
                            <option value="Tiki">Tiki</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="Anteraja">Anteraja</option>
                            <option value="GoSend">GoSend</option>
                            <option value="GrabExpress">GrabExpress</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('styles')
<style>
.card {
    border-radius: 12px;
}

.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-item.active .timeline-marker {
    background-color: #4e73df;
    border-color: #4e73df;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    background-color: #e3e6f0;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e3e6f0;
    z-index: 1;
}

.timeline-content h6 {
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: #4e73df;
}

.form-label {
    font-size: 0.75rem;
    margin-bottom: 0.5rem;
}

.badge {
    font-weight: 500;
}

.font-monospace {
    font-family: 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', monospace;
}

.alert-light {
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

.border-bottom {
    border-bottom: 1px solid #e3e6f0 !important;
}

.border-top {
    border-top: 1px solid #e3e6f0 !important;
}

.card-header h5 {
    font-size: 1.1rem;
    font-weight: 600;
}
</style>
@endsection

@section('scripts')
<script>
// ==================== FUNGSI UMUM ====================

// Fungsi untuk format ribuan
function formatRibuan(number) {
    if (!number && number !== 0) return '';
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Fungsi untuk hapus format ribuan (convert ke number)
function hapusFormatRibuan(formatted) {
    if (!formatted) return 0;
    return parseInt(formatted.toString().replace(/\./g, '')) || 0;
}

// Fungsi untuk update total calculation dengan qty
function updateTotalCalculation() {
    var qtyInput = document.getElementById('qty');
    var hargaPerProdukInput = document.getElementById('harga_per_produk');
    var ongkirInput = document.getElementById('ongkir');
    var totalDisplay = document.getElementById('totalDisplay');
    var calculationDetail = document.getElementById('calculationDetail');
    var qtyDisplay = document.getElementById('qtyDisplay');
    var hargaPerItemDisplay = document.getElementById('hargaPerItemDisplay');
    var subtotalDisplay = document.getElementById('subtotalDisplay');
    var ongkirDisplay = document.getElementById('ongkirDisplay');
    
    if (qtyInput && hargaPerProdukInput && ongkirInput && totalDisplay && calculationDetail) {
        var qty = parseInt(qtyInput.value) || 1;
        var hargaPerProduk = hapusFormatRibuan(hargaPerProdukInput.value);
        var ongkir = hapusFormatRibuan(ongkirInput.value);
        var subtotal = hargaPerProduk * qty;
        var total = subtotal + ongkir;
        
        // Update hidden raw values
        var hargaPerProdukRaw = document.getElementById('harga_per_produk_raw');
        var ongkirRaw = document.getElementById('ongkir_raw');
        if (hargaPerProdukRaw) hargaPerProdukRaw.value = hargaPerProduk;
        if (ongkirRaw) ongkirRaw.value = ongkir;
        
        // Update display
        qtyDisplay.textContent = qty;
        hargaPerItemDisplay.textContent = 'Rp ' + formatRibuan(hargaPerProduk);
        subtotalDisplay.textContent = 'Rp ' + formatRibuan(subtotal);
        ongkirDisplay.textContent = 'Rp ' + formatRibuan(ongkir);
        totalDisplay.textContent = 'Rp ' + formatRibuan(total);
        calculationDetail.textContent = `(Harga/Produk ${formatRibuan(hargaPerProduk)} × ${qty}) + Ongkir ${formatRibuan(ongkir)}`;
    }
}

// Fungsi validasi form custom order
function validateCustomOrderForm() {
    var qtyInput = document.getElementById('qty');
    var hargaPerProdukInput = document.getElementById('harga_per_produk');
    var ongkirInput = document.getElementById('ongkir');
    var paymentMethod = document.getElementById('payment_method');
    
    var qty = parseInt(qtyInput.value) || 0;
    var hargaPerProduk = hapusFormatRibuan(hargaPerProdukInput.value);
    var ongkir = hapusFormatRibuan(ongkirInput.value);
    
    console.log('Form Validation - QTY:', qty);
    console.log('Form Validation - Harga Per Produk:', hargaPerProduk);
    console.log('Form Validation - Ongkir:', ongkir);
    console.log('Form Validation - Payment Method:', paymentMethod.value);
    
    // Validasi
    if (!paymentMethod.value) {
        alert('Pilih metode pembayaran terlebih dahulu');
        paymentMethod.focus();
        return false;
    }
    
    if (qty <= 0) {
        alert('Quantity harus lebih dari 0');
        qtyInput.focus();
        return false;
    }
    
    if (hargaPerProduk <= 0) {
        alert('Harga per produk harus lebih dari 0');
        hargaPerProdukInput.focus();
        return false;
    }
    
    if (ongkir < 0) {
        alert('Ongkos kirim tidak boleh negatif');
        ongkirInput.focus();
        return false;
    }
    
    return true;
}

// ==================== INITIALIZATION ====================

document.addEventListener('DOMContentLoaded', function() {
    // Format ribuan untuk semua input dengan class format-ribuan
    document.querySelectorAll('.format-ribuan').forEach(function(input) {
        // Format saat kehilangan fokus
        input.addEventListener('blur', function() {
            var value = hapusFormatRibuan(this.value);
            if (value > 0 || this.value !== '') {
                this.value = formatRibuan(value);
            }
            updateTotalCalculation();
        });
        
        // Hapus format saat fokus (biarkan angka saja)
        input.addEventListener('focus', function() {
            if (this.value) {
                this.value = hapusFormatRibuan(this.value);
            }
        });
        
        // Biarkan user input normal
        input.addEventListener('input', function(e) {
            updateTotalCalculation();
        });
    });

    // Event listener untuk input qty
    var qtyInput = document.getElementById('qty');
    if (qtyInput) {
        qtyInput.addEventListener('input', function() {
            updateTotalCalculation();
        });
    }

    // Auto calculate total untuk custom order modal
    var confirmCustomModal = document.getElementById('confirmCustomModal');
    if (confirmCustomModal) {
        confirmCustomModal.addEventListener('shown.bs.modal', function () {
            // Initial calculation
            updateTotalCalculation();
            
            // Focus ke payment method
            var paymentMethod = document.getElementById('payment_method');
            if (paymentMethod) {
                paymentMethod.focus();
            }
        });

        // Reset form ketika modal ditutup
        confirmCustomModal.addEventListener('hidden.bs.modal', function () {
            // Reset form ke nilai default
            var qtyInput = document.getElementById('qty');
            var hargaPerProdukInput = document.getElementById('harga_per_produk');
            var ongkirInput = document.getElementById('ongkir');
            var paymentMethod = document.getElementById('payment_method');
            
            if (qtyInput) qtyInput.value = '1';
            if (hargaPerProdukInput) hargaPerProdukInput.value = '';
            if (ongkirInput) ongkirInput.value = '';
            if (paymentMethod) paymentMethod.value = '';
            
            // Reset tampilan
            updateTotalCalculation();
        });
    }

    // Auto focus pada modal ship
    var shipModal = document.getElementById('shipModal');
    if (shipModal) {
        shipModal.addEventListener('shown.bs.modal', function () {
            var noResiInput = document.getElementById('no_resi');
            if (noResiInput) {
                noResiInput.focus();
            }
        });
    }

    // Uppercase untuk no resi
    var noResiInput = document.getElementById('no_resi');
    if (noResiInput) {
        noResiInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
});
</script>
@endsection