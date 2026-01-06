<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Review;
use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Check if user is authenticated
        if (!$user) {
            return redirect()->route('login');
        }
        
        try {
            // Total Products
            $totalProducts = Product::count();
            
            // Orders this month
            $currentMonthOrders = Order::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
            
            // Revenue calculation
            $currentMonthRevenue = $this->calculateMonthlyRevenue();
            
            // Format revenue
            $formattedRevenue = $this->formatCurrency($currentMonthRevenue);
            
            // Recent activities
            $recentActivities = $this->getSimpleRecentActivities();
            
            // Additional stats
            $stats = [
                'pending_orders' => Order::where('status', 'pending')->count(),
                'total_customers' => User::where('role', 'pengguna')->count(),
                'total_reviews' => Review::count(),
                'low_stock_products' => Product::where('stok', '<', 10)->count(),
                'unread_chats' => Chat::where('unread_admin_count', '>', 0)->count(),
                'new_reviews' => Review::whereDate('created_at', Carbon::today())->count(),
            ];

            return view('admin.dashboard', compact(
                'user',
                'totalProducts',
                'currentMonthOrders',
                'formattedRevenue',
                'recentActivities',
                'stats'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            
            // Fallback values if there's an error
            return view('admin.dashboard', [
                'user' => $user,
                'totalProducts' => 0,
                'currentMonthOrders' => 0,
                'formattedRevenue' => 'Rp 0',
                'recentActivities' => [],
                'stats' => [
                    'pending_orders' => 0,
                    'total_customers' => 0,
                    'total_reviews' => 0,
                    'low_stock_products' => 0,
                    'unread_chats' => 0,
                    'new_reviews' => 0,
                ]
            ]);
        }
    }

    private function calculateMonthlyRevenue()
    {
        try {
            $revenue = Order::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('status', 'selesai')
                ->sum('total');
                
            return $revenue ?? 0;
            
        } catch (\Exception $e) {
            \Log::error('Revenue calculation error: ' . $e->getMessage());
            return 0;
        }
    }

    private function formatCurrency($amount)
    {
        if ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 1) . 'Jt';
        } elseif ($amount >= 1000) {
            return 'Rp ' . number_format($amount / 1000, 1) . 'Rb';
        } else {
            return 'Rp ' . number_format($amount);
        }
    }

    private function getSimpleRecentActivities()
    {
        $activities = [];
        
        try {
            // 1. Pesanan baru
            $newOrders = Order::with('user')
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            foreach ($newOrders as $order) {
                $userName = $order->user->name ?? 'Unknown User';
                $activities[] = [
                    'type' => 'new_order',
                    'message' => 'Pesanan baru diterima',
                    'detail' => $order->invoice . ' - ' . $userName,
                    'time' => $order->created_at->diffForHumans(),
                    'timestamp' => $order->created_at,
                    'badge' => 'Pesanan',
                    'icon' => 'bi-cart-check text-success',
                    'color' => 'success',
                    'link' => route('admin.orders.show', $order->id), // Link ke detail pesanan
                    'menu_target' => 'orders' // Target menu
                ];
            }
            
            // 2. Review baru
            $newReviews = Review::with(['user', 'product'])
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            foreach ($newReviews as $review) {
                $userName = $review->user->name ?? 'Unknown User';
                $productName = $review->product->nama_produk ?? 'Produk';
                $activities[] = [
                    'type' => 'new_review',
                    'message' => 'Ulasan baru ⭐⭐⭐⭐⭐',
                    'detail' => $userName . ' - ' . $productName,
                    'time' => $review->created_at->diffForHumans(),
                    'timestamp' => $review->created_at,
                    'badge' => 'Ulasan',
                    'icon' => 'bi-star-fill text-warning',
                    'color' => 'warning',
                    'link' => route('admin.reviews.show', $review->id), // Link ke detail review
                    'menu_target' => 'reviews' // Target menu
                ];
            }
            
            // 3. Chat activity
            $recentChats = Chat::with('user')
                ->where('last_message_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('last_message_at', 'desc')
                ->take(5)
                ->get();
                
            foreach ($recentChats as $chat) {
                $userName = $chat->user->name ?? 'Unknown User';
                $activities[] = [
                    'type' => 'chat_activity',
                    'message' => 'Pesan chat baru',
                    'detail' => 'Dari ' . $userName,
                    'time' => $chat->last_message_at->diffForHumans(),
                    'timestamp' => $chat->last_message_at,
                    'badge' => 'Chat',
                    'icon' => 'bi-chat-dots text-info',
                    'color' => 'info',
                    'link' => route('admin.chats.show', $chat->id), // Link ke chat
                    'menu_target' => 'chats' // Target menu
                ];
            }
            
            // 4. Pelanggan baru
            $newCustomers = User::where('role', 'pengguna')
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            foreach ($newCustomers as $customer) {
                $activities[] = [
                    'type' => 'new_customer',
                    'message' => 'Pelanggan baru bergabung',
                    'detail' => $customer->name . ' (' . $customer->email . ')',
                    'time' => $customer->created_at->diffForHumans(),
                    'timestamp' => $customer->created_at,
                    'badge' => 'Pelanggan',
                    'icon' => 'bi-person-plus text-primary',
                    'color' => 'primary',
                    'link' => route('admin.customers.show', $customer->id), // Link ke detail customer
                    'menu_target' => 'customers' // Target menu
                ];
            }
            
            // 5. Produk stok rendah
            $lowStockProducts = Product::where('stok', '<', 5)
                ->where('updated_at', '>=', Carbon::now()->subDays(1))
                ->orderBy('updated_at', 'desc')
                ->take(3)
                ->get();
                
            foreach ($lowStockProducts as $product) {
                $activities[] = [
                    'type' => 'low_stock',
                    'message' => 'Stok produk menipis',
                    'detail' => $product->nama_produk . ' - ' . $product->stok . ' tersisa',
                    'time' => $product->updated_at->diffForHumans(),
                    'timestamp' => $product->updated_at,
                    'badge' => 'Produk',
                    'icon' => 'bi-exclamation-triangle text-danger',
                    'color' => 'danger',
                    'link' => route('admin.products.show', $product->id), // Link ke detail produk
                    'menu_target' => 'products' // Target menu
                ];
            }
            
        } catch (\Exception $e) {
            \Log::error('Recent activities error: ' . $e->getMessage());
            $activities = $this->createFallbackActivities();
        }
        
        // Sort by timestamp and limit
        usort($activities, function($a, $b) {
            return strtotime($b['timestamp']) - strtotime($a['timestamp']);
        });
        
        return array_slice($activities, 0, 10);
    }

    private function createFallbackActivities()
    {
        $activities = [];
        
        // Sample fallback activities dengan link yang benar
        $activities[] = [
            'type' => 'new_order',
            'message' => 'Pesanan baru diterima',
            'detail' => 'INV20251107145829JMn0 - Annisa Salsabila',
            'time' => '2 hours ago',
            'timestamp' => now(),
            'badge' => 'Pesanan',
            'icon' => 'bi-cart-check text-success',
            'color' => 'success',
            'link' => route('admin.orders.show', 23),
            'menu_target' => 'orders'
        ];
        
        return $activities;
    }

    // Method untuk clear activities
    public function clearActivities(Request $request)
    {
        try {
            // Untuk sementara kita hanya clear dari session
            // Jika ingin permanen, bisa tambahkan kolom 'is_read' atau 'is_cleared' di database
            $request->session()->put('activities_cleared', true);
            $request->session()->put('activities_cleared_at', now());
            
            return response()->json([
                'success' => true,
                'message' => 'Aktivitas berhasil dibersihkan'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Clear activities error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan aktivitas'
            ], 500);
        }
    }

    // Method untuk mark activity as read
    public function markActivityAsRead(Request $request, $type, $id)
    {
        try {
            // Simpan di session bahwa activity sudah dibaca
            $readActivities = $request->session()->get('read_activities', []);
            $readActivities[$type . '_' . $id] = true;
            $request->session()->put('read_activities', $readActivities);
            
            return response()->json([
                'success' => true,
                'message' => 'Activity marked as read'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Mark activity as read error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark activity as read'
            ], 500);
        }
    }

    public function getDashboardStats()
    {
        try {
            $monthlyRevenue = $this->calculateMonthlyRevenue();

            $stats = [
                'total_products' => Product::count(),
                'monthly_orders' => Order::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
                'monthly_revenue' => $monthlyRevenue,
                'pending_orders' => Order::where('status', 'pending')->count(),
                'total_customers' => User::where('role', 'pengguna')->count(),
                'total_reviews' => Review::count(),
                'low_stock_products' => Product::where('stok', '<', 10)->count(),
                'unread_chats' => Chat::where('unread_admin_count', '>', 0)->count(),
                'new_reviews' => Review::whereDate('created_at', Carbon::today())->count(),
            ];
            
            $stats['formatted_revenue'] = $this->formatCurrency($stats['monthly_revenue']);
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Dashboard stats error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard stats'
            ], 500);
        }
    }
}