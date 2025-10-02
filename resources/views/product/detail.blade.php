<h3>Ulasan Produk</h3>

@forelse($product->reviews as $review)
    <div class="review-box mb-4 p-3 border rounded">
        <strong>{{ $review->user->name }}</strong> 
        <span>⭐ {{ $review->rating }}/5</span>
        <p>{{ $review->ulasan }}</p>

        @if($review->photos->count() > 0)
            <div class="review-photos d-flex gap-2">
                @foreach($review->photos as $photo)
                    <img src="{{ asset('storage/' . $photo->path_gambar) }}" 
                         alt="Foto Ulasan" width="100" class="rounded">
                @endforeach
            </div>
        @endif
    </div>
@empty
    <p>Belum ada ulasan untuk produk ini.</p>
@endforelse
