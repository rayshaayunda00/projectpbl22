<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'bahan',
        'deskripsi',
        'panduan_ukuran',
        'pre_order',
        'is_custom',
        'is_best_seller', // TAMBAHKAN INI
    ];

    protected $casts = [
        'pre_order' => 'boolean',
        'is_best_seller' => 'boolean', // TAMBAHKAN INI
    ];

    public function photos()
    {
        return $this->hasMany(ProductPhoto::class, 'product_id');
    }

    public function sizes()
    {
        return $this->hasMany(ProductSizes::class, 'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function minPrice()
    {
        if ($this->sizes()->count() > 0) {
            return $this->sizes()->min('harga');
        }
        return $this->harga;
    }

    public function stokTotal()
    {
        if ($this->sizes()->count() > 0) {
            return $this->sizes()->sum('stok');
        }
        return $this->stok;
    }

    // ========== SCOPE UNTUK BEST SELLER ==========
    
    /**
     * Scope untuk produk best seller
     */
    public function scopeBestSeller($query)
    {
        return $query->where('is_best_seller', true);
    }

    /**
     * Scope untuk produk aktif (stok tersedia)
     */
    public function scopeAvailable($query)
    {
        return $query->where(function($q) {
            $q->where('stok', '>', 0)
              ->orWhereHas('sizes', function($sq) {
                  $sq->where('stok', '>', 0);
              });
        });
    }

    // ========== METHOD UNTUK PENGURANGAN STOK ==========
    
    public function reduceStock($quantity, $sizeId = null)
    {
        if ($sizeId) {
            $size = $this->sizes()->where('id', $sizeId)->first();
            if ($size) {
                if ($size->stok < $quantity) {
                    throw new \Exception("Stok tidak mencukupi untuk ukuran {$size->nama_ukuran}. Stok tersedia: {$size->stok}");
                }
                $size->decrement('stok', $quantity);
                \Log::info("Stok ukuran {$size->nama_ukuran} produk {$this->nama_produk} berkurang {$quantity}. Stok sisa: {$size->stok}");
            }
        } else {
            if ($this->stok < $quantity) {
                throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$this->stok}");
            }
            $this->decrement('stok', $quantity);
            \Log::info("Stok produk {$this->nama_produk} berkurang {$quantity}. Stok sisa: {$this->stok}");
        }

        return $this;
    }

    public function increaseStock($quantity, $sizeId = null)
    {
        if ($sizeId) {
            $size = $this->sizes()->where('id', $sizeId)->first();
            if ($size) {
                $size->increment('stok', $quantity);
                \Log::info("Stok ukuran {$size->nama_ukuran} produk {$this->nama_produk} bertambah {$quantity}. Stok sekarang: {$size->stok}");
            }
        } else {
            $this->increment('stok', $quantity);
            \Log::info("Stok produk {$this->nama_produk} bertambah {$quantity}. Stok sekarang: {$this->stok}");
        }

        return $this;
    }

    public function hasEnoughStock($quantity, $sizeId = null)
    {
        if ($sizeId) {
            $size = $this->sizes()->where('id', $sizeId)->first();
            return $size && $size->stok >= $quantity;
        }
        
        return $this->stok >= $quantity;
    }

    public function getAvailableStock($sizeId = null)
    {
        if ($sizeId) {
            $size = $this->sizes()->where('id', $sizeId)->first();
            return $size ? $size->stok : 0;
        }
        
        return $this->stok;
    }
}