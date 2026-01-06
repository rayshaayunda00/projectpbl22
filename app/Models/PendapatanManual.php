<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendapatanManual extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit
    protected $table = 'pendapatan_manual';

    protected $fillable = [
        'tanggal',
        'jumlah',
        'sumber',
        'keterangan',
        'dokumen',
        'user_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk sumber yang diformat
    public function getSumberFormattedAttribute()
    {
        $formats = [
            'offline' => 'Offline',
            'whatsapp' => 'WhatsApp',
            'instagram' => 'Instagram',
            'transfer_langsung' => 'Transfer',
            'lainnya' => 'Lainnya'
        ];

        return $formats[$this->sumber] ?? $this->sumber;
    }
}