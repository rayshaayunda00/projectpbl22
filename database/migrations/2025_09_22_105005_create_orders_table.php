<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // kalau user login
            $table->string('nama');
            $table->string('email');
            $table->string('no_telp');
            $table->text('alamat');
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->string('status')->default('pending'); // pending, paid, shipped, etc
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
