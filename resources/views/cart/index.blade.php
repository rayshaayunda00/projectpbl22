@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>🛒 Keranjang Belanja Anda</h3>

    @if($items->isEmpty())
        <p>Keranjang Anda masih kosong.</p>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Ukuran</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->product->nama_produk }}</td>
                        <td>{{ $item->size ? $item->size->nama_size : '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
