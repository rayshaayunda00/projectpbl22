<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'amount',
        'occurred_at',
        'notes',
        'category'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'occurred_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($expense) {
            if (empty($expense->occurred_at)) {
                $expense->occurred_at = now();
            }
        });
    }

    // Scopes
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('occurred_at', now()->month)
                    ->whereYear('occurred_at', now()->year);
    }

    public function scopeLastMonth($query)
    {
        $lastMonth = now()->subMonth();
        return $query->whereMonth('occurred_at', $lastMonth->month)
                    ->whereYear('occurred_at', $lastMonth->year);
    }

    public function scopeBetweenDates($query, $start, $end)
    {
        return $query->whereBetween('occurred_at', [$start, $end]);
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getFormattedDateAttribute()
    {
        return $this->occurred_at->translatedFormat('d F Y H:i');
    }
}