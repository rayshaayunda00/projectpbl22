<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReviewPhoto extends Model
{
    protected $fillable = ['review_id', 'path_gambar'];

    public function review()
    {
        return $this->belongsTo(ProductReview::class);
    }
}
