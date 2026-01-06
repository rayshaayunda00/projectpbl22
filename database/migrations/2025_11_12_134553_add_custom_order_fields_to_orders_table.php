<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_custom_order_fields_to_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('jenis_pesanan', ['regular', 'custom'])->default('regular')->after('status');
            $table->decimal('harga_final', 12, 2)->nullable()->after('total');
            $table->decimal('ongkir_final', 12, 2)->nullable()->after('harga_final');
            $table->decimal('total_final', 12, 2)->nullable()->after('ongkir_final');
            $table->text('catatan_admin')->nullable()->after('catatan');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['jenis_pesanan', 'harga_final', 'ongkir_final', 'total_final', 'catatan_admin']);
        });
    }
};