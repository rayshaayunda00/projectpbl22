<?php
// app/Http/Controllers/CustomOrderController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;

class CustomOrderController extends Controller
{
    public function index()
    {
        return view('custom_order');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            // Buat invoice untuk custom order
            $invoice = 'CUST-' . date('YmdHis') . Str::random(4);

            // PERBAIKAN: Gunakan value 'menunggu' sebagai placeholder
            $order = Order::create([
                'user_id' => Auth::id() ?? null,
                'invoice' => $invoice,
                'status' => 'pending',
                'jenis_pesanan' => 'custom',
                'payment_method' => 'menunggu', // ✅ GUNAKAN 'menunggu' sebagai placeholder
                'status_pembayaran' => 'menunggu_konfirmasi',
                'subtotal' => 0,
                'ongkir' => 0,
                'total' => 0,
                'catatan' => 'Pesanan custom - Menunggu konfirmasi harga dan metode pembayaran oleh admin',
                'checkout_at' => now(),
                'customer_timezone' => 'Asia/Jakarta',
            ]);

            // Buat order item dengan qty, harga, subtotal = 0
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => null,
                'product_size_id' => null,
                'nama_produk' => 'Custom Order - ' . $request->jenis_produk,
                'jenis_produk' => $request->jenis_produk,
                'deskripsi_custom' => $request->deskripsi,
                'ukuran' => null,
                'qty' => 0,
                'quantity' => 0,
                'harga' => 0,
                'subtotal' => 0,
                'tipe_item' => 'custom',
                'checkout_at' => now(),
            ]);

            // Buat alamat pengiriman
            Address::create([
                'order_id' => $order->id,
                'user_id' => Auth::id() ?? null,
                'nama_penerima' => $request->nama,
                'telepon' => '-',
                'provinsi' => '-',
                'kota' => '-',
                'kecamatan' => '-',
                'desa' => '-',
                'kode_pos' => '-',
                'alamat_lengkap' => $request->alamat,
                'latitude' => null,
                'longitude' => null,
                'detail_alamat' => 'Custom Order',
                'checkout_at' => now(),
            ]);

            DB::commit();

            // Format pesan WhatsApp
            $message = $this->formatWhatsAppMessage($request, $invoice);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan custom berhasil dibuat! Silakan tunggu konfirmasi admin mengenai harga dan metode pembayaran.',
                'invoice' => $invoice,
                'whatsapp_message' => $message
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function formatWhatsAppMessage($request, $invoice)
    {
        return "Halo Poppy Suhaimi Craft! Saya ingin memesan custom order:

📋 *DETAIL PESANAN CUSTOM*
📄 *Invoice:* {$invoice}

👤 *Data Pemesan:*
• Nama: {$request->nama}
• Alamat: {$request->alamat}

🛍️ *Detail Produk:*
• Jenis Produk: {$request->jenis_produk}
• Deskripsi: 
{$request->deskripsi}

💰 *Status Harga:* Menunggu Konfirmasi Admin
💳 *Metode Bayar:* Menunggu Konfirmasi Admin

⏰ *Waktu Order:* " . now()->translatedFormat('l, d F Y H:i') . "

_Saya menunggu konfirmasi dan informasi lebih lanjut mengenai harga, metode pembayaran, dan waktu pengerjaan. Terima kasih!_";
    }
}