<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update semua custom order yang pending untuk set kedua quantity ke 0
        // Menggunakan JOIN manual karena whereHas tidak bisa digunakan di DB::table
        DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('order_items.tipe_item', 'custom')
            ->where('orders.status', 'pending')
            ->where('orders.jenis_pesanan', 'custom')
            ->update([
                'order_items.qty' => 0,
                'order_items.quantity' => 0,
                'order_items.harga' => 0,
                'order_items.subtotal' => 0,
                'order_items.updated_at' => now()
            ]);
    }

    public function down()
    {
        // Tidak perlu rollback
    }
};