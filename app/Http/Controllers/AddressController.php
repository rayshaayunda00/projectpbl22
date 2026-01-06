<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'alamat_lengkap' => 'required',
            'kode_pos' => 'required',
            'jarak' => 'required',
            'area_pengiriman' => 'required'
        ]);

        /** @var int $userId */
        $userId = Auth::id();

        Address::create([
            'user_id' => $userId,
            'alamat_lengkap' => $request->alamat_lengkap,
            'kode_pos' => $request->kode_pos,
            'jarak' => $request->jarak,
            'area_pengiriman' => $request->area_pengiriman
        ]);

        return back()->with('success', 'Alamat berhasil disimpan.');
    }
}