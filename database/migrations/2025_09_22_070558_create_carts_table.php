<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // Relasi ke tabel products
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            // Relasi ke tabel product_sizes (bisa null jika produk tidak punya varian)
            $table->foreignId('product_size_id')
                ->nullable()
                ->constrained('product_sizes')
                ->nullOnDelete();

            // Jumlah produk
            $table->unsignedInteger('quantity')->default(1);

            // Harga satuan produk saat ditambahkan ke keranjang
            $table->decimal('price', 15, 2);

            // Total harga (otomatis dihitung dari price * quantity)
            $table->decimal('total_price', 15, 2)->virtualAs('price * quantity');

            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
