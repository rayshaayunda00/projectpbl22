<?php

namespace App\Http\Controllers;

class LokasiController extends Controller
{
    public function index()
    {
        // Data lokasi (sementara hardcode)
        $lokasi = [
            'nama' => 'Poppy Suhaimi Craft',
            'alamat' => 'Dekat PAUD MUTIARA IV Gurun Laweh, Jl. Gurun Laweh No.8, RT.04/RW.004, Gurun Laweh Nan XX, Kec. Lubuk Begalung, Kota Padang, Sumatera Barat 25221',
            'phone' => '081234567890',
            'jam' => '09:00 - 21:00 WIB',
            'hari' => 'Setiap Hari',
            'lat' => -0.9564504563196886,
            'lng' => 100.38816916381519,
        ];

        return view('lokasi.index', compact('lokasi'));
    }
}
