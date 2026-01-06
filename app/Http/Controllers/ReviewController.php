<?php
// app/Http\Controllers\ReviewController.php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    // ID produk tetap untuk SEMUA custom order
    const CUSTOM_ORDER_PRODUCT_ID = 999999; // Gunakan ID yang tidak digunakan

public function create($orderItemId)
{
    $orderItem = OrderItem::with(['product', 'size', 'order'])
        ->where('id', $orderItemId)
        ->whereHas('order', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->select('*', DB::raw('IF(quantity IS NULL OR quantity = 0, 1, quantity) as display_quantity'))
        ->firstOrFail();

    // Cek apakah sudah ada ulasan
    if (Review::where('order_item_id', $orderItemId)->exists()) {
        return redirect()->route('user.profile')->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
    }

    return view('user.reviews.create', compact('orderItem'));
}
    public function store(Request $request, $orderItemId) 
    {
        try {
            DB::beginTransaction();

            $orderItem = OrderItem::with(['product', 'order'])
                ->where('id', $orderItemId)
                ->whereHas('order', function ($query) {
                    $query->where('user_id', Auth::id());
                })
                ->firstOrFail();

            $validator = Validator::make($request->all(), [
                'rating' => 'required|integer|min:1|max:5',
                'review_text' => 'nullable|string|max:1000',
                'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan dalam pengisian form.');
            }

            // Cek apakah sudah ada ulasan
            if (Review::where('order_item_id', $orderItemId)->exists()) {
                return redirect()->route('user.profile')->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
            }

            // Handle file upload
            $mediaPaths = [];
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = $file->store('reviews', 'public');
                    $mediaPaths[] = $path;
                }
            }

            // ✅ SOLUSI SEDERHANA: Untuk custom order, gunakan product_id dari produk pertama yang ada
            $productId = $orderItem->product_id;
            
            if (!$productId && $orderItem->order->jenis_pesanan === 'custom') {
                // Cari produk apa saja yang ada di database
                $anyProduct = Product::first();
                
                if ($anyProduct) {
                    $productId = $anyProduct->id;
                    Log::info('Using existing product for custom order review', [
                        'order_item_id' => $orderItemId,
                        'product_id' => $productId,
                        'product_name' => $anyProduct->nama_produk
                    ]);
                } else {
                    // Jika benar-benar tidak ada produk, buat satu
                    $newProduct = Product::create([
                        'nama_produk' => 'Custom Order Placeholder',
                        'kategori' => 'Dewasa',
                        'harga' => 0,
                        'stok' => 0,
                        'bahan' => 'Custom',
                        'deskripsi' => 'Placeholder untuk custom order reviews',
                        'panduan_ukuran' => null,
                        'pre_order' => false,
                        'is_best_seller' => false,
                    ]);
                    $productId = $newProduct->id;
                    
                    Log::info('Created placeholder product for custom order review', [
                        'order_item_id' => $orderItemId,
                        'product_id' => $productId
                    ]);
                }
            }

            // Validasi product_id
            if (!$productId) {
                throw new \Exception('Tidak dapat menentukan product_id untuk ulasan');
            }

            // Pastikan product_id valid
            if (!Product::where('id', $productId)->exists()) {
                throw new \Exception("Product dengan ID {$productId} tidak ditemukan");
            }

            // Simpan ulasan
            $review = Review::create([
                'user_id' => Auth::id(), 
                'product_id' => $productId,
                'order_item_id' => $orderItemId,
                'rating' => $request->rating,
                'review_text' => $request->review_text ?: null,
                'media' => !empty($mediaPaths) ? json_encode($mediaPaths) : null
            ]);

            DB::commit();

            Log::info('Review created successfully', [
                'review_id' => $review->id,
                'order_item_id' => $orderItemId,
                'product_id' => $productId,
                'is_custom' => $orderItem->order->jenis_pesanan === 'custom'
            ]);

            return redirect()->route('user.profile')
                ->with('success', 'Ulasan berhasil dikirim! Terima kasih atas feedback Anda.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error storing review: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Pastikan produk custom order ada (hanya dibuat sekali)
     */
    private function ensureCustomProductExists()
    {
        $customProduct = Product::find(self::CUSTOM_ORDER_PRODUCT_ID);
        
        if (!$customProduct) {
            // Buat produk custom order HANYA JIKA BELUM ADA
            Product::create([
                'id' => self::CUSTOM_ORDER_PRODUCT_ID, // Force ID
                'nama_produk' => 'Custom Order',
                'kategori' => 'Dewasa',
                'harga' => 0,
                'stok' => 0,
                'bahan' => 'Custom',
                'deskripsi' => 'Produk custom order berdasarkan permintaan customer',
                'panduan_ukuran' => null,
                'pre_order' => false,
                'is_best_seller' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Log::info('Custom order product created once', [
                'product_id' => self::CUSTOM_ORDER_PRODUCT_ID
            ]);
        }
        
        return true;
    }

    public function index()
    {
        $reviews = Review::with(['product', 'orderItem.size', 'orderItem.order'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.reviews.index', compact('reviews'));
    }
}