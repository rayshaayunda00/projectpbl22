<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomOrder;

class CustomOrderController extends Controller
{
    public function index()
    {
        return view('custom_order');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'jenis_produk' => 'required|string',
            'deskripsi' => 'required|string',
            'file_referensi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('file_referensi')) {
            $filePath = $request->file('file_referensi')->store('custom_orders', 'public');
        }

        CustomOrder::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'jenis_produk' => $request->jenis_produk,
            'deskripsi' => $request->deskripsi,
            'file_referensi' => $filePath,
        ]);

        return redirect()->back()->with('success', 'Pesanan custom Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}
