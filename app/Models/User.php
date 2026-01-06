<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'city', 'address', 'photo', 
        'role', 'google_id', 'is_active', 'last_login_at',
        'provider', 'provider_token', 'provider_refresh_token' // tambah ini
    ];

    protected $hidden = [
        'password', 'remember_token',
        'provider_token', 'provider_refresh_token' // sembunyikan token
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // ========== SOCIALITE METHODS ==========
    
    /**
     * Check if user registered via Google
     */
    public function isGoogleUser()
    {
        return !empty($this->google_id) || $this->provider === 'google';
    }

    /**
     * Update user data from Google
     */
    public function updateFromGoogle($googleUser)
    {
        $this->update([
            'google_id' => $googleUser->getId(),
            'photo' => $googleUser->getAvatar(),
            'provider' => 'google',
            'provider_token' => $googleUser->token,
            'provider_refresh_token' => $googleUser->refreshToken,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Create new user from Google
     */
    public static function createFromGoogle($googleUser)
    {
        return self::create([
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'photo' => $googleUser->getAvatar(),
            'provider' => 'google',
            'provider_token' => $googleUser->token,
            'provider_refresh_token' => $googleUser->refreshToken,
            'password' => bcrypt(Str::random(24)),
            'phone' => 'Belum diisi',
            'city' => 'Belum diisi',
            'address' => '-',
            'role' => 'pengguna',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
    }

    /**
     * Find or create user from Google
     */
    public static function findOrCreateFromGoogle($googleUser)
    {
        $user = self::where('email', $googleUser->getEmail())
                    ->orWhere('google_id', $googleUser->getId())
                    ->first();

        if ($user) {
            $user->updateFromGoogle($googleUser);
            return $user;
        }

        return self::createFromGoogle($googleUser);
    }

    // ========== RELATIONSHIPS ==========
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    // ========== ACCESSORS ==========
    public function getTransactionCountAttribute()
    {
        return $this->orders()->count();
    }

    public function getTotalSpentAttribute()
    {
        return $this->orders()->where('status', 'selesai')->sum('total');
    }

    public function customNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->customNotifications()
            ->where('is_read', false)
            ->count();
    }

    // ========== SCOPES ==========
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeCustomer($query)
    {
        return $query->where('role', 'pengguna');
    }

    public function scopeGoogleUsers($query)
    {
        return $query->whereNotNull('google_id');
    }
}