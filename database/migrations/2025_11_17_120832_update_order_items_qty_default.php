<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // Isi migration
public function up()
{
    Schema::table('order_items', function (Blueprint $table) {
        // Untuk custom order, set qty default ke 0 atau nullable
        $table->integer('qty')->default(0)->change();
    });
}

public function down()
{
    Schema::table('order_items', function (Blueprint $table) {
        $table->integer('qty')->default(1)->change();
    });
}
};
