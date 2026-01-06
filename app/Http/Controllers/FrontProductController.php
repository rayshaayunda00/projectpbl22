<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class FrontProductController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN: Gunakan eager loading untuk photos dan sizes
        $query = Product::with(['photos', 'sizes']);

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // Sorting
        if ($request->has('sort')) {
            if ($request->sort == 'terbaru') {
                $query->orderBy('created_at', 'desc');
            } else {
                $query->orderBy('created_at', 'asc');
            }
        }

        $products = $query->paginate(12);
        
        // PERBAIKAN: Ambil kategori dari database, bukan array statis
        $categories = Product::distinct()->pluck('kategori');

        return view('product.index', compact('products', 'categories'));
    }

    public function bestSeller()
    {
        $products = Product::with(['photos', 'sizes'])
            ->where('is_best_seller', 1)
            ->get();

        dd($products->pluck('id', 'nama_produk'));
    }

    public function detail($id)
    {
        // PERBAIKAN: Hapus 'reviews.photos' karena model Review tidak punya relationship photos
        $product = Product::with([
            'photos',
            'sizes',
            'reviews.user' // Hanya load user untuk reviews
        ])->findOrFail($id);

        $avgRating = $product->reviews()->avg('rating') ?? 0;
        $totalReview = $product->reviews()->count();

        return view('product.detail', compact('product', 'avgRating', 'totalReview'));
    }

    public function getPopupData($id)
    {
        $product = Product::with(['sizes', 'photos'])->findOrFail($id);
        
        return response()->json([
            'id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'harga' => $product->harga,
            'stok' => $product->stok,
            'hasSizeGuide' => !empty($product->sizes->first()->panduan_ukuran),
            'sizeGuideImage' => $product->sizes->first()->panduan_ukuran ? asset('storage/' . $product->sizes->first()->panduan_ukuran) : null,
            'photos' => $product->photos->map(function($photo) {
                return asset('storage/' . $photo->path_gambar);
            })->toArray(),
            'sizes' => $product->sizes->map(function($size) {
                return [
                    'id' => $size->id,
                    'nama_ukuran' => $size->nama_ukuran,
                    'dimensi' => $size->dimensi ?? '',
                    'harga' => $size->harga,
                    'stok' => $size->stok
                ];
            })->toArray()
        ]);
    }

    public function getProductData($id)
    {
        try {
            $product = Product::with(['photos', 'sizes'])->findOrFail($id);
            
            return response()->json([
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'kategori' => $product->kategori,
                'harga' => $product->harga,
                'photos' => $product->photos,
                'sizes' => $product->sizes
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }
    }

    public function getProductSizes($id)
    {
        try {
            $product = Product::with(['photos', 'sizes'])->findOrFail($id);
            
            return response()->json([
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'kategori' => $product->kategori,
                'photos' => $product->photos,
                'sizes' => $product->sizes
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }
    }

    // Method untuk halaman semua ulasan produk
    public function reviews($id)
    {
        $product = Product::with(['photos', 'sizes'])->findOrFail($id);
        $reviews = Review::with(['user'])
            ->where('product_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $avgRating = $product->reviews()->avg('rating') ?? 0;
        $totalReview = $product->reviews()->count();

        return view('product.reviews', compact('product', 'reviews', 'avgRating', 'totalReview'));
    }

    // Method untuk halaman detail ulasan
    public function reviewDetail($id)
    {
        $review = Review::with(['user', 'product.photos'])
            ->findOrFail($id);

        return view('user.reviews.detail', compact('review'));
    }
}