<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('product_sizes', function (Blueprint $table) {
        $table->string('panduan_ukuran')->nullable()->after('harga');
    });
}

public function down()
{
    Schema::table('product_sizes', function (Blueprint $table) {
        $table->dropColumn('panduan_ukuran');
    });
}

};
