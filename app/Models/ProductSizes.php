<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSizes extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'nama_ukuran',
        'stok',
        'harga',
        'panduan_ukuran',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function hasStock($quantity)
    {
        return $this->stok >= $quantity;
    }

    // ========== METHOD BARU UNTUK PENGURANGAN STOK ==========
    
    /**
     * Kurangi stok ukuran
     */
    public function reduceStock($quantity)
    {
        if ($this->stok < $quantity) {
            throw new \Exception("Stok tidak mencukupi untuk ukuran {$this->nama_ukuran}. Stok tersedia: {$this->stok}");
        }
        
        $this->decrement('stok', $quantity);
        \Log::info("Stok ukuran {$this->nama_ukuran} produk {$this->product->nama_produk} berkurang {$quantity}. Stok sisa: {$this->stok}");
        
        return $this;
    }

    /**
     * Tambah stok ukuran
     */
    public function increaseStock($quantity)
    {
        $this->increment('stok', $quantity);
        \Log::info("Stok ukuran {$this->nama_ukuran} produk {$this->product->nama_produk} bertambah {$quantity}. Stok sekarang: {$this->stok}");
        
        return $this;
    }
}