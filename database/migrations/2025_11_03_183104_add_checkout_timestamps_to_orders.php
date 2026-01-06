<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom di tabel orders
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('checkout_at')->nullable()->after('catatan');
            $table->string('customer_timezone')->default('Asia/Jakarta')->after('checkout_at');
        });

        // Tambah kolom di tabel order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->timestamp('checkout_at')->nullable()->after('subtotal');
        });

        // Tambah kolom di tabel addresses
        Schema::table('addresses', function (Blueprint $table) {
            $table->timestamp('checkout_at')->nullable()->after('detail_alamat');
        });

        // Update data existing - set checkout_at = created_at
        DB::statement('UPDATE orders SET checkout_at = created_at WHERE checkout_at IS NULL');
        DB::statement('UPDATE order_items SET checkout_at = created_at WHERE checkout_at IS NULL');
        DB::statement('UPDATE addresses SET checkout_at = created_at WHERE checkout_at IS NULL');
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['checkout_at', 'customer_timezone']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('checkout_at');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropColumn('checkout_at');
        });
    }
};