<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil produk best seller saja untuk home (maksimal 4 produk)
        $bestSellers = Product::with(['photos', 'sizes'])
            ->where('is_best_seller', 1)
            ->where('stok', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(4) // Hanya ambil 4 produk untuk home
            ->get();

        return view('home', compact('bestSellers'));
    }
}