@if ($orders->isEmpty())
    <div class="alert alert-info">Belum ada pesanan.</div>
@else
    @foreach ($orders as $order)
        <div class="card mb-3">
            <div class="card-header bg-maroon text-white">
                Pesanan #{{ $order->id }} — Status: {{ ucfirst($order->status) }}
            </div>
            <div class="card-body">
                <ul>
                    @foreach ($order->orderItems as $item)
                        <li>
                            {{ $item->product->name }} — {{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}
                        </li>
                    @endforeach
                </ul>
                <p class="fw-bold">Total: Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
            </div>
        </div>
    @endforeach
@endif
