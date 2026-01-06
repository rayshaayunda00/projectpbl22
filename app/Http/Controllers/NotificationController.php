<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
{
    $user = Auth::user();
    
    // Debug: Cek apakah user ada
    if (!$user) {
        \Log::error('User not authenticated in notification index');
        return redirect()->route('login');
    }

    // Debug: Cek jumlah notifikasi di database
    $totalNotifications = Notification::where('user_id', $user->id)->count();
    \Log::info("Total notifications for user {$user->id}: {$totalNotifications}");

    // Ambil semua notifikasi
    $allNotifications = Notification::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    // Filter berdasarkan tipe
    $productNotifications = $allNotifications->where('type', 'produk');
    $orderNotifications = $allNotifications->where('type', 'pesanan');
    $chatNotifications = $allNotifications->where('type', 'chat');

    // Debug: Log jumlah per tipe
    \Log::info("Product notifications: " . $productNotifications->count());
    \Log::info("Order notifications: " . $orderNotifications->count());
    \Log::info("Chat notifications: " . $chatNotifications->count());

    return view('notifuser.index', compact(
        'allNotifications',
        'productNotifications',
        'orderNotifications',
        'chatNotifications'
    ));
}

    public function markAsRead($id)
    {
        try {
            $notification = Notification::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $notification->update(['is_read' => true]);

            // Get updated unread count for all types
            $unreadCounts = $this->getUnreadCounts();

            return response()->json([
                'success' => true,
                'unread_counts' => $unreadCounts,
                'message' => 'Notifikasi ditandai sebagai sudah dibaca'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking notification as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menandai notifikasi sebagai dibaca'
            ], 500);
        }
    }

    public function markAllAsRead()
    {
        try {
            Notification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Semua notifikasi telah ditandai sebagai dibaca',
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking all notifications as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menandai semua notifikasi sebagai dibaca'
            ], 500);
        }
    }

    public function markTypeAsRead($type)
    {
        try {
            Notification::where('user_id', Auth::id())
                ->where('type', $type)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return response()->json([
                'success' => true,
                'message' => "Semua notifikasi {$type} telah ditandai sebagai dibaca",
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking type notifications as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menandai notifikasi sebagai dibaca'
            ], 500);
        }
    }

    public function getUnreadCount()
    {
        try {
            $count = Notification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->count();

            return response()->json([
                'success' => true,
                'count' => $count,
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching notification count: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'count' => 0,
                'unread_counts' => $this->getUnreadCounts(),
                'error' => $e->getMessage()
            ]);
        }
    }

    public function getNotificationsByType($typeParam)
    {
        try {
            $notifications = Notification::where('user_id', Auth::id())
                ->where('type', $typeParam)
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'notifications' => $notifications->items(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'total' => $notifications->total(),
                ],
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching notifications by type: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'notifications' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    public function delete($id)
    {
        try {
            $notification = Notification::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $notification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil dihapus',
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting notification: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus notifikasi'
            ], 500);
        }
    }

    public function clearAll()
    {
        try {
            Notification::where('user_id', Auth::id())->delete();

            return response()->json([
                'success' => true,
                'message' => 'Semua notifikasi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error clearing all notifications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus semua notifikasi'
            ], 500);
        }
    }

    public function clearType($type)
    {
        try {
            Notification::where('user_id', Auth::id())
                ->where('type', $type)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Semua notifikasi {$type} berhasil dihapus",
                'unread_counts' => $this->getUnreadCounts()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error clearing type notifications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus notifikasi'
            ], 500);
        }
    }

    /**
     * Redirect to notification target
     */
   /**
 * Redirect to notification target
 */
public function redirect($id)
{
    try {
        $notification = Notification::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        // Mark as read when clicked
        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        \Log::info("🔄 Redirecting notification - ID: {$notification->id}, Type: {$notification->type}");

        // Redirect based on notification type and data
        return $this->getNotificationRedirect($notification);

    } catch (\Exception $e) {
        \Log::error('Error redirecting notification: ' . $e->getMessage());
        \Log::error('Notification ID: ' . $id . ', User ID: ' . Auth::id());
        return redirect()->route('notifications.index')
            ->with('error', 'Notifikasi tidak ditemukan');
    }
}

    /**
     * Get redirect URL based on notification type
     */
    /**
 * Get redirect URL based on notification type
 */
private function getNotificationRedirect($notification)
{
    // ✅ PERBAIKI: Handle data yang sudah array atau masih JSON string
    $data = $notification->data;
    
    // Jika data adalah string, decode sebagai JSON
    if (is_string($data)) {
        $data = json_decode($data, true) ?? [];
    }
    
    // Jika data adalah array, gunakan langsung
    if (!is_array($data)) {
        $data = [];
    }

    \Log::info("🔗 Notification Redirect - Type: {$notification->type}, Data: " . json_encode($data));

    switch ($notification->type) {
        case 'chat':
            $chatId = $data['chat_id'] ?? null;
            if ($chatId) {
                return redirect()->route('chat.room', ['chat_id' => $chatId]);
            }
            return redirect()->route('chat.room.list');

        case 'produk':
            $productId = $data['product_id'] ?? null;
            if ($productId) {
                return redirect()->route('product.detail', ['id' => $productId]);
            }
            return redirect()->route('product.index');

        case 'pesanan':
            $orderId = $data['order_id'] ?? null;
            if ($orderId) {
                return redirect()->route('user.profile', ['tab' => 'pesanan', 'order_id' => $orderId]);
            }
            return redirect()->route('user.profile', ['tab' => 'pesanan']);

        default:
            return redirect()->route('notifications.index');
    }
}

    /**
     * Get unread counts for all notification types
     */
    private function getUnreadCounts()
    {
        $userId = Auth::id();
        
        return [
            'all' => Notification::where('user_id', $userId)->where('is_read', false)->count(),
            'produk' => Notification::where('user_id', $userId)->where('type', 'produk')->where('is_read', false)->count(),
            'pesanan' => Notification::where('user_id', $userId)->where('type', 'pesanan')->where('is_read', false)->count(),
            'chat' => Notification::where('user_id', $userId)->where('type', 'chat')->where('is_read', false)->count(),
        ];
    }
}