@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">🌟 Produk Best Seller 🌟</h2>
            <a href="{{ route('home') }}" class="btn btn-outline-maroon">
                ← Kembali ke Beranda
            </a>
        </div>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        <img src="{{ $product->photos->first() 
                            ? asset('storage/' . $product->photos->first()->path_gambar) 
                            : 'https://via.placeholder.com/400x400?text=No+Image' }}" 
                            class="card-img-top rounded-top-4" 
                            alt="{{ $product->nama_produk }}" 
                            style="object-fit: cover; height: 250px;">

                        <div class="card-body d-flex flex-column">
                            <h6 class="text-muted">{{ $product->kategori }}</h6>
                            <h5 class="fw-bold">{{ $product->nama_produk }}</h5>
                            <p class="text-maroon fw-semibold mb-1">
                                Rp {{ number_format($product->minPrice(), 0, ',', '.') }}
                            </p>
                            <small class="text-secondary">Stok: {{ $product->stokTotal() }}</small>

                            <div class="mt-auto d-flex gap-2 pt-3">
                                @auth
                                    <a href="{{ route('order.beli', $product->id) }}" 
                                       class="btn btn-maroon flex-fill">Beli</a>

                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        <div class="mb-2">
                                            <label class="form-label">Ukuran</label>
                                            <select name="size_id" class="form-control">
                                                @forelse($product->sizes as $size)
                                                    <option value="{{ $size->id }}">
                                                        {{ $size->nama_ukuran }} - Rp {{ number_format($size->harga, 0, ',', '.') }}
                                                    </option>
                                                @empty
                                                    <option value="">Default</option>
                                                @endforelse
                                            </select>
                                        </div>

                                        <div class="d-flex align-items-center mb-2">
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                                            <input type="number" name="quantity" value="1" min="1"
                                                class="form-control text-center mx-2" style="width: 70px;">
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                                        </div>

                                        @if($product->sizes->first()?->panduan_ukuran)
                                            <a href="{{ asset('storage/' . $product->sizes->first()->panduan_ukuran) }}" 
                                               target="_blank" class="btn btn-link">Panduan Ukuran</a>
                                        @else
                                            <p><small>Tidak ada panduan ukuran</small></p>
                                        @endif

                                        <button type="submit" class="btn btn-outline-maroon w-100">
                                            Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="btn btn-maroon flex-fill">Beli</a>
                                    <a href="{{ route('login') }}" 
                                       class="btn btn-outline-maroon flex-fill">Keranjang</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Belum ada produk best seller.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
