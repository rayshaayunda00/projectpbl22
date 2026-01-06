<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'kategori_pengeluaran';
    protected $fillable = ['nama', 'tipe', 'deskripsi', 'aktif'];

    // Relasi ke pengeluaran
    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class, 'kategori', 'nama');
    }
}