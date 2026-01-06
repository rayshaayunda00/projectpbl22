<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AdminController,
    AuthController,
    ProductController,
    CartController,
    OrderController,
    FrontProductController,
    UserController,
    CustomOrderController,
    SocialiteController,
    ChatController,
    LokasiController,
    BlogController,
    NotificationController,
    CheckoutController,
    PaymentController,
    Admin\LaporanKeuanganController,
    ReviewController,
    Admin\AdminChatController,
    Admin\AdminCustomerController,
    Admin\AdminReviewController,
    Admin\OrderController as AdminOrderController,
    Admin\AdminDashboardController,
    API\KeuanganChartController,
    Admin\FinancialController,
    ProfileController
    
};


// ==========================
// HALAMAN UTAMA
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', fn() => view('tentang'))->name('tentang');

// ==========================
// AUTENTIKASI
// ==========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    
    // Password Reset
    Route::get('/password/forgot', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
    
  
});

// Google OAuth (jangan dalam middleware apa pun)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// ==========================
// PUBLIC ROUTES (TIDAK BUTUH LOGIN)
// ==========================

// Produk (Frontend)
Route::get('/products', [FrontProductController::class, 'index'])->name('product.index');
Route::get('/produk/{id}', [FrontProductController::class, 'detail'])->name('product.detail');
Route::get('/product/popup/{id}', [FrontProductController::class, 'getPopupData'])->name('product.popup');
Route::get('/best-seller', [FrontProductController::class, 'bestSeller'])->name('product.best_seller');

// Lokasi & Blog
Route::get('/lokasi', [LokasiController::class, 'index'])->name('lokasi');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// API Product Data (Public)
Route::get('/api/products/{id}', [FrontProductController::class, 'getProductData']);
Route::get('/products/{id}/sizes', [FrontProductController::class, 'getProductSizes']);
Route::post('/api/products/multiple', [CartController::class, 'getMultipleProductsData']);

// Product Reviews (Public)
Route::get('/products/{id}/reviews', [FrontProductController::class, 'reviews'])->name('product.reviews');
Route::get('/review/{id}', [FrontProductController::class, 'reviewDetail'])->name('product.review.detail');

// ==========================
// ROUTES YANG MEMBUTUHKAN AUTH
// ==========================
Route::middleware('auth')->group(function () {
    
  // ==========================
// PROFIL USER
// ==========================
Route::prefix('profile')->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'profile'])->name('profile');
    Route::get('/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::post('/update', [UserController::class, 'update'])->name('profile.update');
    
    // Password
    Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [UserController::class, 'changePassword'])->name('password.change.post');
    
    // Orders
    Route::get('/orders', [UserController::class, 'orders'])->name('orders');
});


// Profile completion for Google users
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/complete', [ProfileController::class, 'showCompleteForm'])->name('profile.complete');
    Route::post('/profile/complete', [ProfileController::class, 'completeProfile'])->name('profile.complete.submit');
});

    // ==========================
    // PESANAN
    // ==========================
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [UserController::class, 'orderDetail'])->name('show');
        Route::put('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/review', [ReviewController::class, 'store'])->name('review');
    });

    // ==========================
    // ORDER TUNGGAL
    // ==========================
    Route::get('/order/{product}/beli', [OrderController::class, 'beli'])->name('order.beli');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

    // ==========================
    // CUSTOM ORDER
    // ==========================
    Route::get('/custom-order', [CustomOrderController::class, 'index'])->name('custom.order');
    Route::post('/custom-order', [CustomOrderController::class, 'store'])->name('custom.order.store');

    // ==========================
    // REVIEWS (USER)
    // ==========================
    Route::prefix('user/reviews')->name('user.reviews.')->group(function () {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::get('/create/{orderItem}', [ReviewController::class, 'create'])->name('create');
        Route::post('/store/{orderItem}', [ReviewController::class, 'store'])->name('store');
    });

    // ==========================
    // CHAT (CUSTOMER)
    // ==========================
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/start/{product_id}', [ChatController::class, 'startChat'])->name('start');
        Route::get('/room/{chat_id}', [ChatController::class, 'room'])->name('room');
        Route::post('/send', [ChatController::class, 'send'])->name('send');
        Route::get('/room', [ChatController::class, 'roomList'])->name('room.list');
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('unread-count');
    });

    // ==========================
    // NOTIFIKASI
    // ==========================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/{id}/redirect', [NotificationController::class, 'redirect'])->name('redirect');
        Route::post('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unreadCount');
        Route::get('/type/{type}', [NotificationController::class, 'getNotificationsByType'])->name('byType');
        Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
        Route::delete('/', [NotificationController::class, 'clearAll'])->name('clearAll');
        Route::post('/type/{type}/mark-read', [NotificationController::class, 'markTypeAsRead'])->name('markTypeAsRead');
        Route::delete('/type/{type}/clear', [NotificationController::class, 'clearType'])->name('clearType');
    });

    // ==========================
    // CART
    // ==========================
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'store'])->name('add');
        Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
        Route::post('/update-size/{id}', [CartController::class, 'updateSize'])->name('update-size');
        Route::delete('/remove/{id}', [CartController::class, 'destroy'])->name('remove');
        Route::post('/clear', [CartController::class, 'clearCart'])->name('clear');
        Route::get('/count', [CartController::class, 'getCartCount'])->name('count');
        Route::get('/summary', [CartController::class, 'getCartSummary'])->name('summary');
        Route::get('/check-stock', [CartController::class, 'checkStock'])->name('check-stock');
    });
// ==========================
// CHECKOUT
// ==========================
Route::prefix('checkout')->name('checkout.')->group(function () {
    // Single product checkout (index.blade.php)
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    
    // Multiple products checkout (multiple.blade.php)
    Route::get('/multiple', [CheckoutController::class, 'showMultiple'])->name('multiple'); // GET untuk halaman
    Route::post('/multiple/process', [CheckoutController::class, 'processMultiple'])->name('multiple.process'); // POST untuk proses dari cart
    
    // Store orders (for both single and multiple)
    Route::post('/store', [CheckoutController::class, 'store'])->name('store');
    Route::get('/success/{orderId}', [CheckoutController::class, 'success'])->name('success');
    
    // Other routes
    Route::post('/validate-coordinates', [CheckoutController::class, 'validateCoordinates'])->name('validate-coordinates');
});
    // ==========================
    // ADMIN ROUTES
    // ==========================
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // ==========================
        // DASHBOARD
        // ==========================
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [AdminDashboardController::class, 'getDashboardStats'])->name('dashboard.stats');
        Route::post('/dashboard/clear-activities', [AdminDashboardController::class, 'clearActivities'])->name('dashboard.clear-activities');
        Route::post('/dashboard/mark-activity-read/{type}/{id}', [AdminDashboardController::class, 'markActivityAsRead'])->name('dashboard.mark-activity-read');

        // ==========================
        // PRODUK
        // ==========================
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/manage', [ProductController::class, 'index'])->name('manage');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/store', [ProductController::class, 'store'])->name('store');
            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
            Route::get('/{id}', [ProductController::class, 'show'])->name('show');
            Route::delete('/photo/{id}', [ProductController::class, 'deletePhoto'])->name('photo.delete');
            Route::delete('/{id}/remove-size-guide', [ProductController::class, 'deleteSizeGuide'])->name('size-guide.delete');
        });

        // ==========================
        // PESANAN
        // ==========================
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [AdminOrderController::class, 'index'])->name('index');
            Route::get('/{id}', [AdminOrderController::class, 'show'])->name('show');
            Route::get('/custom/{id}', [AdminOrderController::class, 'showCustom'])->name('show-custom');
            
            // POST routes untuk aksi
            Route::post('/{id}/confirm', [AdminOrderController::class, 'confirm'])->name('confirm');
            Route::post('/{id}/ship', [AdminOrderController::class, 'ship'])->name('ship');
            Route::post('/{id}/complete', [AdminOrderController::class, 'complete'])->name('complete');
            Route::post('/{id}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel');
            Route::post('/{id}/update-custom', [AdminOrderController::class, 'updateCustom'])->name('update-custom');
            
            // Route untuk handle wrong method (fallback)
            Route::get('/{id}/confirm', [AdminOrderController::class, 'handleWrongMethod'])->name('confirm.get');
            Route::get('/{id}/ship', [AdminOrderController::class, 'handleWrongMethod'])->name('ship.get');
            Route::get('/{id}/complete', [AdminOrderController::class, 'handleWrongMethod'])->name('complete.get');
            Route::get('/{id}/cancel', [AdminOrderController::class, 'handleWrongMethod'])->name('cancel.get');
            Route::get('/{id}/update-custom', [AdminOrderController::class, 'handleWrongMethod'])->name('update-custom.get');
        });

        // ==========================
        // CUSTOM ORDERS (ADMIN)
        // ==========================
        Route::prefix('custom-orders')->name('custom.orders.')->group(function () {
            Route::get('/', [CustomOrderController::class, 'adminIndex'])->name('index');
            Route::get('/{id}', [CustomOrderController::class, 'adminShow'])->name('show');
            Route::put('/{id}/final-data', [CustomOrderController::class, 'updateFinalData'])->name('update.final');
            Route::put('/{id}/status', [CustomOrderController::class, 'updateStatus'])->name('update.status');
        });

 // Laporan Keuangan Routes
Route::prefix('laporan-keuangan')->name('laporan-keuangan.')->group(function () {
    // Dashboard utama
    Route::get('/', [LaporanKeuanganController::class, 'dashboard'])->name('dashboard');
    Route::get('/chart-data', [LaporanKeuanganController::class, 'chartData'])->name('chart-data');
    
    // Pendapatan
    Route::get('/pendapatan', [LaporanKeuanganController::class, 'pendapatan'])->name('pendapatan');
    Route::post('/pendapatan/store', [LaporanKeuanganController::class, 'storePendapatan'])->name('pendapatan.store');
    Route::delete('/pendapatan/{id}', [LaporanKeuanganController::class, 'destroyPendapatan'])->name('pendapatan.destroy');
    Route::get('/pendapatan/pdf', [LaporanKeuanganController::class, 'pendapatanPDF'])->name('pendapatan.pdf');
    Route::get('/pendapatan/excel', [LaporanKeuanganController::class, 'pendapatanExcel'])->name('pendapatan.excel');
    
    // Pengeluaran
    Route::get('/pengeluaran', [LaporanKeuanganController::class, 'pengeluaran'])->name('pengeluaran');
    Route::post('/pengeluaran/store', [LaporanKeuanganController::class, 'storePengeluaran'])->name('pengeluaran.store');
    Route::delete('/pengeluaran/{id}', [LaporanKeuanganController::class, 'destroyPengeluaran'])->name('pengeluaran.destroy');
    Route::get('/pengeluaran/pdf', [LaporanKeuanganController::class, 'pengeluaranPDF'])->name('pengeluaran.pdf');
    Route::get('/pengeluaran/excel', [LaporanKeuanganController::class, 'pengeluaranExcel'])->name('pengeluaran.excel');
});


        // ==========================
        // CUSTOMER MANAGEMENT
        // ==========================
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
            Route::get('/{customer}', [AdminCustomerController::class, 'show'])->name('show');
            Route::post('/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{customer}/toggle-status-form', [AdminCustomerController::class, 'toggleStatusForm'])->name('toggle-status-form');
            Route::delete('/{customer}', [AdminCustomerController::class, 'destroy'])->name('destroy');
            Route::get('/stats', [AdminCustomerController::class, 'getCustomerStats'])->name('stats');
        });

        // ==========================
        // REVIEWS MANAGEMENT
        // ==========================
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [AdminReviewController::class, 'index'])->name('index');
            Route::get('/{review}', [AdminReviewController::class, 'show'])->name('show');
            Route::delete('/{review}', [AdminReviewController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [AdminReviewController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/stats', [AdminReviewController::class, 'getReviewStats'])->name('stats');
        });

        // ==========================
        // CHAT MANAGEMENT
        // ==========================
        Route::prefix('chats')->name('chats.')->group(function () {
            Route::get('/', [AdminChatController::class, 'index'])->name('index');
            Route::get('/{chat}', [AdminChatController::class, 'show'])->name('show');
            Route::post('/{chat}/send', [AdminChatController::class, 'sendMessage'])->name('send');
            Route::post('/{chat}/resolve', [AdminChatController::class, 'markAsResolved'])->name('resolve');
            Route::post('/{chat}/unresolve', [AdminChatController::class, 'markAsUnresolved'])->name('unresolve');
            Route::delete('/messages/{message}', [AdminChatController::class, 'deleteMessage'])->name('delete-message');
            Route::get('/unread-count', [AdminChatController::class, 'getUnreadCount'])->name('unread-count');
            Route::post('/start-new', [AdminChatController::class, 'startNewChat'])->name('start-new');
            Route::get('/{chat}/messages', [AdminChatController::class, 'getChatMessages'])->name('get-messages');
            Route::post('/mark-all-read', [AdminChatController::class, 'markAllAsRead'])->name('mark-all-read');
        });

        // ==========================
        // API KEUANGAN
        // ==========================
        Route::prefix('keuangan')->group(function () {
            Route::get('/monthly-data', [KeuanganChartController::class, 'getMonthlyData']);
            Route::get('/today-summary', [KeuanganChartController::class, 'getTodaySummary']);
        });

    }); // End Admin Routes
});

// ==========================
// TESTING & DEBUG ROUTES
// ==========================
Route::prefix('debug')->group(function () {
    // Create Test User
    Route::get('/create-test-user', function() {
        $existingUser = \App\Models\User::where('role', 'pengguna')->first();
        
        if ($existingUser) {
            return "✅ User sudah ada: " . $existingUser->name . " (Role: " . $existingUser->role . ")";
        }

        $user = \App\Models\User::create([
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => bcrypt('password123'),
            'role' => 'pengguna',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        return "✅ User created: " . $user->name . " (Role: " . $user->role . ")";
    });

    // Check Users
    Route::get('/check-users', function() {
        $users = \App\Models\User::all();
        
        return response()->json([
            'total_users' => $users->count(),
            'users_by_role' => [
                'admin' => $users->where('role', 'admin')->count(),
                'pengguna' => $users->where('role', 'pengguna')->count(),
                'other' => $users->whereNotIn('role', ['admin', 'pengguna'])->count()
            ],
            'users_list' => $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'custom_notifications_count' => $user->customNotifications()->count(),
                    'unread_notifications_count' => $user->unread_notifications_count
                ];
            })
        ]);
    });

    // Debug Product Notification
    Route::get('/debug-notif-produk', function() {
        $user = \App\Models\User::where('role', 'pengguna')->first();
        
        if (!$user) {
            return "❌ No user found with role 'pengguna'! Please run /create-test-user first.";
        }

        \Log::info("🧪 STARTING PRODUCT NOTIFICATION DEBUG");
        \Log::info("👤 User: {$user->name} (ID: {$user->id}, Role: {$user->role})");

        $notification1 = \App\Models\Notification::create([
            'user_id' => $user->id,
            'type' => 'produk',
            'title' => 'Test Direct Notification',
            'message' => 'This is a direct test notification',
            'data' => json_encode(['product_id' => 999]),
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $totalNotifs = \App\Models\Notification::where('user_id', $user->id)->count();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ],
            'test1_direct' => $notification1 ? "SUCCESS - ID: {$notification1->id}" : "FAILED",
            'total_notifications' => $totalNotifs,
            'message' => 'Check storage/logs/laravel.log for detailed logs'
        ]);
    });

    // Test Order Status Notification
    Route::get('/test-notif-pesanan-status', function() {
        $user = \App\Models\User::where('role', 'pengguna')->first();
        
        if (!$user) {
            return "No user found! Create a user first with /create-test-user";
        }

        $statuses = ['dikemas', 'dikirim', 'selesai', 'dibatalkan'];
        $results = [];

        foreach ($statuses as $status) {
            $notification = \App\Services\NotificationService::createOrderNotification(
                $user->id,
                1,
                $status,
                'INV-TEST-001'
            );
            
            $results[$status] = $notification ? "SUCCESS - ID: {$notification->id}" : "FAILED";
        }

        return response()->json([
            'user' => $user->only(['id', 'name', 'email']),
            'notification_tests' => $results,
            'total_notifications' => \App\Models\Notification::where('user_id', $user->id)->count()
        ]);
    });

    // Debug Orders
    Route::get('/debug-orders', function() {
        $orders = App\Models\Order::with('orderItems')
            ->where('jenis_pesanan', 'custom')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json([
            'total_custom_orders' => $orders->count(),
            'orders' => $orders->map(function($order) {
                return [
                    'id' => $order->id,
                    'invoice' => $order->invoice,
                    'status' => $order->status,
                    'jenis_pesanan' => $order->jenis_pesanan,
                    'subtotal' => $order->subtotal,
                    'total' => $order->total,
                    'created_at' => $order->created_at,
                    'order_items_count' => $order->orderItems->count(),
                    'order_items' => $order->orderItems->map(function($item) {
                        return [
                            'id' => $item->id,
                            'qty' => $item->qty,
                            'harga' => $item->harga,
                            'subtotal' => $item->subtotal,
                            'jenis_produk' => $item->jenis_produk,
                            'deskripsi_custom' => $item->deskripsi_custom,
                            'created_at' => $item->created_at,
                            'updated_at' => $item->updated_at,
                        ];
                    })
                ];
            })
        ]);
    });
});






