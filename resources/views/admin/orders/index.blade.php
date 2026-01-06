{{-- resources/views/admin/orders/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin Poppy Suhaimi Craft')

@section('content')
<div class="container-fluid py-4">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pesanan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-bag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Regular
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['regular'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Custom
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['custom'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-palette fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Selesai
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['selesai'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-3 col-sm-6 mb-3">
            <div class="card border-left-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Dibatalkan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['dibatalkan'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="status" class="form-label small text-muted fw-bold">FILTER STATUS</label>
                            <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="dikemas" {{ $status == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                                <option value="dikirim" {{ $status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="jenis_pesanan" class="form-label small text-muted fw-bold">JENIS PESANAN</label>
                            <select name="jenis_pesanan" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Jenis</option>
                                <option value="regular" {{ request('jenis_pesanan') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="custom" {{ request('jenis_pesanan') == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label small text-muted fw-bold">CARI PESANAN</label>
                            <div class="input-group">
                                <input type="text" name="search" id="search" class="form-control" 
                                       placeholder="Cari berdasarkan invoice, nama customer, atau penerima..." 
                                       value="{{ $search }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-refresh me-1"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 text-gray-800">
                        <i class="fas fa-list me-2 text-primary"></i>
                        Daftar Pesanan
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 fw-semibold text-muted small text-uppercase">Invoice</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Customer</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Jenis</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Tanggal</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Total</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Status</th>
                                    <th class="fw-semibold text-muted small text-uppercase">Pembayaran</th>
                                    <th class="text-center fw-semibold text-muted small text-uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr class="border-bottom">
                                    <td class="ps-4">
                                        <div class="fw-bold text-primary">{{ $order->invoice }}</div>
                                        <small class="text-muted">ID: {{ $order->id }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->user->name ?? 'Guest' }}</div>
                                        @if($order->address)
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i>{{ $order->address->nama_penerima }}
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->jenis_pesanan == 'custom')
                                        <span class="badge bg-info rounded-pill px-3 py-2">
                                            <i class="fas fa-palette me-1"></i>
                                            Custom
                                        </span>
                                        @else
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="fas fa-box me-1"></i>
                                            Regular
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->created_at->translatedFormat('d M Y') }}</div>
                                        <small class="text-muted">{{ $order->created_at->format('H:i') }} WIB</small>
                                    </td>
                                    <td>
                                        @if($order->total > 0)
                                        <div class="fw-bold text-gray-800">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                        @else
                                        <div class="fw-bold text-warning">Menunggu Konfirmasi</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'dikemas' ? 'info' : ($order->status == 'dikirim' ? 'primary' : ($order->status == 'selesai' ? 'success' : 'danger'))) }} px-3 py-2">
                                            <i class="fas {{ $order->status == 'pending' ? 'fa-clock' : ($order->status == 'dikemas' ? 'fa-box' : ($order->status == 'dikirim' ? 'fa-shipping-fast' : ($order->status == 'selesai' ? 'fa-check-circle' : 'fa-times-circle'))) }} me-1"></i>
                                            {{ $order->status == 'pending' ? 'Pending' : ($order->status == 'dikemas' ? 'Dikemas' : ($order->status == 'dikirim' ? 'Dikirim' : ($order->status == 'selesai' ? 'Selesai' : 'Dibatalkan'))) }}
                                        </span>
                                    </td>
                                    <td>
    @if($order->jenis_pesanan == 'custom' && $order->status == 'pending')
        <div class="fw-bold text-warning">
            <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
        </div>
        <small class="text-muted">Custom order</small>
    @elseif($order->total > 0)
        <div class="fw-bold text-gray-800">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
    @else
        <div class="fw-bold text-warning">Menunggu Konfirmasi</div>
    @endif
</td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1">
                                            <!-- Tombol Detail -->
                                            @if($order->jenis_pesanan == 'custom')
                                            <a href="{{ route('admin.orders.show-custom', $order->id) }}" 
                                               class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                                               title="Lihat Detail Custom Order"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-palette me-1"></i>
                                                <span>Detail Custom</span>
                                            </a>
                                            @else
                                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                                               class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                               title="Lihat Detail Pesanan"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-eye me-1"></i>
                                                <span>Detail</span>
                                            </a>
                                            @endif

                                            <!-- Tombol Aksi berdasarkan Status dan Jenis -->
                                            @if($order->status == 'pending')
                                                @if($order->jenis_pesanan == 'custom')
                                                <!-- Custom Order: Konfirmasi dengan modal input harga -->
                                                <div class="d-flex gap-1">
                                                    <button type="button" 
                                                            class="btn btn-success btn-sm flex-fill d-flex align-items-center justify-content-center"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#confirmCustomModal{{ $order->id }}"
                                                            title="Konfirmasi Custom Order"
                                                            data-bs-toggle="tooltip">
                                                        <i class="fas fa-check me-1"></i>
                                                        <span>Konfirmasi</span>
                                                    </button>
                                                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="flex-fill">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" 
                                                                class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center"
                                                                title="Batalkan Pesanan"
                                                                data-bs-toggle="tooltip"
                                                                onclick="return confirm('Yakin ingin membatalkan pesanan custom ini?')">
                                                            <i class="fas fa-times me-1"></i>
                                                            <span>Batal</span>
                                                        </button>
                                                    </form>
                                                </div>
                                                @else
                                                <!-- Regular Order: Konfirmasi biasa -->
                                                <div class="d-flex gap-1">
                                                    <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" class="flex-fill">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" 
                                                                class="btn btn-success btn-sm w-100 d-flex align-items-center justify-content-center"
                                                                title="Konfirmasi Pesanan"
                                                                data-bs-toggle="tooltip"
                                                                onclick="return confirm('Konfirmasi pesanan ini? Status akan berubah menjadi Dikemas.')">
                                                            <i class="fas fa-check me-1"></i>
                                                            <span>Konfirmasi</span>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="flex-fill">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" 
                                                                class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center"
                                                                title="Batalkan Pesanan"
                                                                data-bs-toggle="tooltip"
                                                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                            <i class="fas fa-times me-1"></i>
                                                            <span>Batal</span>
                                                        </button>
                                                    </form>
                                                </div>
                                                @endif
                                            @elseif($order->status == 'dikemas')
                                            <div class="d-flex gap-1">
                                                <button type="button" 
                                                        class="btn btn-info btn-sm flex-fill d-flex align-items-center justify-content-center"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#shipModal{{ $order->id }}"
                                                        title="Kirim Pesanan"
                                                        data-bs-toggle="tooltip">
                                                    <i class="fas fa-shipping-fast me-1"></i>
                                                    <span>Kirim</span>
                                                </button>
                                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="flex-fill">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center"
                                                            title="Batalkan Pesanan"
                                                            data-bs-toggle="tooltip"
                                                            onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                        <i class="fas fa-times me-1"></i>
                                                        <span>Batal</span>
                                                    </button>
                                                </form>
                                            </div>
                                            @elseif($order->status == 'dikirim')
                                            <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST" class="w-100">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" 
                                                        class="btn btn-success btn-sm w-100 d-flex align-items-center justify-content-center"
                                                        title="Tandai Pesanan Selesai"
                                                        data-bs-toggle="tooltip">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    <span>Selesai</span>
                                                </button>
                                            </form>
                                            @elseif($order->status == 'selesai')
                                            <span class="badge bg-success px-3 py-2 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-check me-1"></i>
                                                <span>Selesai</span>
                                            </span>
                                            @elseif($order->status == 'dibatalkan')
                                            <span class="badge bg-danger px-3 py-2 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-times me-1"></i>
                                                <span>Dibatalkan</span>
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Konfirmasi Custom Order -->
                                @if($order->status == 'pending' && $order->jenis_pesanan == 'custom')
                                <div class="modal fade" id="confirmCustomModal{{ $order->id }}" tabindex="-1" aria-labelledby="confirmCustomModalLabel{{ $order->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title" id="confirmCustomModalLabel{{ $order->id }}">
                                                    <i class="fas fa-check-circle me-2"></i>Konfirmasi Custom Order
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.orders.update-custom', $order->id) }}" method="POST" id="confirmForm{{ $order->id }}">
                                                @csrf
                                                @method('POST')
                                                <div class="modal-body">
                                                    <p class="text-muted mb-4">Masukkan rincian harga untuk custom order <strong>{{ $order->invoice }}</strong>.</p>
                                                    
                                                    <!-- Input Qty -->
                                                    <div class="mb-3">
                                                        <label for="qty{{ $order->id }}" class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" id="qty{{ $order->id }}" name="qty" 
                                                               required min="1" value="1" placeholder="Masukkan quantity">
                                                        <div class="form-text">Jumlah produk yang dipesan</div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="payment_method{{ $order->id }}" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                                                        <select class="form-select" id="payment_method{{ $order->id }}" name="payment_method" required>
                                                            <option value="">Pilih Metode</option>
                                                            <option value="cod">COD (Bayar di Tempat)</option>
                                                            <option value="transfer">Transfer Bank</option>
                                                            <option value="qris">QRIS</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <!-- PERBAIKAN: Input harga per produk -->
                                                    <div class="mb-3">
                                                        <label for="harga_per_produk{{ $order->id }}" class="form-label fw-semibold">Harga per Produk <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">Rp</span>
                                                            <input type="text" class="form-control format-ribuan" id="harga_per_produk{{ $order->id }}" name="harga_per_produk" 
                                                                   required placeholder="0" value="">
                                                            <input type="hidden" id="harga_per_produk_raw{{ $order->id }}" name="harga_per_produk_raw">
                                                        </div>
                                                        <div class="form-text">Harga satuan untuk satu produk</div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="ongkir{{ $order->id }}" class="form-label fw-semibold">Ongkos Kirim <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">Rp</span>
                                                            <input type="text" class="form-control format-ribuan" id="ongkir{{ $order->id }}" name="ongkir" 
                                                                   required placeholder="0" value="">
                                                            <input type="hidden" id="ongkir_raw{{ $order->id }}" name="ongkir_raw">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Ringkasan Harga</label>
                                                        <div class="alert alert-info py-2">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <small class="text-muted">Quantity:</small>
                                                                    <div class="fw-semibold" id="qtyDisplay{{ $order->id }}">1</div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <small class="text-muted">Harga/Produk:</small>
                                                                    <div class="fw-semibold" id="hargaPerItemDisplay{{ $order->id }}">Rp 0</div>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-2">
                                                                <div class="col-6">
                                                                    <small class="text-muted">Subtotal:</small>
                                                                    <div class="fw-semibold" id="subtotalDisplay{{ $order->id }}">Rp 0</div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <small class="text-muted">Ongkir:</small>
                                                                    <div class="fw-semibold" id="ongkirDisplay{{ $order->id }}">Rp 0</div>
                                                                </div>
                                                            </div>
                                                            <hr class="my-2">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="fw-semibold">Total Keseluruhan:</span>
                                                                <span class="fw-bold fs-5 text-primary" id="totalDisplay{{ $order->id }}">Rp 0</span>
                                                            </div>
                                                            <small class="text-muted" id="calculationDetail{{ $order->id }}">(Harga/Produk × Qty) + Ongkir</small>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="catatan_admin{{ $order->id }}" class="form-label fw-semibold">Catatan untuk Customer</label>
                                                        <textarea class="form-control" id="catatan_admin{{ $order->id }}" name="catatan_admin" 
                                                                  rows="3" placeholder="Opsional: Berikan catatan mengenai harga atau detail pesanan..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success" id="submitBtn{{ $order->id }}"
                                                            onclick="return validateCustomOrderForm('{{ $order->id }}')">
                                                        <i class="fas fa-check me-2"></i>Konfirmasi & Siap Dikemas
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Modal Kirim Pesanan untuk SEMUA order yang status dikemas -->
                                @if($order->status == 'dikemas')
                                <div class="modal fade" id="shipModal{{ $order->id }}" tabindex="-1" aria-labelledby="shipModalLabel{{ $order->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="shipModalLabel{{ $order->id }}">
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
                                                        <label for="no_resi{{ $order->id }}" class="form-label fw-semibold">No. Resi <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="no_resi{{ $order->id }}" name="no_resi" required 
                                                               placeholder="Contoh: 1234567890ABC"
                                                               oninput="this.value = this.value.toUpperCase()">
                                                        <div class="form-text">Masukkan nomor resi dari kurir pengiriman</div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="kurir{{ $order->id }}" class="form-label fw-semibold">Kurir <span class="text-danger">*</span></label>
                                                        <select class="form-select" id="kurir{{ $order->id }}" name="kurir" required>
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
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted">Tidak ada pesanan ditemukan</h5>
                                            <p class="text-muted mb-0">Silakan ubah filter pencarian Anda</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Enhanced Pagination - DIPERBAIKI -->
                @if($orders->total() > 10)
                <div class="card-footer bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="pagination-info text-muted mb-2 mb-md-0">
                            Menampilkan <strong>{{ $orders->firstItem() ?? 0 }}</strong> - 
                            <strong>{{ $orders->lastItem() ?? 0 }}</strong> dari 
                            <strong>{{ $orders->total() }}</strong> pesanan
                        </div>
                        
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-custom mb-0">
                                {{-- Previous Page Link --}}
                                @if ($orders->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link" aria-hidden="true">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif
                                
                                {{-- Pagination Elements --}}
                                @php
                                    // Custom pagination logic to show limited page numbers
                                    $current = $orders->currentPage();
                                    $last = $orders->lastPage();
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
                                        echo '<li class="page-item"><a class="page-link" href="' . $orders->url(1) . '">1</a></li>';
                                        if ($start > 2) {
                                            echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                        }
                                    }
                                    
                                    // Show page numbers
                                    for ($page = $start; $page <= $end; $page++) {
                                        if ($page == $current) {
                                            echo '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                                        } else {
                                            echo '<li class="page-item"><a class="page-link" href="' . $orders->url($page) . '">' . $page . '</a></li>';
                                        }
                                    }
                                    
                                    // Always show last page if needed
                                    if ($end < $last) {
                                        if ($end < $last - 1) {
                                            echo '<li class="page-item disabled ellipsis"><span class="page-link">...</span></li>';
                                        }
                                        echo '<li class="page-item"><a class="page-link" href="' . $orders->url($last) . '">' . $last . '</a></li>';
                                    }
                                @endphp
                                
                                {{-- Next Page Link --}}
                                @if ($orders->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->nextPageUrl() }}" aria-label="Next">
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

@section('styles')
<style>
.card {
    border-radius: 12px;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.border-left-danger { border-left: 0.25rem solid #e74a3b !important; }

.table th {
    border-top: none;
    font-weight: 600;
    padding: 1rem 0.75rem;
    background-color: #f8f9fc;
}

.table td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Tombol Aksi */
.btn-sm {
    padding: 0.4rem 0.75rem;
    font-size: 0.8rem;
    border-radius: 6px;
    transition: all 0.2s ease-in-out;
}

.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Warna tombol yang lebih jelas */
.btn-primary {
    background-color: #4e73df;
    border-color: #4e73df;
}

.btn-success {
    background-color: #1cc88a;
    border-color: #1cc88a;
}

.btn-info {
    background-color: #36b9cc;
    border-color: #36b9cc;
}

.btn-warning {
    background-color: #f6c23e;
    border-color: #f6c23e;
    color: #000;
}

.btn-danger {
    background-color: #e74a3b;
    border-color: #e74a3b;
}

/* Flexbox untuk tombol aksi */
.d-flex.gap-1 > * {
    flex: 1;
}

/* Modal styling */
.modal-content {
    border-radius: 12px;
}

.modal-header {
    border-radius: 12px 12px 0 0;
}

/* Pagination Custom Styling */
.pagination-container {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    padding: 15px 25px;
    border-top: 1px solid #e9ecef;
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
    border-color: #4e73df;
    color: #4e73df;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(78, 115, 223, 0.2);
}

.pagination-custom .page-item.active .page-link {
    background: linear-gradient(135deg, #4e73df, #6a8bff);
    border-color: #4e73df;
    color: white;
    box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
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
    .btn-sm span {
        display: none;
    }
    
    .btn-sm i {
        margin-right: 0 !important;
    }
    
    .table td, .table th {
        padding: 0.5rem 0.25rem;
        font-size: 0.8rem;
    }
    
    /* Pagination responsive */
    .card-footer {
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

@media (max-width: 576px) {
    .card {
        margin-left: -10px;
        margin-right: -10px;
        border-radius: 0;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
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
function updateTotalCalculation(modalId = '') {
    var qtyInput = document.getElementById('qty' + modalId);
    var hargaPerProdukInput = document.getElementById('harga_per_produk' + modalId);
    var ongkirInput = document.getElementById('ongkir' + modalId);
    var totalDisplay = document.getElementById('totalDisplay' + modalId);
    var calculationDetail = document.getElementById('calculationDetail' + modalId);
    var qtyDisplay = document.getElementById('qtyDisplay' + modalId);
    var hargaPerItemDisplay = document.getElementById('hargaPerItemDisplay' + modalId);
    var subtotalDisplay = document.getElementById('subtotalDisplay' + modalId);
    var ongkirDisplay = document.getElementById('ongkirDisplay' + modalId);
    
    if (qtyInput && hargaPerProdukInput && ongkirInput && totalDisplay && calculationDetail) {
        var qty = parseInt(qtyInput.value) || 1;
        var hargaPerProduk = hapusFormatRibuan(hargaPerProdukInput.value);
        var ongkir = hapusFormatRibuan(ongkirInput.value);
        var subtotal = hargaPerProduk * qty;
        var total = subtotal + ongkir;
        
        // Update hidden raw values
        var hargaPerProdukRaw = document.getElementById('harga_per_produk_raw' + modalId);
        var ongkirRaw = document.getElementById('ongkir_raw' + modalId);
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
function validateCustomOrderForm(modalId) {
    var qtyInput = document.getElementById('qty' + modalId);
    var hargaPerProdukInput = document.getElementById('harga_per_produk' + modalId);
    var ongkirInput = document.getElementById('ongkir' + modalId);
    var paymentMethod = document.getElementById('payment_method' + modalId);
    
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
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // ==================== MODAL SHIP (SEMUA ORDER) ====================

    // Auto focus pada modal dan uppercase untuk no resi
    document.querySelectorAll('[id^="shipModal"]').forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function () {
            var noResiInput = this.querySelector('input[type="text"]');
            if (noResiInput) {
                noResiInput.focus();
                noResiInput.addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            }
        });
    });

    // ==================== MODAL CUSTOM ORDER ====================

    // Format ribuan untuk semua input dengan class format-ribuan
    document.querySelectorAll('.format-ribuan').forEach(function(input) {
        // Format saat kehilangan fokus
        input.addEventListener('blur', function() {
            var value = hapusFormatRibuan(this.value);
            if (value > 0 || this.value !== '') {
                this.value = formatRibuan(value);
            }
            
            // Cari modal ID
            var modalId = this.id.replace('harga_per_produk', '').replace('ongkir', '');
            updateTotalCalculation(modalId);
        });
        
        // Hapus format saat fokus (biarkan angka saja)
        input.addEventListener('focus', function() {
            if (this.value) {
                this.value = hapusFormatRibuan(this.value);
            }
        });
        
        // Biarkan user input normal
        input.addEventListener('input', function(e) {
            var modalId = this.id.replace('harga_per_produk', '').replace('ongkir', '');
            updateTotalCalculation(modalId);
        });
    });

    // Event listener untuk input qty
    document.querySelectorAll('input[type="number"][name="qty"]').forEach(function(input) {
        input.addEventListener('input', function() {
            var modalId = this.id.replace('qty', '');
            updateTotalCalculation(modalId);
        });
    });

    // Auto calculate total untuk custom order modal
    document.querySelectorAll('[id^="confirmCustomModal"]').forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function () {
            var modalId = this.id.replace('confirmCustomModal', '');
            
            // Set nilai default
            var qtyInput = document.getElementById('qty' + modalId);
            var hargaPerProdukInput = document.getElementById('harga_per_produk' + modalId);
            var ongkirInput = document.getElementById('ongkir' + modalId);
            
            if (qtyInput) {
                qtyInput.value = '1';
            }
            if (hargaPerProdukInput) {
                hargaPerProdukInput.value = '';
            }
            if (ongkirInput) {
                ongkirInput.value = '';
            }
            
            // Payment method default ke "Pilih Metode"
            var paymentMethod = document.getElementById('payment_method' + modalId);
            if (paymentMethod) {
                paymentMethod.value = "";
            }
            
            // Initial calculation
            updateTotalCalculation(modalId);
            
            // Focus ke payment method
            if (paymentMethod) {
                paymentMethod.focus();
            }
        });
    });

    // Real-time calculation untuk semua input
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('format-ribuan') || e.target.name === 'qty') {
            var inputId = e.target.id;
            var modalId = inputId.replace('harga_per_produk', '').replace('ongkir', '').replace('qty', '');
            updateTotalCalculation(modalId);
        }
    });

    // ==================== RESPONSIVE BEHAVIOR ====================

    // Hide text on buttons for mobile
    function handleResponsiveButtons() {
        const buttons = document.querySelectorAll('.btn-sm');
        if (window.innerWidth < 768) {
            buttons.forEach(btn => {
                if (!btn.querySelector('.fa')) {
                    btn.style.display = 'none';
                }
            });
        } else {
            buttons.forEach(btn => {
                btn.style.display = 'flex';
            });
        }
    }

    // Initial call
    handleResponsiveButtons();
    
    // Listen for resize
    window.addEventListener('resize', handleResponsiveButtons);
    
    // Smooth scroll to top on pagination click
    const paginationLinks = document.querySelectorAll('.pagination-custom a.page-link');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(() => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }, 100);
        });
    });
});
</script>
@endsection