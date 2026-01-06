<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email');
            $table->string('telepon', 20);
            $table->string('jenis_produk');
            $table->text('deskripsi');
            $table->text('alamat');
            $table->decimal('harga_produk', 12, 2)->nullable();
            $table->decimal('ongkir', 12, 2)->nullable();
            $table->decimal('total_harga', 12, 2)->nullable();
            $table->enum('status', ['menunggu_konfirmasi', 'dikonfirmasi', 'dibatalkan'])->default('menunggu_konfirmasi');
            $table->enum('metode_pembayaran', ['COD', 'Transfer', 'QRIS'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
