<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus semua foreign key constraints di chats table
        Schema::table('chats', function (Blueprint $table) {
            // Drop foreign keys jika ada
            if (Schema::hasTable('chats')) {
                // Untuk user_id
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // Continue
                }
                
                // Untuk admin_id  
                try {
                    $table->dropForeign(['admin_id']);
                } catch (\Exception $e) {
                    // Continue
                }
            }
        });

        // Buat ulang foreign keys yang benar
        Schema::table('chats', function (Blueprint $table) {
            // User adalah customer (dari users table)
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            // Admin juga dari users table  
            $table->foreign('admin_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['admin_id']);
        });
    }
};