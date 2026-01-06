@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #8B0000 0%, #5a0000 100%);
        color: white;
        border-radius: 12px;
    }
    .content-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        height: 100%;
    }
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .maroon-text {
        color: #8B0000 !important;
    }
    .activity-item {
        border-left: 3px solid transparent;
        padding: 12px 15px;
        transition: all 0.3s ease;
        border-bottom: 1px solid #f8f9fa;
        cursor: pointer;
    }
    .activity-item:hover {
        border-left-color: #8B0000;
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    .activity-item:last-child {
        border-bottom: none;
    }
    .activity-item.read {
        opacity: 0.6;
        background-color: #f8f9fa;
    }
    .badge-maroon {
        background-color: #8B0000;
        color: white;
    }
    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }
    .pulse {
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    .empty-activities {
        padding: 3rem 1rem;
        text-align: center;
        color: #6c757d;
    }
    .activity-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .activity-link:hover {
        color: inherit;
    }
    .activity-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #dc3545;
        margin-left: 5px;
        animation: blink 2s infinite;
    }
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
</style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="welcome-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">Selamat Datang, {{ $user->name }}!</h3>
                        <p class="mb-0 opacity-75">Senang melihat Anda kembali di admin panel PICRAFT</p>
                        <small class="opacity-50">Terakhir login: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</small>
                    </div>
                    <div class="display-4 opacity-50">
                        <i class="bi bi-emoji-smile"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="content-card stat-card text-center">
                <div class="mb-3">
                    <i class="bi bi-box-seam display-4 maroon-text"></i>
                </div>
                <h5>Total Produk</h5>
                <h3 class="maroon-text" id="totalProducts">{{ $totalProducts }}</h3>
                <p class="text-muted">Item tersedia</p>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                        <span id="lowStockCount">{{ $stats['low_stock_products'] }}</span> produk stok rendah
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="content-card stat-card text-center">
                <div class="mb-3">
                    <i class="bi bi-cart-check display-4 text-success"></i>
                </div>
                <h5>Pesanan</h5>
                <h3 class="text-success" id="monthlyOrders">{{ $currentMonthOrders }}</h3>
                <p class="text-muted">Pesanan bulan ini</p>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="bi bi-clock-history text-warning me-1"></i>
                        <span id="pendingOrders">{{ $stats['pending_orders'] }}</span> menunggu konfirmasi
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="content-card stat-card text-center">
                <div class="mb-3">
                    <i class="bi bi-currency-dollar display-4 text-info"></i>
                </div>
                <h5>Pendapatan</h5>
                <h3 class="text-info" id="monthlyRevenue">{{ $formattedRevenue }}</h3>
                <p class="text-muted">Bulan ini</p>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="bi bi-graph-up-arrow text-success me-1"></i>
                        Dari {{ $currentMonthOrders }} pesanan
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="content-card stat-card text-center">
                <div class="mb-3">
                    <i class="bi bi-people display-4 text-primary"></i>
                </div>
                <h5>Pelanggan</h5>
                <h3 class="text-primary" id="totalCustomers">{{ $stats['total_customers'] }}</h3>
                <p class="text-muted">Total pelanggan</p>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="bi bi-chat-dots text-success me-1"></i>
                        <span id="unreadChats">{{ $stats['unread_chats'] }}</span> chat belum dibaca
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Activities -->
        <div class="col-12">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="maroon-text mb-0">
                        <i class="bi bi-activity me-2"></i>Aktivitas Terbaru
                        @if(count($recentActivities) > 0)
                        <span class="activity-indicator"></span>
                        @endif
                    </h5>
                    <div>
                        <span class="badge bg-maroon me-2">{{ count($recentActivities) }} aktivitas</span>
                        @if(count($recentActivities) > 0)
                        <button class="btn btn-sm btn-outline-danger me-2" onclick="clearAllActivities()" id="clearActivitiesBtn">
                            <i class="bi bi-trash"></i> Clear All
                        </button>
                        @endif
                        <button class="btn btn-sm btn-outline-maroon" onclick="refreshActivities()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>
                </div>
                
                <div id="activitiesList">
                    @if(count($recentActivities) > 0)
                        @foreach($recentActivities as $index => $activity)
                        <div class="activity-item" 
                             data-activity-type="{{ $activity['type'] }}" 
                             data-activity-id="{{ $index }}"
                             onclick="handleActivityClick(this, '{{ $activity['link'] }}', '{{ $activity['menu_target'] ?? '' }}')">
                            <div class="d-flex align-items-start">
                                <div class="activity-icon bg-light">
                                    <i class="{{ $activity['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="fw-medium">{{ $activity['message'] }}</span>
                                        <span class="badge badge-maroon">{{ $activity['badge'] }}</span>
                                    </div>
                                    <p class="mb-1 text-muted small">{{ $activity['detail'] }}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>{{ $activity['time'] }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="empty-activities">
                            <i class="bi bi-inbox display-4 mb-3"></i>
                            <h5>Tidak ada aktivitas terbaru</h5>
                            <p class="mb-0">Belum ada aktivitas yang tercatat dalam sistem</p>
                        </div>
                    @endif
                </div>
                
                @if(count($recentActivities) > 0)
                <div class="text-center mt-3">
                    <button class="btn btn-outline-maroon btn-sm" onclick="viewAllActivities()">
                        <i class="bi bi-list-ul me-1"></i> Lihat Semua Aktivitas
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Load dashboard stats
    function loadDashboardStats() {
        // Show loading state
        document.querySelectorAll('#totalProducts, #monthlyOrders, #monthlyRevenue').forEach(el => {
            el.classList.add('pulse');
        });

        fetch('{{ route("admin.dashboard.stats") }}')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const stats = data.stats;
                    
                    // Update main stats
                    document.getElementById('totalProducts').textContent = stats.total_products;
                    document.getElementById('monthlyOrders').textContent = stats.monthly_orders;
                    document.getElementById('monthlyRevenue').textContent = stats.formatted_revenue;
                    document.getElementById('totalCustomers').textContent = stats.total_customers;
                    document.getElementById('pendingOrders').textContent = stats.pending_orders;
                    document.getElementById('lowStockCount').textContent = stats.low_stock_products;
                    document.getElementById('unreadChats').textContent = stats.unread_chats;
                    
                    // Remove loading animation
                    document.querySelectorAll('.pulse').forEach(el => {
                        el.classList.remove('pulse');
                    });
                }
            })
            .catch(error => {
                console.error('Error loading dashboard stats:', error);
                document.querySelectorAll('.pulse').forEach(el => {
                    el.classList.remove('pulse');
                });
            });
    }

    // Refresh activities
    function refreshActivities() {
        const btn = event.target;
        const originalHtml = btn.innerHTML;
        
        btn.innerHTML = '<i class="bi bi-arrow-clockwise spin"></i> Loading...';
        btn.disabled = true;
        
        // Reload the page to get fresh activities
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    // Clear all activities
    function clearAllActivities() {
        if (!confirm('Apakah Anda yakin ingin menghapus semua aktivitas?')) {
            return;
        }

        const btn = document.getElementById('clearActivitiesBtn');
        const originalHtml = btn.innerHTML;
        
        btn.innerHTML = '<i class="bi bi-trash spin"></i> Clearing...';
        btn.disabled = true;

        // Kirim request ke server untuk clear activities
        fetch('{{ route("admin.dashboard.clear-activities") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI untuk menunjukkan tidak ada aktivitas
                document.getElementById('activitiesList').innerHTML = `
                    <div class="empty-activities">
                        <i class="bi bi-inbox display-4 mb-3"></i>
                        <h5>Tidak ada aktivitas terbaru</h5>
                        <p class="mb-0">Aktivitas telah dibersihkan</p>
                    </div>
                `;
                
                // Update counter
                document.querySelector('.badge.bg-maroon').textContent = '0 aktivitas';
                
                // Sembunyikan tombol clear
                btn.style.display = 'none';
                
                // Tampilkan pesan sukses
                showToast('success', 'Aktivitas berhasil dibersihkan');
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error clearing activities:', error);
            showToast('error', 'Gagal membersihkan aktivitas');
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }

    // Handle activity click
    function handleActivityClick(element, link, menuTarget) {
        // Tandai sebagai sudah dibaca
        element.classList.add('read');
        
        // Dapatkan data activity
        const activityType = element.getAttribute('data-activity-type');
        const activityId = element.getAttribute('data-activity-id');
        
        // Tandai sebagai read di backend (opsional)
        markActivityAsRead(activityType, activityId);
        
        // Navigate berdasarkan link atau menu target
        if (link && link !== '#') {
            window.location.href = link;
        } else if (menuTarget) {
            navigateToMenu(menuTarget);
        }
    }

    // Mark activity as read
    function markActivityAsRead(type, id) {
        // Kirim request ke server untuk menandai activity sebagai read
        fetch(`/admin/dashboard/mark-activity-read/${type}/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Activity marked as read');
            }
        })
        .catch(error => {
            console.error('Error marking activity as read:', error);
        });
    }

    // Navigate to specific menu
    function navigateToMenu(menuTarget) {
        const menuRoutes = {
            'orders': '{{ route("admin.orders.index") }}',
            'reviews': '{{ route("admin.reviews.index") }}',
            'chats': '{{ route("admin.chats.index") }}',
            'customers': '{{ route("admin.customers.index") }}',
            'products': '{{ route("admin.customers.index") }}'
        };
        
        if (menuRoutes[menuTarget]) {
            window.location.href = menuRoutes[menuTarget];
        }
    }

    // View all activities
    function viewAllActivities() {
        // Navigate ke halaman semua aktivitas atau refresh
        window.location.reload();
    }

    // Show toast notification
    function showToast(type, message) {
        // Buat elemen toast sederhana
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(toast);
        
        // Hapus toast setelah 3 detik
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 3000);
    }

    // Auto-refresh dashboard every 3 minutes
    function startAutoRefresh() {
        setInterval(() => {
            loadDashboardStats();
        }, 180000); // 3 minutes
    }

    // Initialize dashboard
    document.addEventListener('DOMContentLoaded', function() {
        loadDashboardStats();
        startAutoRefresh();
        
        // Add spinning animation
        const style = document.createElement('style');
        style.textContent = `
            .spin { animation: spin 1s linear infinite; }
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection