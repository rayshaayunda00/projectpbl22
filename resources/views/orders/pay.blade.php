@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Pembayaran Pesanan {{ $order->order_number }}</h3>

    @if($order->va_number)
        <p>Silakan lakukan transfer ke nomor Virtual Account berikut:</p>
        <h4>{{ $order->va_number }}</h4>
        <p>Nominal: Rp {{ number_format($order->total,0,',','.') }}</p>
        <p>Setelah transfer, sistem akan otomatis mengubah status jika pembayaran terdeteksi.</p>
    @else
        <p>Nomor VA belum tersedia. Jika terus bermasalah silakan hubungi admin.</p>
    @endif

    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary mt-3">Kembali ke detail pesanan</a>
</div>
@endsection
