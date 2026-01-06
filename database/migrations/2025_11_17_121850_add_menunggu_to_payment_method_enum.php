<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update enum values untuk payment_method - tambahkan 'menunggu'
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('menunggu', 'cod', 'transfer', 'qris') DEFAULT 'menunggu'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cod', 'transfer', 'qris') DEFAULT 'cod'");
    }
};