<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Buat notifikasi chat
     */
    public static function createChatNotification($userId, $fromUserName, $chatId = null)
    {
        try {
            $data = $chatId ? ['chat_id' => $chatId] : null;
            
            $notification = Notification::create([
                'user_id' => $userId,
                'type' => 'chat',
                'title' => 'Pesan Baru',
                'message' => "Anda memiliki pesan baru dari {$fromUserName}",
                'data' => $data,
                'is_read' => false
            ]);

            // Trigger event untuk real-time notification
            self::broadcastNotification($userId, $notification);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating chat notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buat notifikasi produk baru untuk semua user
     */
    // Di NotificationService.php - method createProductNotificationForAllUsers()
public static function createProductNotificationForAllUsers($productName, $productId = null)
{
    try {
        $users = User::where('role', 'pengguna')->get(); // ✅ GUNAKAN 'pengguna'
        $createdCount = 0;

        foreach ($users as $user) {
            $notification = self::createProductNotification($user->id, $productName, $productId);
            if ($notification) {
                $createdCount++;
            }
        }

        Log::info("Created {$createdCount} product notifications for {$productName}");
        return $createdCount;

    } catch (\Exception $e) {
        Log::error('Error creating product notifications for all users: ' . $e->getMessage());
        return 0;
    }
}

    /**
     * Buat notifikasi produk baru
     */
    public static function createProductNotification($userId, $productName, $productId = null)
{
    try {
        \Log::info("🔄 Creating product notification...");
        \Log::info("   User ID: {$userId}");
        \Log::info("   Product: {$productName}");
        \Log::info("   Product ID: " . ($productId ?? 'NULL'));

        // Validasi user exists
        $user = \App\Models\User::find($userId);
        if (!$user) {
            \Log::error("❌ User not found: {$userId}");
            return null;
        }

        $data = $productId ? ['product_id' => $productId] : null;
        
        \Log::info("   Data: " . json_encode($data));

        $notification = Notification::create([
            'user_id' => $userId,
            'type' => 'produk',
            'title' => 'Produk Baru Tersedia',
            'message' => "Produk {$productName} telah ditambahkan. Lihat sekarang!",
            'data' => $data,
            'is_read' => false
        ]);

        \Log::info("✅ Notification created successfully! ID: {$notification->id}");
        
        return $notification;
        
    } catch (\Exception $e) {
        \Log::error('❌ Error in createProductNotification: ' . $e->getMessage());
        \Log::error('❌ Stack trace: ' . $e->getTraceAsString());
        return null;
    }
}

    /**
     * Buat notifikasi update status pesanan
     */
    // Di App\Services\NotificationService.php - method createOrderNotification
public static function createOrderNotification($userId, $orderId, $status, $orderNumber = null)
{
    try {
        $messages = [
            'pending' => 'Pesanan Anda sedang diproses',
            'dikemas' => 'Pesanan Anda sedang dikemas 🎁',
            'dikirim' => 'Pesanan Anda sedang dikirim 🚚',
            'selesai' => 'Pesanan Anda telah sampai! ✅',
            'dibatalkan' => 'Pesanan Anda dibatalkan ❌',
            'confirmed' => 'Pesanan Anda telah dikonfirmasi',
            'processing' => 'Pesanan Anda sedang diproses',
            'shipped' => 'Pesanan Anda sedang dikirim',
            'delivered' => 'Pesanan Anda telah sampai',
            'cancelled' => 'Pesanan Anda dibatalkan'
        ];

        $messageText = $messages[$status] ?? 'Status pesanan diperbarui';
        
        if ($orderNumber) {
            $messageText = "{$messageText} - {$orderNumber}";
        }

        $data = ['order_id' => $orderId];
        
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => 'pesanan',
            'title' => 'Update Status Pesanan',
            'message' => $messageText,
            'data' => $data,
            'is_read' => false
        ]);

        self::broadcastNotification($userId, $notification);

        return $notification;
    } catch (\Exception $e) {
        Log::error('Error creating order notification: ' . $e->getMessage());
        return null;
    }
}

    /**
     * Buat notifikasi pesanan baru dibuat
     */
    public static function createOrderCreatedNotification($userId, $orderId, $orderNumber = null)
    {
        try {
            $messageText = $orderNumber ? "Pesanan {$orderNumber} berhasil dibuat" : "Pesanan berhasil dibuat";
            
            $data = ['order_id' => $orderId];
            
            $notification = Notification::create([
                'user_id' => $userId,
                'type' => 'pesanan',
                'title' => 'Pesanan Baru Dibuat',
                'message' => $messageText,
                'data' => $data,
                'is_read' => false
            ]);

            self::broadcastNotification($userId, $notification);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating order created notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buat notifikasi pembayaran
     */
    public static function createPaymentNotification($userId, $orderId, $status, $orderNumber = null)
    {
        try {
            $messages = [
                'pending' => 'Pembayaran Anda sedang diverifikasi',
                'success' => 'Pembayaran Anda berhasil dikonfirmasi',
                'failed' => 'Pembayaran Anda gagal',
                'expired' => 'Pembayaran Anda telah kedaluwarsa'
            ];

            $messageText = $messages[$status] ?? 'Status pembayaran diperbarui';
            
            if ($orderNumber) {
                $messageText = "{$messageText} - {$orderNumber}";
            }

            $data = ['order_id' => $orderId];
            
            $notification = Notification::create([
                'user_id' => $userId,
                'type' => 'pesanan',
                'title' => 'Update Pembayaran',
                'message' => $messageText,
                'data' => $data,
                'is_read' => false
            ]);

            self::broadcastNotification($userId, $notification);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating payment notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buat notifikasi custom
     */
    public static function createCustomNotification($userId, $type, $title, $message, $data = null)
    {
        try {
            $notification = Notification::create([
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'is_read' => false
            ]);

            self::broadcastNotification($userId, $notification);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error creating custom notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buat notifikasi untuk multiple users
     */
    public static function createBulkNotification(array $userIds, $type, $title, $message, $data = null)
    {
        try {
            $notifications = [];
            foreach ($userIds as $userId) {
                $notification = self::createCustomNotification($userId, $type, $title, $message, $data);
                if ($notification) {
                    $notifications[] = $notification;
                }
            }
            return $notifications;
        } catch (\Exception $e) {
            Log::error('Error creating bulk notifications: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Mark notifikasi sebagai sudah dibaca
     */
    public static function markAsRead($notificationId, $userId = null)
    {
        try {
            $query = Notification::where('id', $notificationId);
            
            if ($userId) {
                $query->where('user_id', $userId);
            }

            $notification = $query->firstOrFail();
            $notification->update(['is_read' => true]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Error marking notification as read: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mark multiple notifications as read
     */
    public static function markMultipleAsRead(array $notificationIds, $userId = null)
    {
        try {
            $query = Notification::whereIn('id', $notificationIds);
            
            if ($userId) {
                $query->where('user_id', $userId);
            }

            return $query->update(['is_read' => true]);
        } catch (\Exception $e) {
            Log::error('Error marking multiple notifications as read: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus notifikasi
     */
    public static function deleteNotification($notificationId, $userId = null)
    {
        try {
            $query = Notification::where('id', $notificationId);
            
            if ($userId) {
                $query->where('user_id', $userId);
            }

            return $query->delete() > 0;
        } catch (\Exception $e) {
            Log::error('Error deleting notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Dapatkan jumlah notifikasi belum dibaca
     */
    public static function getUnreadCount($userId)
    {
        try {
            return Notification::where('user_id', $userId)
                ->where('is_read', false)
                ->count();
        } catch (\Exception $e) {
            Log::error('Error getting unread count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Dapatkan jumlah notifikasi belum dibaca per tipe
     */
    public static function getUnreadCountByType($userId, $type = null)
    {
        try {
            $query = Notification::where('user_id', $userId)
                ->where('is_read', false);

            if ($type) {
                $query->where('type', $type);
            }

            return $query->count();
        } catch (\Exception $e) {
            Log::error('Error getting unread count by type: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Dapatkan notifikasi user
     */
    public static function getUserNotifications($userId, $type = null, $limit = null)
    {
        try {
            $query = Notification::where('user_id', $userId)
                ->orderBy('created_at', 'desc');

            if ($type) {
                $query->where('type', $type);
            }

            if ($limit) {
                $query->limit($limit);
            }

            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error getting user notifications: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Clean up old notifications (older than 30 days)
     */
    public static function cleanupOldNotifications($days = 30)
    {
        try {
            $date = now()->subDays($days);
            $deletedCount = Notification::where('created_at', '<', $date)->delete();
            
            Log::info("Cleaned up {$deletedCount} old notifications");
            return $deletedCount;
        } catch (\Exception $e) {
            Log::error('Error cleaning up old notifications: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Broadcast notification untuk real-time updates
     */
    private static function broadcastNotification($userId, $notification)
    {
        try {
            // Anda bisa mengintegrasikan dengan WebSocket/Pusher di sini
            // Contoh: event(new NotificationCreated($notification));
            
            // Untuk sekarang, kita log saja
            Log::info("Notification created for user {$userId}: {$notification->title}");
            
        } catch (\Exception $e) {
            Log::error('Error broadcasting notification: ' . $e->getMessage());
        }
    }
}