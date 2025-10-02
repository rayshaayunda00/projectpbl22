<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // pastikan model Product di-import

class HomeController extends Controller
{
    public function index()
{
    // Ambil produk best seller saja untuk home
    $bestSellers = Product::with(['photos', 'sizes'])
        ->where('is_best_seller', 1)
        ->take(4)
        ->get();

    return view('home', compact('bestSellers'));
}

}
