<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'order_id','user_id','nama_penerima','telepon','provinsi','kota','kecamatan','desa',
        'kode_pos','alamat_lengkap','latitude','longitude','jarak_m','detail_alamat', 'checkout_at'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'jarak_m' => 'decimal:2',
        'checkout_at' => 'datetime',
    ];

    // Boot method untuk auto-set checkout_at
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($address) {
            if (empty($address->checkout_at)) {
                $address->checkout_at = now();
            }
        });
    }

    // Relationships - TIDAK DIUBAH
    public function user() { return $this->belongsTo(\App\Models\User::class); }
    public function order() { return $this->belongsTo(Order::class); }
}