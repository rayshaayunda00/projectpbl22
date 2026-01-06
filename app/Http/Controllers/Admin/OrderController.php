<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');
        $jenis_pesanan = $request->get('jenis_pesanan');

        $orders = Order::with(['user', 'items', 'address'])
            ->when($status, function($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($jenis_pesanan, function($query) use ($jenis_pesanan) {
                return $query->where('jenis_pesanan', $jenis_pesanan);
            })
            ->when($search, function($query) use ($search) {
                return $query->where(function($q) use ($search) {
                    $q->where('invoice', 'LIKE', "%{$search}%")
                      ->orWhereHas('user', function($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('address', function($q) use ($search) {
                          $q->where('nama_penerima', 'LIKE', "%{$search}%");
                      });
                });
            })
            ->orderBy('checkout_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'dikemas' => Order::where('status', 'dikemas')->count(),
            'dikirim' => Order::where('status', 'dikirim')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'dibatalkan' => Order::where('status', 'dibatalkan')->count(),
            'custom' => Order::where('jenis_pesanan', 'custom')->count(),
            'regular' => Order::where('jenis_pesanan', 'regular')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats', 'status', 'search', 'jenis_pesanan'));
    }

    public function show($id)
    {
        $order = Order::with([
            'orderItems',
            'orderItems.product',
            'orderItems.product.photos',
            'user',
            'address'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function showCustom($id)
    {
        $order = Order::with([
            'orderItems',
            'user',
            'address'
        ])->findOrFail($id);

        if ($order->jenis_pesanan !== 'custom') {
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Pesanan ini bukan custom order.');
        }

        return view('admin.orders.show_custom', compact('order'));
    }

    public function confirm(Request $request, $id)
    {
        if (!$request->isMethod('POST')) {
            return redirect()->back()->with('error', 'Method tidak diizinkan.');
        }

        try {
            $order = DB::transaction(function() use ($id) {
                $order = Order::findOrFail($id);
                
                if ($order->status !== 'pending') {
                    throw new \Exception('Pesanan tidak dapat dikonfirmasi karena status bukan pending.');
                }

                $order->update([
                    'status' => 'dikemas'
                ]);

                try {
                    NotificationService::createOrderNotification(
                        $order->user_id,
                        $order->id,
                        'dikemas',
                        $order->invoice
                    );
                    Log::info("✅ NOTIFICATION - Order confirmed: {$order->invoice} for user: {$order->user_id}");
                } catch (\Exception $e) {
                    Log::error('❌ Error creating confirmation notification: ' . $e->getMessage());
                }

                return $order;
            });

            $successMessage = $order->jenis_pesanan === 'custom' 
                ? 'Pesanan custom berhasil dikonfirmasi dan siap dikemas.' 
                : 'Pesanan berhasil dikonfirmasi dan siap dikemas.';

            if ($order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('success', $successMessage);
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('success', $successMessage);
            }

        } catch (\Exception $e) {
            Log::error('Error confirming order: ' . $e->getMessage());
            
            $order = Order::find($id);
            if ($order && $order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('error', 'Gagal mengonfirmasi pesanan: ' . $e->getMessage());
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('error', 'Gagal mengonfirmasi pesanan: ' . $e->getMessage());
            }
        }
    }

    public function ship(Request $request, $id)
    {
        if (!$request->isMethod('POST')) {
            return redirect()->back()->with('error', 'Method tidak diizinkan.');
        }

        $request->validate([
            'no_resi' => 'required|string|max:100',
            'kurir' => 'required|string|max:50'
        ]);

        try {
            $order = DB::transaction(function() use ($id, $request) {
                $order = Order::findOrFail($id);
                
                if ($order->status !== 'dikemas') {
                    throw new \Exception('Pesanan tidak dapat dikirim karena status bukan dikemas.');
                }

                $order->update([
                    'status' => 'dikirim',
                    'no_resi' => $request->no_resi,
                    'kurir' => $request->kurir
                ]);

                try {
                    NotificationService::createOrderNotification(
                        $order->user_id,
                        $order->id,
                        'dikirim',
                        $order->invoice
                    );
                    Log::info("✅ NOTIFICATION - Order shipped: {$order->invoice} with resi: {$request->no_resi}");
                } catch (\Exception $e) {
                    Log::error('❌ Error creating shipping notification: ' . $e->getMessage());
                }

                return $order;
            });

            if ($order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('success', 'Pesanan custom berhasil dikirim.');
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('success', 'Pesanan berhasil dikirim.');
            }

        } catch (\Exception $e) {
            Log::error('Error shipping order: ' . $e->getMessage());
            
            $order = Order::find($id);
            if ($order && $order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('error', 'Gagal mengirim pesanan: ' . $e->getMessage());
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('error', 'Gagal mengirim pesanan: ' . $e->getMessage());
            }
        }
    }

    public function complete(Request $request, $id)
    {
        if (!$request->isMethod('POST')) {
            return redirect()->back()->with('error', 'Method tidak diizinkan.');
        }

        try {
            $order = DB::transaction(function() use ($id) {
                $order = Order::findOrFail($id);
                
                if ($order->status !== 'dikirim') {
                    throw new \Exception('Pesanan tidak dapat diselesaikan karena status bukan dikirim.');
                }

                $order->update([
                    'status' => 'selesai'
                ]);

                try {
                    NotificationService::createOrderNotification(
                        $order->user_id,
                        $order->id,
                        'selesai',
                        $order->invoice
                    );
                    Log::info("✅ NOTIFICATION - Order completed: {$order->invoice}");
                } catch (\Exception $e) {
                    Log::error('❌ Error creating completion notification: ' . $e->getMessage());
                }

                return $order;
            });

            if ($order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('success', 'Pesanan custom berhasil diselesaikan.');
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('success', 'Pesanan berhasil diselesaikan.');
            }

        } catch (\Exception $e) {
            Log::error('Error completing order: ' . $e->getMessage());
            
            $order = Order::find($id);
            if ($order && $order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('error', 'Gagal menyelesaikan pesanan: ' . $e->getMessage());
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('error', 'Gagal menyelesaikan pesanan: ' . $e->getMessage());
            }
        }
    }

    public function cancel(Request $request, $id)
    {
        if (!$request->isMethod('POST')) {
            return redirect()->back()->with('error', 'Method tidak diizinkan.');
        }

        try {
            $order = DB::transaction(function() use ($id) {
                $order = Order::findOrFail($id);
                
                if (!in_array($order->status, ['pending', 'dikemas'])) {
                    throw new \Exception('Pesanan tidak dapat dibatalkan.');
                }

                $order->update([
                    'status' => 'dibatalkan'
                ]);

                try {
                    NotificationService::createOrderNotification(
                        $order->user_id,
                        $order->id,
                        'dibatalkan',
                        $order->invoice
                    );
                    Log::info("✅ NOTIFICATION - Order cancelled: {$order->invoice}");
                } catch (\Exception $e) {
                    Log::error('❌ Error creating cancellation notification: ' . $e->getMessage());
                }

                return $order;
            });

            if ($order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('success', 'Pesanan custom berhasil dibatalkan.');
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('success', 'Pesanan berhasil dibatalkan.');
            }

        } catch (\Exception $e) {
            Log::error('Error cancelling order: ' . $e->getMessage());
            
            $order = Order::find($id);
            if ($order && $order->jenis_pesanan === 'custom') {
                return redirect()->route('admin.orders.show-custom', $id)
                    ->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
            } else {
                return redirect()->route('admin.orders.show', $id)
                    ->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
            }
        }
    }

    // ✅ PERBAIKAN METHOD UPDATE CUSTOM ORDER - DENGAN QTY MENUNGGU KONFIRMASI
  
// Di Admin OrderController - PERBAIKAN method updateCustom
// Di Admin OrderController - method updateCustom
// Di Admin OrderController - method updateCustom
public function updateCustom(Request $request, $id)
{
    if (!$request->isMethod('POST')) {
        return redirect()->back()->with('error', 'Method tidak diizinkan.');
    }

    Log::info('=== UPDATE CUSTOM ORDER START ===');
    Log::info('Request Data:', $request->all());

    $request->validate([
        'qty' => 'required|integer|min:1',
        'harga_per_produk_raw' => 'required|integer|min:1',
        'ongkir_raw' => 'required|integer|min:0',
        'payment_method' => 'required|in:cod,transfer,qris',
        'catatan_admin' => 'nullable|string|max:500',
    ]);

    try {
        $order = DB::transaction(function() use ($id, $request) {
            $order = Order::with(['orderItems'])->findOrFail($id);

            Log::info('Order Before Update:', [
                'order_id' => $order->id,
                'status' => $order->status,
                'current_qty' => $order->orderItems->first()->qty ?? 'null',
                'current_quantity' => $order->orderItems->first()->quantity ?? 'null'
            ]);

            if ($order->jenis_pesanan !== 'custom') {
                throw new \Exception('Hanya bisa mengupdate custom order.');
            }

            if ($order->status !== 'pending') {
                throw new \Exception('Custom order sudah diproses sebelumnya.');
            }

            $qty = $request->qty;
            $hargaPerProduk = $request->harga_per_produk_raw;
            $ongkir = $request->ongkir_raw;
            $subtotal = $hargaPerProduk * $qty;
            $total = $subtotal + $ongkir;

            // Update order
            $order->update([
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'status_pembayaran' => 'pending',
                'catatan_admin' => $request->catatan_admin,
                'status' => 'dikemas',
                'confirmed_at' => now(),
            ]);

            // PERBAIKAN: Update semua order items - PASTIKAN KEDUA FIELD TERUPDATE
            foreach ($order->orderItems as $orderItem) {
                // Log sebelum update
                Log::info('Before Update Order Item:', [
                    'item_id' => $orderItem->id,
                    'old_qty' => $orderItem->qty,
                    'old_quantity' => $orderItem->quantity
                ]);

                $orderItem->update([
                    'qty' => $qty,           // Field 1 - PASTIKAN INI TERUPDATE
                    'quantity' => $qty,      // Field 2 - PASTIKAN INI TERUPDATE
                    'harga' => $hargaPerProduk,
                    'subtotal' => $subtotal,
                ]);

                // Refresh item untuk memastikan data terupdate
                $orderItem->refresh();

                // Log setelah update
                Log::info('After Update Order Item:', [
                    'item_id' => $orderItem->id,
                    'new_qty' => $orderItem->qty,
                    'new_quantity' => $orderItem->quantity,
                    'new_harga' => $orderItem->harga,
                    'new_subtotal' => $orderItem->subtotal
                ]);
            }

            // Refresh data order
            $order->refresh();
            $order->load('orderItems');

            Log::info('Order After Update:', [
                'order_subtotal' => $order->subtotal,
                'order_total' => $order->total,
                'first_item_qty' => $order->orderItems->first()->qty ?? 'null',
                'first_item_quantity' => $order->orderItems->first()->quantity ?? 'null'
            ]);

            // NOTIFIKASI
            try {
                NotificationService::createOrderNotification(
                    $order->user_id,
                    $order->order_id,
                    'dikemas',
                    $order->invoice
                );
            } catch (\Exception $e) {
                Log::error('Error creating notification: ' . $e->getMessage());
            }

            return $order;
        });

        Log::info('=== UPDATE CUSTOM ORDER SUCCESS ===');

        return redirect()->route('admin.orders.show-custom', $id)
            ->with('success', 'Data custom order berhasil diupdate dan pesanan diselesaikan.');

    } catch (\Exception $e) {
        Log::error('=== UPDATE CUSTOM ORDER FAILED ===');
        Log::error('Error: ' . $e->getMessage());

        return redirect()->route('admin.orders.show-custom', $id)
            ->with('error', 'Gagal mengupdate custom order: ' . $e->getMessage());
    }
}

    public function updateStatus(Request $request, $id)
    {
        if (!$request->isMethod('POST')) {
            return redirect()->back()->with('error', 'Method tidak diizinkan.');
        }

        $request->validate([
            'status' => 'required|in:pending,dikemas,dikirim,selesai,dibatalkan'
        ]);

        try {
            $order = DB::transaction(function() use ($id, $request) {
                $order = Order::findOrFail($id);
                $oldStatus = $order->status;
                
                $order->update([
                    'status' => $request->status
                ]);

                if ($oldStatus !== $request->status) {
                    try {
                        NotificationService::createOrderNotification(
                            $order->user_id,
                            $order->id,
                            $request->status,
                            $order->invoice
                        );
                        Log::info("✅ NOTIFICATION - Order status changed: {$order->invoice} from {$oldStatus} to {$request->status}");
                    } catch (\Exception $e) {
                        Log::error('❌ Error creating status change notification: ' . $e->getMessage());
                    }
                }

                return $order;
            });

            return redirect()->route('admin.orders.show', $id)
                ->with('success', "Status pesanan berhasil diubah menjadi {$request->status}.");

        } catch (\Exception $e) {
            Log::error('Error updating order status: ' . $e->getMessage());
            return redirect()->route('admin.orders.show', $id)
                ->with('error', 'Gagal mengubah status pesanan: ' . $e->getMessage());
        }
    }

    public function handleWrongMethod()
    {
        return redirect()->route('admin.orders.index')
            ->with('error', 'Method tidak diizinkan. Silakan gunakan form yang tersedia.');
    }
}