// database/migrations/2025_11_16_xxxx_add_tipe_item_to_order_items.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipeItemToOrderItems extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'tipe_item')) {
                $table->enum('tipe_item', ['regular', 'custom'])->default('regular')->after('deskripsi_custom');
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('tipe_item');
        });
    }
}