<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductSizes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    /**
     * Display cart page
     */
    public function index()
    {
        $user = Auth::user();
        $items = Cart::with(['product.photos', 'size'])
                    ->where('user_id', $user->id)
                    ->get();

        return view('cart.cart', compact('items'));
    }

    /**
     * Get product data for size change modal - UPDATED
     */
    public function getProductData($productId)
    {
        try {
            $product = Product::with(['photos', 'sizes' => function($query) {
                $query->where('stok', '>', 0);
            }])->findOrFail($productId);

            // Format response sesuai dengan yang diharapkan JavaScript
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'name' => $product->nama_produk, // alias untuk compatibility
                    'kategori' => $product->kategori,
                    'category' => $product->kategori, // alias untuk compatibility
                    'harga' => $product->harga,
                    'stok' => $product->stok,
                    'panduan_ukuran' => $product->panduan_ukuran,
                    'gambar' => $product->gambar, // fallback image
                    'photos' => $product->photos->map(function($photo) {
                        return [
                            'path_gambar' => $photo->path_gambar,
                            'url' => $photo->path_gambar // alias untuk compatibility
                        ];
                    }),
                    'sizes' => $product->sizes->map(function($size) {
                        return [
                            'id' => $size->id,
                            'nama_ukuran' => $size->nama_ukuran,
                            'harga' => $size->harga,
                            'stok' => $size->stok,
                            'product_id' => $size->product_id
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting product data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update size produk di keranjang - UPDATED
     */
    public function updateSize(Request $request, $cartItemId)
    {
        try {
            $request->validate([
                'product_size_id' => 'required|exists:product_sizes,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $cartItem = Cart::where('id', $cartItemId)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

            $newSize = ProductSizes::findOrFail($request->product_size_id);

            // Validasi ukuran sesuai dengan produk
            if ($newSize->product_id != $cartItem->product_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ukuran tidak sesuai dengan produk'
                ], 400);
            }

            // Validasi stok
            if ($newSize->stok < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok ukuran baru tidak mencukupi. Stok tersedia: ' . $newSize->stok
                ], 400);
            }

            // Update cart item
            $cartItem->update([
                'product_size_id' => $request->product_size_id,
                'price' => $newSize->harga,
                'quantity' => $request->quantity
            ]);

            // Get updated cart count
            $cartCount = Cart::where('user_id', Auth::id())->count();

            return response()->json([
                'success' => true,
                'message' => 'Ukuran dan quantity berhasil diubah',
                'cart_count' => $cartCount,
                'data' => [
                    'new_price' => $newSize->harga,
                    'new_size_name' => $newSize->nama_ukuran,
                    'new_quantity' => $request->quantity,
                    'new_total' => $newSize->harga * $request->quantity
                ]
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Item keranjang tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error updating cart size: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cart count untuk badge - UPDATED
     */
    public function getCartCount()
    {
        try {
            $cartCount = Auth::check() ? Cart::where('user_id', Auth::id())->count() : 0;
            
            return response()->json([
                'success' => true,
                'count' => $cartCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching cart count: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'count' => 0,
                'message' => 'Error fetching cart count'
            ], 500);
        }
    }

    /**
     * Update quantity item di keranjang - UPDATED
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1'
            ]);

            $cartItem = Cart::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

            // Cek stok berdasarkan size atau produk utama
            if ($cartItem->product_size_id) {
                $maxStock = $cartItem->size->stok;
                $productName = $cartItem->product->nama_produk . ' - ' . $cartItem->size->nama_ukuran;
            } else {
                $maxStock = $cartItem->product->stok;
                $productName = $cartItem->product->nama_produk;
            }

            if ($request->quantity > $maxStock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi untuk ' . $productName . '. Stok tersedia: ' . $maxStock
                ], 400);
            }

            // Update quantity
            $cartItem->update([
                'quantity' => $request->quantity
            ]);

            // Hitung total item di cart dan total harga
            $cartItemsCount = Cart::where('user_id', Auth::id())->count();
            $itemTotal = $cartItem->price * $request->quantity;

            return response()->json([
                'success' => true,
                'message' => 'Quantity berhasil diupdate',
                'cart_count' => $cartItemsCount,
                'new_quantity' => $request->quantity,
                'item_total' => $itemTotal,
                'stock_available' => $maxStock
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating cart quantity: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal update quantity: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus item dari keranjang - UPDATED
     */
    public function destroy($id)
    {
        try {
            $cartItem = Cart::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

            $productName = $cartItem->product->nama_produk;
            
            $cartItem->delete();

            $cartCount = Cart::where('user_id', Auth::id())->count();

            return response()->json([
                'success' => true,
                'message' => 'Produk "' . $productName . '" berhasil dihapus dari keranjang',
                'cart_count' => $cartCount
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting cart item: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tambah item ke keranjang - UPDATED
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'product_size_id' => 'nullable|exists:product_sizes,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $user = Auth::user();
            
            // Dapatkan informasi produk
            $product = Product::findOrFail($request->product_id);
            $size = $request->product_size_id ? ProductSizes::find($request->product_size_id) : null;
            
            // Validasi ukuran sesuai dengan produk
            if ($size && $size->product_id != $product->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ukuran tidak sesuai dengan produk'
                ], 400);
            }
            
            // Tentukan harga dan stok
            $price = $size ? $size->harga : $product->harga;
            $stock = $size ? $size->stok : $product->stok;
            $productName = $size ? $product->nama_produk . ' - ' . $size->nama_ukuran : $product->nama_produk;
            
            // Validasi stok
            if ($request->quantity > $stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi untuk ' . $productName . '. Stok tersedia: ' . $stock
                ], 400);
            }

            // Cek apakah item sudah ada di cart
            $existingCart = Cart::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->where('product_size_id', $request->product_size_id)
                ->first();

            if ($existingCart) {
                // Update quantity jika sudah ada
                $newQuantity = $existingCart->quantity + $request->quantity;
                
                if ($newQuantity > $stock) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok tidak mencukupi untuk ' . $productName . '. Stok tersedia: ' . $stock . '. Jumlah di keranjang: ' . $existingCart->quantity
                    ], 400);
                }
                
                $existingCart->update([
                    'quantity' => $newQuantity,
                    'price' => $price
                ]);
                
                $cartItem = $existingCart;
                $action = 'diupdate';
            } else {
                // Buat cart item baru
                $cartItem = Cart::create([
                    'user_id' => $user->id,
                    'product_id' => $request->product_id,
                    'product_size_id' => $request->product_size_id,
                    'quantity' => $request->quantity,
                    'price' => $price
                ]);
                $action = 'ditambahkan';
            }

            $cartCount = Cart::where('user_id', $user->id)->count();

            return response()->json([
                'success' => true,
                'message' => 'Produk ' . $productName . ' berhasil ' . $action . ' ke keranjang',
                'cart_count' => $cartCount,
                'cart_item' => $cartItem,
                'action' => $action
            ]);

        } catch (\Exception $e) {
            Log::error('Error adding to cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan ke keranjang: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cart summary - UPDATED
     */
    public function getCartSummary()
    {
        try {
            $user = Auth::user();
            $cartCount = Cart::where('user_id', $user->id)->count();
            $cartTotal = Cart::where('user_id', $user->id)
                           ->selectRaw('SUM(price * quantity) as total')
                           ->first()->total ?? 0;

            return response()->json([
                'success' => true,
                'count' => $cartCount,
                'total' => $cartTotal
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting cart summary: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'count' => 0,
                'total' => 0
            ]);
        }
    }

    /**
     * Clear all cart items - UPDATED
     */
    public function clearCart()
    {
        try {
            $user = Auth::user();
            $itemCount = Cart::where('user_id', $user->id)->count();
            
            Cart::where('user_id', $user->id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Keranjang berhasil dikosongkan (' . $itemCount . ' item dihapus)',
                'cart_count' => 0,
                'deleted_count' => $itemCount
            ]);

        } catch (\Exception $e) {
            Log::error('Error clearing cart: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengosongkan keranjang: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check cart stock availability - UPDATED
     */
    public function checkStock()
    {
        try {
            $user = Auth::user();
            $cartItems = Cart::with(['product', 'size'])
                           ->where('user_id', $user->id)
                           ->get();

            $outOfStockItems = [];
            $lowStockItems = [];

            foreach ($cartItems as $item) {
                $availableStock = $item->product_size_id 
                    ? $item->size->stok 
                    : $item->product->stok;

                if ($availableStock < $item->quantity) {
                    $itemData = [
                        'item_id' => $item->id,
                        'product_name' => $item->product->nama_produk,
                        'size_name' => $item->size ? $item->size->nama_ukuran : 'Standard',
                        'requested_quantity' => $item->quantity,
                        'available_stock' => $availableStock
                    ];

                    if ($availableStock === 0) {
                        $outOfStockItems[] = $itemData;
                    } else {
                        $lowStockItems[] = $itemData;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'out_of_stock' => $outOfStockItems,
                'low_stock' => $lowStockItems,
                'has_stock_issues' => !empty($outOfStockItems) || !empty($lowStockItems),
                'total_issues' => count($outOfStockItems) + count($lowStockItems)
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking cart stock: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memeriksa stok'
            ], 500);
        }
    }

    /**
     * Get multiple products data for cart - NEW METHOD
     */
    public function getMultipleProductsData(Request $request)
    {
        try {
            $request->validate([
                'product_ids' => 'required|array',
                'product_ids.*' => 'exists:products,id'
            ]);

            $products = Product::with(['photos', 'sizes' => function($query) {
                $query->where('stok', '>', 0);
            }])->whereIn('id', $request->product_ids)->get();

            $formattedProducts = $products->map(function($product) {
                return [
                    'id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'name' => $product->nama_produk,
                    'kategori' => $product->kategori,
                    'category' => $product->kategori,
                    'harga' => $product->harga,
                    'stok' => $product->stok,
                    'panduan_ukuran' => $product->panduan_ukuran,
                    'photos' => $product->photos->map(function($photo) {
                        return [
                            'path_gambar' => $photo->path_gambar,
                            'url' => $photo->path_gambar
                        ];
                    }),
                    'sizes' => $product->sizes->map(function($size) {
                        return [
                            'id' => $size->id,
                            'nama_ukuran' => $size->nama_ukuran,
                            'harga' => $size->harga,
                            'stok' => $size->stok,
                            'product_id' => $size->product_id
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'products' => $formattedProducts
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting multiple products data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data produk'
            ], 500);
        }
    }
}