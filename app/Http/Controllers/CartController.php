<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductSizes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login untuk menambahkan ke keranjang.');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'size_id'  => 'nullable|exists:product_sizes,id',
        ]);

        $price = $validated['size_id']
            ? ProductSizes::find($validated['size_id'])->harga
            : $product->harga;

        Cart::updateOrCreate(
            [
                'user_id'        => Auth::id(),
                'product_id'     => $product->id,
                'product_size_id'=> $validated['size_id'] ?? null,
            ],
            [
                'quantity' => DB::raw('quantity + ' . $validated['quantity']),
                'price'    => $price,
            ]
        );

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function index()
    {
        if (!Auth::check()) {
            return view('cart.empty');
        }

        $items = Cart::with(['product', 'size'])
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('items'));
    }
}
