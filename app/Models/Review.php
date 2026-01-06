<?php
// app/Models/Review.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'order_item_id',
        'rating',
        'review_text',
        'media'
    ];

    protected $casts = [
        'media' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withDefault([
            'nama_produk' => 'Custom Order',
            'deskripsi' => 'Produk custom order',
            'photos' => collect([])
        ]);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    // Accessor untuk media
    public function getMediaUrlsAttribute()
    {
        if (!$this->media) {
            return [];
        }

        $mediaArray = $this->media;
        if (is_string($mediaArray)) {
            $mediaArray = json_decode($mediaArray, true) ?? [];
        }

        if (!is_array($mediaArray)) {
            return [];
        }

        return array_map(function ($path) {
            return asset('storage/' . $path);
        }, $mediaArray);
    }

    // Cek apakah ini review untuk custom order
    public function getIsCustomOrderAttribute()
    {
        return $this->orderItem && 
               $this->orderItem->order && 
               $this->orderItem->order->jenis_pesanan === 'custom';
    }

    // Accessor untuk nama produk yang benar
    public function getDisplayProductNameAttribute()
    {
        if ($this->is_custom_order) {
            return $this->orderItem->jenis_produk ?? 'Custom Order';
        }

        return $this->product->nama_produk ?? 'Produk tidak ditemukan';
    }

    // Accessor untuk detail custom order
    public function getCustomDetailsAttribute()
    {
        if (!$this->is_custom_order) {
            return null;
        }

        return [
            'jenis_produk' => $this->orderItem->jenis_produk ?? 'Custom Order',
            'deskripsi_custom' => $this->orderItem->deskripsi_custom ?? null,
            'ukuran' => $this->orderItem->ukuran ?? null
        ];
    }
}