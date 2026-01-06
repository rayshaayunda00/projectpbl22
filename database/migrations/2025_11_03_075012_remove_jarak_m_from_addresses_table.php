<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            // Hapus kolom jarak_m
            $table->dropColumn('jarak_m');
        });
    }

    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            // Jika rollback, tambahkan kembali kolom jarak_m
            $table->decimal('jarak_m', 10, 2)->nullable();
        });
    }
};
