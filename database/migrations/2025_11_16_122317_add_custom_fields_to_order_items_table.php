// database/migrations/xxxx_add_custom_fields_to_order_items_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomFieldsToOrderItemsTable extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('jenis_produk')->nullable()->after('nama_produk');
            $table->text('deskripsi_custom')->nullable()->after('jenis_produk');
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['jenis_produk', 'deskripsi_custom']);
        });
    }
}