<?php
// app/Models/OrderItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id','product_id','product_size_id','nama_produk','jenis_produk',
        'deskripsi_custom','tipe_item','ukuran','quantity','harga','subtotal', 'checkout_at'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'checkout_at' => 'datetime',
    ];

    protected $attributes = [
        'tipe_item' => 'regular',
    ];

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($orderItem) {
            if (empty($orderItem->checkout_at)) {
                $orderItem->checkout_at = now();
            }
            
            // Auto set tipe_item berdasarkan product_id
            if (empty($orderItem->tipe_item)) {
                $orderItem->tipe_item = $orderItem->product_id ? 'regular' : 'custom';
            }
        });
    }

    // Scope untuk custom items
    public function scopeCustomItems($query)
    {
        return $query->where('tipe_item', 'custom');
    }

    public function scopeRegularItems($query)
    {
        return $query->where('tipe_item', 'regular');
    }

    // Relationships
    public function order() { 
        return $this->belongsTo(Order::class); 
    }
    
    public function product() { 
        return $this->belongsTo(Product::class); 
    }
    
    public function size() { 
        return $this->belongsTo(\App\Models\ProductSizes::class, 'product_size_id'); 
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

        public function getDisplayQuantityAttribute()
    {
        // Gunakan quantity jika ada dan > 0, jika tidak gunakan qty, jika masih 0 gunakan 1
        if ($this->quantity && $this->quantity > 0) {
            return $this->quantity;
        } elseif ($this->qty && $this->qty > 0) {
            return $this->qty;
        }
        return 1;
    }
}