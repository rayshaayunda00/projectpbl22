<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['photos', 'sizes'])->get();

        return view('product.index', compact('products'));
    }

    public function bestSeller()
{
    $products = Product::with(['photos', 'sizes'])
        ->where('is_best_seller', 1)
        ->get();

    dd($products->pluck('id', 'nama_produk'));
}

}
