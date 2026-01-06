<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('custom_orders', function (Blueprint $table) {
            // Buat kolom yang tidak diperlukan menjadi nullable
            $table->string('email')->nullable()->change();
            $table->string('telepon')->nullable()->change();
            $table->string('file_referensi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('custom_orders', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('telepon')->nullable(false)->change();
        });
    }
};