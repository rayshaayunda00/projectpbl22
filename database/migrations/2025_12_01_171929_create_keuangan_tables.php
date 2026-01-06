<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel Pendapatan Manual
        Schema::create('pendapatan_manual', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->string('sumber'); // offline, whatsapp, transfer_langsung, dll
            $table->text('keterangan')->nullable();
            $table->string('dokumen')->nullable(); // file bukti
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Tabel Pengeluaran
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori'); // bahan_baku, alat, ongkos_kirim, transport, gaji, dll
            $table->string('sub_kategori')->nullable();
            $table->decimal('jumlah', 15, 2);
            $table->text('keterangan')->nullable();
            $table->string('bukti')->nullable(); // foto struk
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        // Tabel Kategori Pengeluaran (untuk master data)
        Schema::create('kategori_pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tipe'); // tetap, variabel
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Tambah kolom ke tabel orders untuk tracking keuangan
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('tercatat_keuangan')->default(false);
            $table->timestamp('tercatat_pada')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pendapatan_manual');
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('kategori_pengeluaran');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tercatat_keuangan', 'tercatat_pada']);
        });
    }
};