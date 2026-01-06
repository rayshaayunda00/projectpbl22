<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus foreign key constraint yang bermasalah
        Schema::table('chats', function (Blueprint $table) {
            // Coba drop foreign key dengan nama yang mungkin
            try {
                $table->dropForeign('chats_user_id_foreign');
            } catch (\Exception $e) {
                // Ignore jika foreign key tidak ada
            }
        });

        // Buat foreign key baru ke users table
        Schema::table('chats', function (Blueprint $table) {
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};