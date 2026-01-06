<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'invoice', 'status', 'jenis_pesanan', 'payment_method', 'bukti_transfer',
        'subtotal', 'ongkir', 'total', 'catatan', 'checkout_at', 
        'customer_timezone', 'paid_at', 'completed_at', 'catatan_admin'
    ];

    protected $casts = [
        'checkout_at' => 'datetime',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'ongkir' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected $attributes = [
        'customer_timezone' => 'Asia/Jakarta',
        'jenis_pesanan' => 'regular',
    ];

    // ===== RELATIONSHIPS =====
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->hasOne(Address::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // ===== SCOPES UNTUK LAPORAN KEUANGAN =====

    /**
     * Scope untuk orders yang selesai (menggunakan completed_at atau updated_at)
     */
    public function scopeSelesai($query)
{
    return $query->where('status', 'selesai')
                ->where(function($q) {
                    // Jika ada completed_at, gunakan completed_at
                    // Jika tidak ada, gunakan updated_at saat status berubah menjadi 'selesai'
                    $q->whereNotNull('completed_at')
                      ->orWhere(function($q2) {
                          $q2->whereNull('completed_at')
                             ->where('status', 'selesai')
                             ->whereNotNull('updated_at');
                      });
                });
}

public function scopePaidOrCompleted($query)
{
    return $query->where(function($q) {
        $q->where('status', 'selesai')
          ->orWhere('status_pembayaran', 'paid')
          ->orWhere('status', 'dikirim');
    });
}

public function scopeKeuanganSelesai($query)
{
    return $query->where('status', 'selesai');
}

    /**
     * Scope untuk mendapatkan tanggal efektif (completed_at atau updated_at)
     */
    public function scopeWithEffectiveDate($query)
    {
        return $query->select('*')
                    ->selectRaw('COALESCE(completed_at, updated_at) as effective_date');
    }

    /**
     * Scope untuk filter berdasarkan tanggal efektif
     */
    public function scopeWhereEffectiveDateBetween($query, $start, $end)
{
    return $query->where(function($q) use ($start, $end) {
        $q->whereBetween('completed_at', [$start, $end])
          ->orWhere(function($q2) use ($start, $end) {
              $q2->whereNull('completed_at')
                 ->where('status', 'selesai')
                 ->whereBetween('updated_at', [$start, $end]);
          });
    });
}

    public function scopeHariIni($query)
    {
        $start = today()->startOfDay();
        $end = today()->endOfDay();
        
        return $query->selesai()->whereEffectiveDateBetween($start, $end);
    }

    public function scopeBulanIni($query)
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        
        return $query->selesai()->whereEffectiveDateBetween($start, $end);
    }

    public function scopeTahunIni($query)
    {
        $start = now()->startOfYear();
        $end = now()->endOfYear();
        
        return $query->selesai()->whereEffectiveDateBetween($start, $end);
    }

    // Scopes untuk checkout
    public function scopeCheckoutToday($query)
    {
        return $query->whereDate('checkout_at', today());
    }

    public function scopeCheckoutBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('checkout_at', [$startDate, $endDate]);
    }

    // ===== ACCESSORS & METHODS =====
    
    /**
     * Accessor untuk mendapatkan tanggal efektif
     */
    public function getEffectiveDateAttribute()
    {
        return $this->completed_at ?? $this->updated_at;
    }

    /**
     * Accessor untuk mendapatkan tanggal efektif format carbon
     */
    public function getEffectiveDateCarbonAttribute()
    {
        return $this->effective_date ? Carbon::parse($this->effective_date) : null;
    }

    /**
     * Method untuk mendapatkan checkout time dengan timezone
     * (Metode lama untuk backward compatibility)
     */
    public function getCheckoutWithTimezone()
    {
        if (!$this->checkout_at) {
            return null;
        }

        $timezone = $this->customer_timezone ?? 'Asia/Jakarta';
        return Carbon::parse($this->checkout_at)->timezone($timezone);
    }

    /**
     * Accessor untuk formatted checkout time dengan timezone
     */
    public function getFormattedCheckoutAtAttribute()
    {
        if (!$this->checkout_at) {
            return '-';
        }

        $timezone = $this->customer_timezone ?? 'Asia/Jakarta';
        $checkoutTime = Carbon::parse($this->checkout_at)->timezone($timezone);

        return [
            'date' => $checkoutTime->translatedFormat('d F Y'),
            'time' => $checkoutTime->format('H:i'),
            'day' => $checkoutTime->translatedFormat('l'),
            'full' => $checkoutTime->translatedFormat('l, d F Y H:i'),
            'full_with_timezone' => $checkoutTime->translatedFormat('l, d F Y H:i') . ' WIB',
            'for_humans' => $checkoutTime->diffForHumans(),
            'carbon' => $checkoutTime // Tambahkan objek carbon untuk fleksibilitas
        ];
    }

    public function getFormattedPaymentMethodAttribute()
    {
        if ($this->jenis_pesanan === 'custom' && $this->status === 'pending') {
            return 'menunggu_konfirmasi';
        }
        
        return $this->payment_method;
    }

    public function getStatusPembayaranFormattedAttribute()
    {
        if ($this->jenis_pesanan === 'custom' && $this->status === 'pending') {
            return 'Menunggu Konfirmasi Harga';
        }
        
        return $this->status_pembayaran;
    }

    public function getDisplayQtyAttribute()
    {
        if ($this->jenis_pesanan === 'custom' && $this->status === 'pending') {
            return 'Menunggu Konfirmasi';
        }
        
        $firstItem = $this->orderItems->first();
        return $firstItem ? $firstItem->qty . ' pcs' : '0 pcs';
    }

    public function getDisplayHargaAttribute()
    {
        if ($this->jenis_pesanan === 'custom' && $this->status === 'pending') {
            return 'Menunggu Konfirmasi';
        }
        
        $firstItem = $this->orderItems->first();
        return $firstItem && $firstItem->harga > 0 ? 'Rp ' . number_format($firstItem->harga, 0, ',', '.') : 'Menunggu Konfirmasi';
    }

    public function getFormattedStatusAttribute()
    {
        $statusMap = [
            'pending' => 'Menunggu Konfirmasi',
            'paid' => 'Dibayar',
            'dikemas' => 'Dikemas',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    // Method untuk mendapatkan waktu dengan timezone
    public function getTimeWithTimezone($dateTime, $format = null)
    {
        if (!$dateTime) {
            return null;
        }

        $timezone = $this->customer_timezone ?? 'Asia/Jakarta';
        $carbonTime = Carbon::parse($dateTime)->timezone($timezone);

        if ($format) {
            return $carbonTime->format($format);
        }

        return $carbonTime;
    }

    // Method untuk cek apakah order bisa dikonfirmasi
    public function canBeConfirmed()
    {
        return $this->status === 'pending' && $this->payment_method === 'transfer';
    }

    // Method untuk cek apakah order bisa dikirim
    public function canBeShipped()
    {
        return in_array($this->status, ['paid', 'dikemas']);
    }

    // Method untuk cek apakah order bisa diselesaikan
    public function canBeCompleted()
    {
        return $this->status === 'dikirim';
    }

    // ===== HELPER METHODS FOR BLADE VIEWS =====
    
    /**
     * Format tanggal dengan timezone (untuk view)
     */
    public function formatDateWithTimezone($dateTime, $dateFormat = 'l, d F Y', $timeFormat = 'H:i', $includeTimezone = true)
    {
        if (!$dateTime) {
            return '-';
        }

        $timezone = $this->customer_timezone ?? 'Asia/Jakarta';
        $carbonDate = Carbon::parse($dateTime)->timezone($timezone);

        $dateString = $carbonDate->translatedFormat($dateFormat);
        $timeString = $carbonDate->format($timeFormat);
        
        if ($includeTimezone) {
            $timezoneString = $this->getTimezoneAbbreviation($timezone);
            return $dateString . '<br>' . $timeString . ' ' . $timezoneString;
        }
        
        return $dateString . '<br>' . $timeString;
    }

    /**
     * Get timezone abbreviation
     */
    private function getTimezoneAbbreviation($timezone)
    {
        $abbreviations = [
            'Asia/Jakarta' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            'UTC' => 'UTC'
        ];

        return $abbreviations[$timezone] ?? $timezone;
    }
}