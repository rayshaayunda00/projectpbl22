@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <!-- Icon Success -->
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    
                    <!-- Pesan Sukses -->
                    <h3 class="text-success mb-3">Pesanan Berhasil Dibuat!</h3>
                    
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <p class="text-muted mb-4">
                        Terima kasih telah berbelanja di toko kami. Pesanan Anda sedang diproses.
                    </p>

                    <!-- Informasi Order -->
                    <div class="card mx-auto mb-4" style="max-width: 500px;">
                        <div class="card-body text-start">
                            <h5 class="card-title mb-3">Detail Pesanan</h5>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Nomor Invoice</small>
                                    <p class="fw-bold">{{ $order->invoice }}</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Status</small>
                                    <p class="fw-bold text-capitalize">{{ $order->status }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Metode Pembayaran</small>
                                    <p class="fw-bold text-uppercase">
                                        @if($order->payment_method == 'qris')
                                            QRIS
                                        @elseif($order->payment_method == 'transfer')
                                            Transfer Bank
                                        @else
                                            {{ $order->payment_method }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Total Pembayaran</small>
                                    <p class="fw-bold text-success">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                           <a href="{{ route('user.profile') }}?tab=pesanan" class="btn btn-primary me-md-2">
        <i class="fas fa-list me-2"></i>Lihat Riwayat Pesanan
    </a>

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Kembali ke Beranda
                        </a>
                    </div>

                    <!-- Info Tambahan -->
                    <div class="mt-4">
                        <small class="text-muted">
                            Silakan cek riwayat pesanan Anda untuk informasi lebih lanjut mengenai pesanan.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
}
.btn {
    border-radius: 10px;
    padding: 10px 20px;
}
</style>
@endsection