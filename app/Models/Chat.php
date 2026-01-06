<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'product_id',
        'subject',
        'is_resolved',
        'last_message_at',
        'unread_admin_count',
        'unread_customer_count'
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'is_resolved' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->latest();
    }

    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    // Scopes
    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    public function scopeHasUnreadAdmin($query)
    {
        return $query->where('unread_admin_count', '>', 0);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // PERBAIKI: markAsRead methods
    public function markAsReadForAdmin()
    {
        $this->update(['unread_admin_count' => 0]);
        // Tandai pesan dari customer sebagai sudah dibaca
        $this->messages()->where('sender_id', $this->user_id)->update(['is_read' => true]);
    }

    public function markAsReadForCustomer()
    {
        $this->update(['unread_customer_count' => 0]);
        // Tandai pesan dari admin sebagai sudah dibaca
        $this->messages()->where('sender_id', $this->admin_id)->update(['is_read' => true]);
    }

    public function incrementUnreadCount($forAdmin = false)
    {
        if ($forAdmin) {
            $this->increment('unread_admin_count');
        } else {
            $this->increment('unread_customer_count');
        }
    }

    public function isUnreadForAdmin()
    {
        return $this->unread_admin_count > 0;
    }

    public function isUnreadForCustomer()
    {
        return $this->unread_customer_count > 0;
    }
}