@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin Poppy Suhaimi Craft')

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
                                    <li class="breadcrumb-item active text-gray-600">Detail Pesanan</li>
                                </ol>
                            </nav>
                            <h4 class="mb-1 text-gray-800">
                                <i class="fas fa-file-invoice me-2 text-primary"></i>
                                Detail Pesanan
                            </h4>
                            <p class="text-muted mb-0">Invoice: <strong class="text-primary">{{ $order->invoice }}</strong></p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFORMASI DETAIL - VERTICAL LAYOUT -->
    <div class="row">
        <div class="col-12">
            <!-- Status & Timeline Pesanan -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Status & Timeline Pesanan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'dikemas' ? 'info' : ($order->status == 'dikirim' ? 'primary' : ($order->status == 'selesai' ? 'success' : 'danger'))) }} fs-6 px-4 py-2 rounded-pill">
                                    <i class="fas {{ $order->status == 'pending' ? 'fa-clock' : ($order->status == 'dikemas' ? 'fa-box' : ($order->status == 'dikirim' ? 'fa-shipping-fast' : ($order->status == 'selesai' ? 'fa-check-circle' : 'fa-times-circle'))) }} me-2"></i>
                                    @if($order->status == 'dibatalkan' && $order->cancelled_by == 'customer')
                                        Dibatalkan Customer
                                    @else
                                        {{ $order->status == 'pending' ? 'Menunggu Konfirmasi' : ($order->status == 'dikemas' ? 'Sedang Dikemas' : ($order->status == 'dikirim' ? 'Sedang Dikirim' : ($order->status == 'selesai' ? 'Selesai' : 'Dibatalkan'))) }}
                                    @endif
                                </span>
                            </div>
                            <div class="timeline">
                                <div class="timeline-item {{ $order->created_at ? 'active' : '' }}">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Dibuat</h6>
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
                                        <h6 class="mb-1">Pesanan Dikonfirmasi</h6>
                                        <p class="text-muted mb-0 small">Status berubah menjadi Dikemas</p>
                                    </div>
                                </div>
                                @endif
                                @if($order->status == 'dikirim' || $order->status == 'selesai')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Dikirim</h6>
                                        @if($order->no_resi)
                                        <p class="text-muted mb-0 small">No. Resi: {{ $order->no_resi }}</p>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                @if($order->status == 'selesai')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-success"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Selesai</h6>
                                        <p class="text-muted mb-0 small">Pesanan telah diterima customer</p>
                                    </div>
                                </div>
                                @endif
                                @if($order->status == 'dibatalkan')
                                <div class="timeline-item active">
                                    <div class="timeline-marker bg-danger"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Pesanan Dibatalkan</h6>
                                        <p class="text-muted mb-0 small">
                                            @if($order->cancelled_by == 'customer')
                                                Dibatalkan oleh customer
                                            @else
                                                Dibatalkan oleh admin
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
                                <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-2">
                                        <i class="fas fa-check me-2"></i>Konfirmasi Pesanan
                                    </button>
                                </form>
                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100 py-2" 
                                            onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        <i class="fas fa-times me-2"></i>Batalkan Pesanan
                                    </button>
                                </form>
                                @elseif($order->status == 'dikemas')
                                <button type="button" class="btn btn-primary w-100 py-2" data-bs-toggle="modal" data-bs-target="#shipModal">
                                    <i class="fas fa-shipping-fast me-2"></i>Kirim Pesanan
                                </button>
                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100 py-2" 
                                            onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        <i class="fas fa-times me-2"></i>Batalkan Pesanan
                                    </button>
                                </form>
                                @elseif($order->status == 'dikirim')
                                <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-2">
                                        <i class="fas fa-check-circle me-2"></i>Tandai Selesai
                                    </button>
                                </form>
                                @elseif($order->status == 'selesai')
                                <div class="alert alert-success mb-0 text-center py-2">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Pesanan telah selesai pada {{ $order->updated_at->translatedFormat('d F Y') }}
                                </div>
                                @elseif($order->status == 'dibatalkan')
                                <div class="alert alert-danger mb-0 text-center py-2">
                                    <i class="fas fa-times-circle me-2"></i>
                                    @if($order->cancelled_by == 'customer')
                                        Pesanan telah dibatalkan oleh customer
                                    @else
                                        Pesanan telah dibatalkan
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan dari Customer -->
            @if($order->catatan)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-sticky-note me-2 text-primary"></i>
                        Catatan dari Customer
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-user-circle text-primary fa-lg me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-2">Pesan dari Customer:</h6>
                                <p class="mb-0 text-gray-800 fs-6">{{ $order->catatan }}</p>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        @if($order->checkout_at)
                            Ditambahkan pada: {{ $order->getCheckoutWithTimezone()->translatedFormat('d F Y H:i') }} WIB
                        @else
                            Ditambahkan pada: {{ $order->created_at->translatedFormat('d F Y H:i') }} WIB
                        @endif
                    </small>
                </div>
            </div>
            @endif

            <!-- Produk Pesanan -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-box me-2 text-primary"></i>
                        Produk Pesanan
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 fw-semibold text-muted small text-uppercase">Produk</th>
                                    <th class="fw-semibold text-muted small text-uppercase text-center">Ukuran</th>
                                    <th class="fw-semibold text-muted small text-uppercase text-center">Qty</th>
                                    <th class="fw-semibold text-muted small text-uppercase text-end pe-4">Harga</th>
                                    <th class="fw-semibold text-muted small text-uppercase text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr class="border-bottom">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->photos->first())
                                            <img src="{{ asset('storage/' . $item->product->photos->first()->path_gambar) }}" 
                                                 alt="{{ $item->nama_produk }}" 
                                                 class="rounded me-3" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-image text-muted fa-lg"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-gray-800">{{ $item->nama_produk ?? 'Produk tidak ditemukan' }}</div>
                                                <small class="text-muted">Kode: PROD{{ $item->product_id ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $item->ukuran ?? 'Standard' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold text-gray-800">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="text-gray-800">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="fw-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="border-0"></td>
                                    <td class="text-end fw-bold text-gray-800 ps-4 border-0">Subtotal:</td>
                                    <td class="text-end fw-bold text-gray-800 pe-4 border-0">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="border-0"></td>
                                    <td class="text-end fw-bold text-gray-800 ps-4 border-0">Ongkos Kirim:</td>
                                    <td class="text-end fw-bold text-gray-800 pe-4 border-0">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="border-0"></td>
                                    <td class="text-end fw-bold fs-5 text-primary ps-4 border-0">Total:</td>
                                    <td class="text-end fw-bold fs-5 text-primary pe-4 border-0">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Pesanan -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Informasi Pesanan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">INVOICE</label>
                            <p class="mb-0 text-gray-800 font-monospace fs-6">{{ $order->invoice }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">TANGGAL CHECKOUT</label>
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
                                @if($order->payment_method == 'cod')
                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    <i class="fas fa-money-bill-wave me-1"></i>
                                    COD (Bayar di Tempat)
                                </span>
                                @elseif($order->payment_method == 'transfer')
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    <i class="fas fa-university me-1"></i>
                                    Transfer Bank
                                </span>
                                @elseif($order->payment_method == 'qris')
                                <span class="badge bg-info rounded-pill px-3 py-2">
                                    <i class="fas fa-qrcode me-1"></i>
                                    QRIS
                                </span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">STATUS TERAKHIR</label>
                            <p class="mb-0 text-gray-800">
                                Diperbarui: {{ $order->updated_at->translatedFormat('d F Y H:i') }} WIB
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">SUBTOTAL</label>
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">ONGKOS KIRIM</label>
                            <p class="mb-0 text-gray-800 fs-5 fw-bold">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">TOTAL</label>
                            <p class="mb-0 text-primary fs-4 fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Customer -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-user me-2 text-primary"></i>
                        Informasi Customer
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">NAMA CUSTOMER</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->user->name ?? 'Guest' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">EMAIL</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->user->email ?? '-' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">TELEPON</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->telepon ?? '-' }}</p>
                        </div>
                    </div>
                    @if($order->user)
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label small text-muted fw-bold">TERDAFTAR SEJAK</label>
                            <p class="mb-0 text-gray-800">
                                {{ $order->user->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Alamat Pengiriman Lengkap -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        Alamat Pengiriman Lengkap
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->address)
                    <!-- Informasi Penerima -->
                    <div class="row mb-4 pb-3 border-bottom">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Informasi Penerima
                            </h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-bold">NAMA PENERIMA</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->nama_penerima }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-bold">TELEPON PENERIMA</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->telepon }}</p>
                        </div>
                    </div>

                    <!-- Detail Alamat -->
                    <div class="row mb-4 pb-3 border-bottom">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-home me-2"></i>Detail Alamat
                            </h6>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label small text-muted fw-bold">ALAMAT LENGKAP</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->alamat_lengkap }}</p>
                        </div>
                        
                        
                    </div>

                    <!-- Wilayah Administratif -->
                    <div class="row mb-4 pb-3 border-bottom">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-map me-2"></i>Wilayah Administratif
                            </h6>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">PROVINSI</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->provinsi }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">KOTA</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->kota }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">KECAMATAN</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->kecamatan }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">DESA</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->desa ?? '-' }}</p>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label small text-muted fw-bold">KODE POS</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->address->kode_pos ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Koordinat GPS -->
                    @if($order->address->latitude && $order->address->longitude)
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-location-dot me-2"></i>Koordinat GPS
                            </h6>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">LATITUDE</label>
                            <p class="mb-0 text-gray-800 font-monospace fs-6">{{ number_format($order->address->latitude, 6) }}</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small text-muted fw-bold">LONGITUDE</label>
                            <p class="mb-0 text-gray-800 font-monospace fs-6">{{ number_format($order->address->longitude, 6) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-bold">AKSI</label>
                            <div class="d-grid">
                                <a href="https://maps.google.com/?q={{ $order->address->latitude }},{{ $order->address->longitude }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-external-link-alt me-1"></i>Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-map-marker-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0 small">Koordinat GPS tidak tersedia</p>
                    </div>
                    @endif

                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Alamat tidak tersedia</h6>
                        <p class="text-muted small mb-0">Informasi alamat pengiriman tidak ditemukan</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Bukti Pembayaran -->
            @if(in_array($order->payment_method, ['transfer', 'qris']) && $order->bukti_transfer)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-receipt me-2 text-primary"></i>
                        Bukti Pembayaran
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <img src="{{ asset('storage/bukti_transfer/' . $order->bukti_transfer) }}" 
                             alt="Bukti Pembayaran" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-height: 400px; border: 1px solid #e3e6f0;">
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ asset('storage/bukti_transfer/' . $order->bukti_transfer) }}" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-expand me-1"></i>Lihat Full Size
                        </a>
                        @if($order->payment_method == 'qris')
                        <span class="badge bg-info fs-6 px-3 py-2">
                            <i class="fas fa-qrcode me-1"></i>Pembayaran QRIS
                        </span>
                        @else
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-university me-1"></i>Transfer Bank
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Informasi Pengiriman -->
            @if($order->no_resi)
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-shipping-fast me-2 text-primary"></i>
                        Informasi Pengiriman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">NO. RESI</label>
                            <p class="mb-0">
                                <span class="fw-bold text-primary font-monospace fs-6">{{ $order->no_resi }}</span>
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">KURIR</label>
                            <p class="mb-0 text-gray-800 fs-6">{{ $order->kurir }}</p>
                        </div>
                        @if($order->dikirim_at)
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted fw-bold">TANGGAL PENGIRIMAN</label>
                            <p class="mb-0 text-gray-800">
                                {{ $order->dikirim_at->translatedFormat('d F Y') }}<br>
                                <small class="text-muted">{{ $order->dikirim_at->format('H:i') }} WIB</small>
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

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

.table th {
    border-top: none;
    font-weight: 600;
    padding: 1rem 0.75rem;
    background-color: #f8f9fc;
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

.card-header h5 {
    font-size: 1.1rem;
    font-weight: 600;
}

.card-header h6 {
    font-size: 1rem;
    font-weight: 600;
}

/* Konsistensi ukuran font */
.fs-6 {
    font-size: 1rem !important;
}

.fs-5 {
    font-size: 1.25rem !important;
}

.fs-4 {
    font-size: 1.5rem !important;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto focus pada modal
    var shipModal = document.getElementById('shipModal');
    if (shipModal) {
        shipModal.addEventListener('shown.bs.modal', function () {
            document.getElementById('no_resi').focus();
        });
    }

    // Auto uppercase untuk no resi
    var noResiInput = document.getElementById('no_resi');
    if (noResiInput) {
        noResiInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
});
</script>
@endsection