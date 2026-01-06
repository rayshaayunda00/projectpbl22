<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductSizes;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class CheckoutController extends Controller
{
    // ===============================
    // CHECKOUT SINGLE PRODUCT
    // ===============================
    public function index(Request $request)
    {
        $productId = $request->query('product_id');
        $sizeId = $request->query('product_size_id');
        $qty = max(1, (int) $request->query('quantity', 1));

        if (!$productId) return redirect()->back()->with('error','Produk tidak dipilih.');

        $product = Product::with('photos')->findOrFail($productId);
        $size = $sizeId ? ProductSizes::find($sizeId) : null;
        
        // Validasi stok sebelum checkout
        if (!$product->hasEnoughStock($qty, $sizeId)) {
            $availableStock = $product->getAvailableStock($sizeId);
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $availableStock);
        }

        $price = $size ? $size->harga : $product->harga;
        $subtotal = $price * $qty;

        $user = Auth::user();
        $userAddresses = $user ? Address::where('user_id',$user->id)->orderBy('created_at','desc')->get() : collect();

        return view('checkout.index', compact('product','size','qty','price','subtotal','userAddresses'));
    }

    // ===============================
    // PROSES MULTIPLE CHECKOUT (POST) - UNTUK DARI CART
    // ===============================
    public function processMultiple(Request $request)
{
    \Log::info('Process multiple checkout called', ['data' => $request->all()]);
    
    DB::beginTransaction();
    
    try {
        $selectedItems = $request->input('selected_items', []);
        
        // Validasi minimal satu item dipilih
        if (empty($selectedItems)) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu produk untuk checkout'
            ], 400);
        }
        
        // Validasi data setiap item dan stok
        foreach ($selectedItems as $item) {
            if (!isset($item['cart_item_id']) || !isset($item['quantity'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data produk tidak valid'
                ], 400);
            }
            
            // Cek apakah cart item exists dan milik user
            $cartItem = Cart::with(['product', 'size'])
                          ->where('id', $item['cart_item_id'])
                          ->where('user_id', Auth::id())
                          ->first();
            
            if (!$cartItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item keranjang tidak ditemukan'
                ], 404);
            }

            // Validasi stok untuk setiap item
            if (!$cartItem->product->hasEnoughStock($item['quantity'], $cartItem->product_size_id)) {
                $availableStock = $cartItem->product->getAvailableStock($cartItem->product_size_id);
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi untuk ' . $cartItem->product->nama_produk . '. Stok tersedia: ' . $availableStock
                ], 400);
            }
        }
        
        // Simpan selected items ke session untuk digunakan di halaman checkout
        session(['checkout_items' => $selectedItems]);

        DB::commit();
        
        \Log::info('Checkout items saved to session', ['items_count' => count($selectedItems)]);
        
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diproses untuk checkout',
            'redirect_url' => route('checkout.multiple'), // Redirect ke halaman checkout multiple
            'items_count' => count($selectedItems)
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error in processMultiple: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat memproses checkout: ' . $e->getMessage()
        ], 500);
    }
}

    // ===============================
    // SHOW MULTIPLE CHECKOUT PAGE (GET)
    // ===============================
   public function showMultiple(Request $request)
{
    \Log::info('Show multiple checkout page called');
    
    $checkoutItems = session('checkout_items', []);
    
    \Log::info('Checkout items in session', ['count' => count($checkoutItems), 'items' => $checkoutItems]);
    
    if (empty($checkoutItems)) {
        return redirect()->route('cart.index')->with('error', 'Tidak ada produk untuk checkout. Silakan pilih produk dari keranjang terlebih dahulu.');
    }

    $cartItems = [];
    $totalSubtotal = 0;

    foreach ($checkoutItems as $itemData) {
        $cartItem = Cart::with(['product.photos', 'size'])
                      ->where('id', $itemData['cart_item_id'])
                      ->where('user_id', Auth::id())
                      ->first();

        if ($cartItem) {
            \Log::info('Processing cart item', [
                'cart_item_id' => $cartItem->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $itemData['quantity']
            ]);
            
            // Validasi stok lagi saat menampilkan halaman checkout
            if (!$cartItem->product->hasEnoughStock($itemData['quantity'], $cartItem->product_size_id)) {
                $availableStock = $cartItem->product->getAvailableStock($cartItem->product_size_id);
                return redirect()->route('cart.index')->with('error', 'Stok tidak mencukupi untuk ' . $cartItem->product->nama_produk);
            }

            $price = $cartItem->size ? $cartItem->size->harga : $cartItem->product->harga;
            $subtotal = $price * $itemData['quantity'];
            
            $cartItems[] = [
                'cart_item' => $cartItem,
                'product' => $cartItem->product,
                'size' => $cartItem->size,
                'quantity' => $itemData['quantity'],
                'price' => $price,
                'subtotal' => $subtotal
            ];
            $totalSubtotal += $subtotal;
        } else {
            \Log::warning('Cart item not found', ['cart_item_id' => $itemData['cart_item_id']]);
        }
    }

    if (empty($cartItems)) {
        return redirect()->route('cart.index')->with('error', 'Tidak ada produk valid untuk checkout');
    }

    $user = Auth::user();
    $userAddresses = $user ? Address::where('user_id',$user->id)->orderBy('created_at','desc')->get() : collect();

    \Log::info('Rendering multiple checkout page', [
        'cart_items_count' => count($cartItems),
        'total_subtotal' => $totalSubtotal
    ]);

    // Tampilkan view checkout/multiple.blade.php
    return view('checkout.multiple', compact('cartItems', 'totalSubtotal', 'userAddresses'));
}

    // ===============================
    // STORE ORDER (UNTUK KEDUA TIPE)
    // ===============================
    public function store(Request $request)
    {
        // Cek jika ini multiple products order dari keranjang
        if ($request->has('is_multiple') && $request->is_multiple === 'true') {
            return $this->storeMultipleOrder($request);
        }
        
        // Single product order
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1',
            'product_size_id'=>'nullable|exists:product_sizes,id',
            'nama_penerima'=>'required|string',
            'telepon'=>'required|string',
            'provinsi'=>'required|string',
            'kota'=>'required|string',
            'kecamatan'=>'required|string',
            'desa'=>'nullable|string',
            'kode_pos'=>'required|string|max:10',
            'alamat_lengkap'=>'required|string',
            'jarak_koordinat'=>'required|string',
            'catatan'=>'nullable|string',
            'payment_method'=>'required|in:cod,transfer,qris',
            'ongkir'=>'required|in:15000,35000',
            'bukti_transfer'=>'required_if:payment_method,transfer,qris|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Parse koordinat
            $coordinates = $this->parseCoordinates($request->jarak_koordinat);
            if (!$coordinates) {
                return redirect()->back()->with('error', 'Format koordinat tidak valid. Gunakan format: latitude,longitude');
            }

            // Dapatkan data produk
            $product = Product::findOrFail($request->product_id);
            $size = $request->product_size_id ? ProductSizes::find($request->product_size_id) : null;
            $harga = $size ? $size->harga : $product->harga;
            $qty = (int) $request->quantity;
            $subtotalProduk = $harga * $qty;

            // Validasi stok sebelum membuat order
            if (!$product->hasEnoughStock($qty, $request->product_size_id)) {
                $availableStock = $product->getAvailableStock($request->product_size_id);
                return redirect()->back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $availableStock);
            }

            // Hitung ongkir dan total
            $ongkir = (int) $request->ongkir;
            $total = $subtotalProduk + $ongkir;

            // Handle bukti transfer
            $buktiName = null;
            if (in_array($request->payment_method, ['transfer', 'qris']) && $request->hasFile('bukti_transfer')) {
                try {
                    $buktiName = $this->handleFileUpload($request->file('bukti_transfer'));
                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->back()->with('error', $e->getMessage());
                }
            }

            // Buat order
            $order = Order::create([
                'user_id' => Auth::id(),
                'invoice' => 'INV' . date('YmdHis') . Str::random(4),
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'bukti_transfer' => $buktiName,
                'subtotal' => $subtotalProduk,
                'ongkir' => $ongkir,
                'total' => $total,
                'catatan' => $request->catatan,
                'checkout_at' => now(),
            ]);

            // Buat order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_size_id' => $size ? $size->id : null,
                'nama_produk' => $product->nama_produk ?? $product->nama,
                'ukuran' => $size ? ($size->nama_ukuran ?? $size->nama) : null,
                'quantity' => $qty,
                'harga' => $harga,
                'subtotal' => $subtotalProduk,
                'checkout_at' => now(),
            ]);

            // Kurangi stok produk
            $product->reduceStock($qty, $request->product_size_id);

            // Buat alamat dengan kode_pos, latitude, dan longitude
            Address::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'nama_penerima' => $request->nama_penerima,
                'telepon' => $request->telepon,
                'provinsi' => $request->provinsi,
                'kota' => $request->kota,
                'kecamatan' => $request->kecamatan,
                'desa' => $request->desa,
                'kode_pos' => $request->kode_pos,
                'alamat_lengkap' => $request->alamat_lengkap,
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'detail_alamat' => $request->catatan,
                'checkout_at' => now(),
            ]);

            // Notifikasi: Pesanan baru dibuat
            try {
                NotificationService::createOrderCreatedNotification(
                    $order->user_id,
                    $order->id,
                    $order->invoice
                );
            } catch (\Exception $e) {
                \Log::error('Error creating order notification: ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in store single order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ===============================
    // STORE MULTIPLE ORDER
    // ===============================
    private function storeMultipleOrder(Request $request)
    {
        $request->validate([
            'nama_penerima'=>'required|string',
            'telepon'=>'required|string',
            'provinsi'=>'required|string',
            'kota'=>'required|string',
            'kecamatan'=>'required|string',
            'desa'=>'nullable|string',
            'kode_pos'=>'required|string|max:10',
            'alamat_lengkap'=>'required|string',
            'jarak_koordinat'=>'required|string',
            'catatan'=>'nullable|string',
            'payment_method'=>'required|in:cod,transfer,qris',
            'ongkir'=>'required|in:15000,35000',
            'cart_items' => 'required|array',
            'cart_items.*.cart_item_id' => 'required|exists:carts,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'bukti_transfer'=>'required_if:payment_method,transfer,qris|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Parse koordinat
            $coordinates = $this->parseCoordinates($request->jarak_koordinat);
            if (!$coordinates) {
                return redirect()->back()->with('error', 'Format koordinat tidak valid. Gunakan format: latitude,longitude');
            }

            $user = Auth::user();
            $totalSubtotal = 0;
            $cartItemsData = [];

            // Hitung total dan validasi setiap item
            foreach ($request->cart_items as $item) {
                $cartItem = Cart::with(['product', 'size'])
                              ->where('id', $item['cart_item_id'])
                              ->where('user_id', $user->id)
                              ->firstOrFail();

                // Validasi stok untuk setiap item
                if (!$cartItem->product->hasEnoughStock($item['quantity'], $cartItem->product_size_id)) {
                    $availableStock = $cartItem->product->getAvailableStock($cartItem->product_size_id);
                    throw new \Exception("Stok tidak mencukupi untuk " . $cartItem->product->nama_produk . ". Stok tersedia: " . $availableStock);
                }

                $subtotal = $cartItem->price * $item['quantity'];
                $totalSubtotal += $subtotal;

                $cartItemsData[] = [
                    'cart_item' => $cartItem,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal
                ];
            }

            // Hitung ongkir
            $ongkir = (int) $request->ongkir;
            $total = $totalSubtotal + $ongkir;

            // Handle bukti transfer
            $buktiName = null;
            if (in_array($request->payment_method, ['transfer', 'qris']) && $request->hasFile('bukti_transfer')) {
                try {
                    $buktiName = $this->handleFileUpload($request->file('bukti_transfer'));
                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->back()->with('error', $e->getMessage());
                }
            }

            // Buat order
            $order = Order::create([
                'user_id' => $user->id,
                'invoice' => 'INV' . date('YmdHis') . Str::random(4),
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'bukti_transfer' => $buktiName,
                'subtotal' => $totalSubtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'catatan' => $request->catatan,
                'checkout_at' => now(),
            ]);

            // Buat order items, kurangi stok, dan hapus dari cart
            foreach ($cartItemsData as $itemData) {
                $cartItem = $itemData['cart_item'];
                
                // Kurangi stok produk
                $cartItem->product->reduceStock($itemData['quantity'], $cartItem->product_size_id);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_size_id' => $cartItem->product_size_id,
                    'nama_produk' => $cartItem->product->nama_produk,
                    'ukuran' => $cartItem->size ? $cartItem->size->nama_ukuran : null,
                    'quantity' => $itemData['quantity'],
                    'harga' => $cartItem->price,
                    'subtotal' => $itemData['subtotal'],
                    'checkout_at' => now(),
                ]);

                // Hapus dari cart
                $cartItem->delete();
            }

            // Buat alamat dengan kode_pos, latitude, dan longitude
            Address::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'nama_penerima' => $request->nama_penerima,
                'telepon' => $request->telepon,
                'provinsi' => $request->provinsi,
                'kota' => $request->kota,
                'kecamatan' => $request->kecamatan,
                'desa' => $request->desa,
                'kode_pos' => $request->kode_pos,
                'alamat_lengkap' => $request->alamat_lengkap,
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'detail_alamat' => $request->catatan,
                'checkout_at' => now(),
            ]);

            // Notifikasi: Pesanan baru dibuat (multiple items)
            try {
                NotificationService::createOrderCreatedNotification(
                    $order->user_id,
                    $order->id,
                    $order->invoice
                );
            } catch (\Exception $e) {
                \Log::error('Error creating multiple order notification: ' . $e->getMessage());
            }

            // Clear session
            session()->forget('checkout_items');

            DB::commit();

            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error storing multiple order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage());
        }
    }

    // ===============================
    // SUCCESS PAGE
    // ===============================
    public function success($orderId)
    {
        $order = Order::with(['items', 'address'])->findOrFail($orderId);
        
        // Pastikan order milik user yang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        return view('checkout.success', compact('order'));
    }

    // ===============================
    // VALIDASI KOORDINAT
    // ===============================
    public function validateCoordinates(Request $request)
    {
        $request->validate([
            'jarak_koordinat' => 'required|string'
        ]);

        $coordinates = $this->parseCoordinates($request->jarak_koordinat);

        if ($coordinates) {
            return response()->json([
                'success' => true,
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude']
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Format koordinat tidak valid. Gunakan format: latitude,longitude (contoh: -0.9561957154993589,100.38815976596122)'
            ], 422);
        }
    }

    // ===============================
    // HELPER FUNCTIONS
    // ===============================
    private function parseCoordinates($coordinateString)
    {
        try {
            $cleaned = str_replace(' ', '', $coordinateString);
            $parts = explode(',', $cleaned);
            
            if (count($parts) !== 2) {
                return null;
            }
            
            $latitude = floatval(trim($parts[0]));
            $longitude = floatval(trim($parts[1]));
            
            if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
                return null;
            }
            
            return [
                'latitude' => $latitude,
                'longitude' => $longitude
            ];
            
        } catch (\Exception $e) {
            \Log::error('Error parsing coordinates: ' . $e->getMessage());
            return null;
        }
    }

    private function handleFileUpload($file)
    {
        try {
            if (!$file || !$file->isValid()) {
                throw new \Exception('File tidak valid');
            }

            $fileName = 'bukti_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            Storage::disk('public')->putFileAs('bukti_transfer', $file, $fileName);
            
            \Log::info('File uploaded to PUBLIC disk: ' . $fileName);
            
            return $fileName;
            
        } catch (\Exception $e) {
            \Log::error('Error uploading file: ' . $e->getMessage());
            throw new \Exception('Gagal mengupload bukti transfer: ' . $e->getMessage());
        }
    }
}