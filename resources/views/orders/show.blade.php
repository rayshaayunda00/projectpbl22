@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Detail Pesanan: {{ $order->order_number }}</h3>

    <p>Status: <strong>{{ $order->status }}</strong></p>
    <p>Metode: <strong>{{ strtoupper($order->payment_method) }}</strong></p>

    <h5>Alamat</h5>
    <p>{{ $order->address->full_address }}</p>

    <h5>Items</h5>
    <ul>
        @foreach($order->items as $it)
            <li>{{ $it->product_name }} ({{ $it->product_size ?? '-' }}) x{{ $it->quantity }} - Rp {{ number_format($it->subtotal,0,',','.') }}</li>
        @endforeach
    </ul>

    <p>Ongkir: Rp {{ number_format($order->shipping_cost,0,',','.') }}</p>
    <p>Total: Rp {{ number_format($order->total,0,',','.') }}</p>

    @if($order->payment_method === 'tf' && $order->status === 'pending')
        <form method="POST" action="{{ route('orders.pay', $order->id) }}">
            @csrf
            <button class="btn btn-success">Bayar (lihat instruksi/VA)</button>
        </form>
    @endif

    @if( ($order->payment_method === 'tf' && $order->status === 'pending') || ($order->payment_method === 'cod' && $order->status === 'dikemas') )
        <form method="POST" action="{{ route('orders.cancel', $order->id) }}" style="margin-top:10px;">
            @csrf
            <button class="btn btn-danger">Batalkan Pesanan</button>
        </form>
    @endif

    @if($order->status === 'selesai')
        <a href="#" class="btn btn-primary mt-2">Beri Ulasan</a>
    @endif
</div>
@endsection
