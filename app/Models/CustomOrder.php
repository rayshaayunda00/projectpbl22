<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    use HasFactory;

    protected $table = 'custom_orders';

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'jenis_produk',
        'deskripsi',
        'file_referensi',
    ];

    
}
