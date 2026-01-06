<?php
// database/migrations/[timestamp]_add_is_custom_to_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsCustomToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Tambahkan setelah kolom is_best_seller
            $table->boolean('is_custom')->default(false)->after('is_best_seller');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_custom');
        });
    }
}