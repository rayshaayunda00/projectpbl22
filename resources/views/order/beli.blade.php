@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Foto Produk (slider) --}}
    <div id="carouselExample" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($product->photos as $key => $photo)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset('storage/' . $photo->path_gambar) }}" class="d-block w-100" alt="Foto Produk">
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{-- Detail Produk --}}
    <h3>{{ $product->nama_produk }}</h3>
    <p class="text-muted">Kategori: {{ $product->kategori }}</p>
    <p>Bahan: {{ $product->bahan }}</p>
    <p>{{ $product->deskripsi }}</p>

    @if($product->pre_order)
        <p class="text-danger"><b>Produk PO</b>: Area Padang 4 hari, luar Padang 7 hari</p>
    @endif

    {{-- Harga Umum --}}
    <h4 id="harga-display">Rp {{ number_format($product->harga, 0, ',', '.') }}</h4>

    {{-- Stok Umum --}}
    <p>Stok: <span id="stok-display">{{ $product->stok }}</span></p>

    {{-- Panduan Ukuran --}}
    @if($product->panduan_ukuran)
        <a href="{{ asset('storage/panduan_ukuran/' . $product->panduan_ukuran) }}" target="_blank" class="btn btn-outline-primary mb-3">📏 Panduan Ukuran</a>
    @endif

    {{-- Pilih Ukuran --}}
    @if($product->sizes->count() > 0)
        <div class="mb-3">
            <label for="size">Pilih Ukuran:</label>
            <select id="size" class="form-select">
                <option value="" data-harga="{{ $product->harga }}" data-stok="{{ $product->stok }}">Default (tanpa ukuran)</option>
                @foreach($product->sizes as $size)
                    <option value="{{ $size->id }}" 
                        data-harga="{{ $size->harga }}" 
                        data-stok="{{ $size->stok }}">
                        {{ $size->nama_ukuran }} - Rp {{ number_format($size->harga,0,',','.') }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    {{-- Qty --}}
    <div class="d-flex align-items-center mb-3">
        <button type="button" class="btn btn-outline-secondary" id="minus">-</button>
        <input type="number" id="qty" class="form-control text-center mx-2" value="1" min="1" style="width: 80px;">
        <button type="button" class="btn btn-outline-secondary" id="plus">+</button>
    </div>

    {{-- Tombol Beli --}}
    <form action="{{ route('order.store') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="product_size_id" id="size-input">
        <input type="hidden" name="qty" id="qty-input" value="1">

        {{-- Data user --}}
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="text" name="no_telp" class="form-control" placeholder="No. Telepon" required>
        </div>
        <div class="mb-3">
            <textarea name="alamat" class="form-control" placeholder="Alamat Lengkap" required></textarea>
        </div>

        <button type="submit" class="btn btn-maroon w-100">Beli Sekarang</button>
    </form>
</div>

<script>
    const sizeSelect = document.getElementById('size');
    const hargaDisplay = document.getElementById('harga-display');
    const stokDisplay = document.getElementById('stok-display');
    const qtyInput = document.getElementById('qty');
    const sizeInput = document.getElementById('size-input');
    const qtyHidden = document.getElementById('qty-input');

    // Update harga & stok saat pilih ukuran
    sizeSelect?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const harga = option.getAttribute('data-harga');
        const stok = option.getAttribute('data-stok');
        hargaDisplay.innerText = "Rp " + parseInt(harga).toLocaleString('id-ID');
        stokDisplay.innerText = stok;
        sizeInput.value = this.value;
        qtyInput.value = 1;
        qtyHidden.value = 1;
    });

    // Tombol + -
    document.getElementById('plus').addEventListener('click', () => {
        let val = parseInt(qtyInput.value);
        let maxStok = parseInt(stokDisplay.innerText);
        if(val < maxStok) {
            val++;
            qtyInput.value = val;
            qtyHidden.value = val;
        } else {
            alert("Stok sudah mencapai maksimal");
        }
    });

    document.getElementById('minus').addEventListener('click', () => {
        let val = parseInt(qtyInput.value);
        if(val > 1) {
            val--;
            qtyInput.value = val;
            qtyHidden.value = val;
        }
    });
</script>
@endsection
