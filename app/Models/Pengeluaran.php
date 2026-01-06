<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';
    protected $fillable = [
        'tanggal',
        'kategori',
        'sub_kategori',
        'jumlah',
        'keterangan',
        'bukti',
        'user_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2'
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Format kategori pengeluaran
    public function getKategoriFormattedAttribute()
    {
        $kategori = [
            'bahan_baku' => 'Bahan Baku',
            'alat' => 'Alat & Peralatan',
            'ongkos_kirim' => 'Ongkos Kirim',
            'transport' => 'Transportasi',
            'gaji' => 'Gaji Karyawan',
            'listrik' => 'Listrik & Air',
            'internet' => 'Internet & Telepon',
            'pemeliharaan' => 'Pemeliharaan',
            'promosi' => 'Promosi & Marketing',
            'sewa' => 'Sewa Tempat',
            'pajak' => 'Pajak',
            'lainnya' => 'Lainnya'
        ];

        return $kategori[$this->kategori] ?? $this->kategori;
    }

    // Format tipe pengeluaran
    public function getTipePengeluaranAttribute()
    {
        $tetap = ['gaji', 'listrik', 'internet', 'sewa', 'pajak'];
        return in_array($this->kategori, $tetap) ? 'Tetap' : 'Variabel';
    }
}