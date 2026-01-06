<div class="cart-item">
    <!-- Checkbox -->
    <input type="checkbox" class="item-checkbox custom-checkbox" 
           data-item-id="{{ $item->id }}" 
           data-price="{{ $item->price }}">

    <!-- Product Image -->
    <img src="{{ $item->product->photos->first() ? asset('storage/'.$item->product->photos->first()->path_gambar) : 'https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft' }}" 
         alt="{{ $item->product->nama_produk }}" 
         class="product-image"
         onerror="this.src='https://via.placeholder.com/300/FFF8F0/8B0000?text=Poppy+Craft'">

    <!-- Product Info -->
    <div class="product-info">
        <div class="product-name">{{ $item->product->nama_produk }}</div>
        
        @if($item->product_size_id)
            <div class="size-info">
                <span class="size-badge">Ukuran: {{ $item->size->nama_ukuran }}</span>
                <button class="change-size-btn" 
                        onclick="openSizeChangeModal({{ $item->product->id }}, {{ $item->product_size_id }}, {{ $item->id }})">
                    Pilih Ukuran Lain
                </button>
            </div>
        @endif

        <div class="product-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
        <div class="item-total-price">Total: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
    </div>

    <!-- Quantity Controls -->
    <div class="quantity-controls">
        <button type="button" class="quantity-btn minus-btn" data-item-id="{{ $item->id }}">
            <i class="fas fa-minus"></i>
        </button>
        <input type="number" 
               class="quantity-input" 
               value="{{ $item->quantity }}" 
               min="1" 
               max="{{ $item->productSize->stok ?? $item->product->stok ?? 10 }}"
               data-item-id="{{ $item->id }}">
        <button type="button" class="quantity-btn plus-btn" data-item-id="{{ $item->id }}">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Delete Button -->
    <button class="delete-btn delete-item-btn" data-item-id="{{ $item->id }}">
        <i class="fas fa-trash"></i> Hapus
    </button>
</div>