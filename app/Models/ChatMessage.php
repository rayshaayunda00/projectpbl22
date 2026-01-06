<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_id',
        'sender_id',
        'message',
        'type',
        'file_path',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationships
    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForChat($query, $chatId)
    {
        return $query->where('chat_id', $chatId);
    }

    // Methods
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }
    }

    public function isFromCustomer()
    {
        return $this->sender->role === 'customer';
    }

    public function isFromAdmin()
    {
        return $this->sender->role === 'admin';
    }

    // Accessors
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getFormattedDateAttribute()
    {
        if ($this->created_at->isToday()) {
            return $this->created_at->format('H:i');
        } elseif ($this->created_at->isYesterday()) {
            return 'Kemarin ' . $this->created_at->format('H:i');
        } else {
            return $this->created_at->format('d M Y H:i');
        }
    }

    // Dalam model Chat
public function markAsReadForCustomer()
{
    $this->update([
        'unread_customer_count' => 0
    ]);
    
    // Tandai semua pesan admin sebagai dibaca
    $this->messages()
        ->where('sender_id', $this->admin_id)
        ->where('is_read', false)
        ->update(['is_read' => true]);
}
}