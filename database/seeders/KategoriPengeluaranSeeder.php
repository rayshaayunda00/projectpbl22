<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriPengeluaran;

class KategoriPengeluaranSeeder extends Seeder
{
    public function run()
    {
        $kategori = [
            [
                'nama' => 'bahan_baku',
                'tipe' => 'variabel',
                'deskripsi' => 'Bahan baku untuk produksi'
            ],
            [
                'nama' => 'alat',
                'tipe' => 'tetap',
                'deskripsi' => 'Pembelian alat dan peralatan'
            ],
            [
                'nama' => 'ongkos_kirim',
                'tipe' => 'variabel',
                'deskripsi' => 'Biaya pengiriman ke customer'
            ],
            [
                'nama' => 'transport',
                'tipe' => 'variabel',
                'deskripsi' => 'Biaya transportasi'
            ],
            [
                'nama' => 'gaji',
                'tipe' => 'tetap',
                'deskripsi' => 'Gaji karyawan'
            ],
            [
                'nama' => 'listrik',
                'tipe' => 'tetap',
                'deskripsi' => 'Biaya listrik dan air'
            ],
            [
                'nama' => 'internet',
                'tipe' => 'tetap',
                'deskripsi' => 'Biaya internet dan telepon'
            ],
            [
                'nama' => 'pemeliharaan',
                'tipe' => 'variabel',
                'deskripsi' => 'Biaya pemeliharaan peralatan'
            ],
            [
                'nama' => 'promosi',
                'tipe' => 'variabel',
                'deskripsi' => 'Biaya promosi dan marketing'
            ],
            [
                'nama' => 'sewa',
                'tipe' => 'tetap',
                'deskripsi' => 'Biaya sewa tempat'
            ],
            [
                'nama' => 'pajak',
                'tipe' => 'tetap',
                'deskripsi' => 'Pembayaran pajak'
            ],
            [
                'nama' => 'lainnya',
                'tipe' => 'variabel',
                'deskripsi' => 'Pengeluaran lainnya'
            ],
        ];

        foreach ($kategori as $item) {
            KategoriPengeluaran::create($item);
        }
    }
}