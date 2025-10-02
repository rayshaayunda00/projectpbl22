@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📦 Semua Produk</h2>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3">
                <div class="card mb-3 shadow-sm">
                    <img src="{{ $product->photos->first() 
                        ? asset('storage/' . $product->photos->first()->path_gambar) 
                        : 'https://via.placeholder.com/300' }}" 
                        class="card-img-top" 
                        alt="{{ $product->nama_produk }}">

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_produk }}</h5>
                        <p class="card-text">
                            Rp {{ number_format($product->minPrice(), 0, ',', '.') }}
                        </p>
                        <p><small>Stok: {{ $product->stokTotal() }}</small></p>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('order.beli', $product->id) }}" 
                               class="btn btn-sm btn-maroon">Beli</a>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm btn-outline-maroon">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada produk.</p>
        @endforelse
    </div>
</div>
@endsection
