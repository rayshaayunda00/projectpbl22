<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('chats', function (Blueprint $table) {
            // Hapus FK product_id yang masih ada
            try {
                $table->dropForeign('chats_product_id_foreign');
            } catch (\Exception $e) {}
        });

        // Buat foreign key baru yang benar
        Schema::table('chats', function (Blueprint $table) {
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');

            $table->foreign('admin_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('chats', function (Blueprint $table) {
            try { $table->dropForeign(['user_id']); } catch (\Exception $e) {}
            try { $table->dropForeign(['admin_id']); } catch (\Exception $e) {}
        });
    }
};
