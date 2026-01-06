<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminCustomerController extends Controller
{
   public function index(Request $request)
{
    $query = User::where('role', 'pengguna')->withCount(['orders', 'reviews']);

    // Search
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // Filter status
    if ($request->has('status') && $request->status != '') {
        if ($request->status == 'active') {
            $query->where('is_active', true);
        } elseif ($request->status == 'inactive') {
            $query->where('is_active', false);
        }
    }

    // Filter has transactions
    if ($request->has('has_transactions') && $request->has_transactions == '1') {
        $query->has('orders');
    }

    // Ganti paginate(20) dengan paginate(10) untuk menampilkan pagination jika data > 10
    $customers = $query->latest()->paginate(10); // Ubah dari 20 ke 10

    // Get stats for the view
    $stats = $this->getStatsData();

    return view('admin.customers.index', compact('customers', 'stats'));
}

    public function show(User $customer)
    {
        if ($customer->role !== 'pengguna') {
            abort(404);
        }

        $customer->load(['orders' => function($query) {
            $query->latest()->limit(10);
        }, 'reviews' => function($query) {
            $query->with('product')->latest()->limit(10);
        }]);

        $stats = [
            'total_orders' => $customer->orders()->count(),
            'completed_orders' => $customer->orders()->where('status', 'selesai')->count(),
            'total_spent' => $customer->orders()->where('status', 'selesai')->sum('total') ?? 0,
            'total_reviews' => $customer->reviews()->count(),
            'avg_rating' => $customer->reviews()->avg('rating') ?? 0,
        ];

        return view('admin.customers.show', compact('customer', 'stats'));
    }

    public function toggleStatus(Request $request, User $customer)
    {
        if ($customer->role !== 'pengguna') {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan.'
            ], 404);
        }

        try {
            DB::beginTransaction();

            $newStatus = !$customer->is_active;
            $customer->update(['is_active' => $newStatus]);
            
            DB::commit();

            $customer->refresh();

            $status = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';
            
            return response()->json([
                'success' => true,
                'message' => "Akun customer berhasil {$status}.",
                'is_active' => $customer->is_active
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error toggling customer status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengubah status.'
            ], 500);
        }
    }

    // TAMBAHKAN METHOD INI
    // Di AdminCustomerController.php, ubah method toggleStatusForm:

public function toggleStatusForm(User $customer)
{
    if ($customer->role !== 'pengguna') {
        abort(404);
    }

    try {
        $customer->update(['is_active' => !$customer->is_active]);
        
        $status = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        // Redirect ke index dengan pesan sukses
        return redirect()->route('admin.customers.index')
            ->with('success', "Customer {$customer->name} berhasil {$status}.");

    } catch (\Exception $e) {
        \Log::error('Error toggling customer status form: ' . $e->getMessage());
        
        return redirect()->route('admin.customers.index')
            ->with('error', 'Terjadi kesalahan saat mengubah status.');
    }
}

    public function destroy(User $customer)
    {
        if ($customer->role !== 'pengguna') {
            abort(404);
        }

        $customerName = $customer->name;

        try {
            DB::transaction(function() use ($customer) {
                // Hapus data terkait
                if ($customer->orders()->exists()) {
                    $customer->orders()->delete();
                }
                
                if ($customer->reviews()->exists()) {
                    $customer->reviews()->delete();
                }
                
                $customer->delete();
            });

            return redirect()->route('admin.customers.index')
                ->with('success', "Customer {$customerName} berhasil dihapus.");

        } catch (\Exception $e) {
            \Log::error('Error deleting customer: ' . $e->getMessage());
            
            return redirect()->route('admin.customers.index')
                ->with('error', "Terjadi kesalahan saat menghapus customer {$customerName}.");
        }
    }

    public function getCustomerStats()
    {
        try {
            $stats = $this->getStatsData();
            
            \Log::info('Customer Stats API Response:', $stats);

            return response()->json($stats);
        } catch (\Exception $e) {
            \Log::error('Error getting customer stats: ' . $e->getMessage());
            
            return response()->json([
                'total_customers' => 0,
                'active_customers' => 0,
                'new_today' => 0,
                'with_transactions' => 0
            ], 500);
        }
    }

    private function getStatsData()
    {
        $today = Carbon::today();
        
        return [
            'total_customers' => User::where('role', 'pengguna')->count(),
            'active_customers' => User::where('role', 'pengguna')->where('is_active', true)->count(),
            'new_today' => User::where('role', 'pengguna')->whereDate('created_at', $today)->count(),
            'with_transactions' => User::where('role', 'pengguna')->has('orders')->count(),
        ];
    }
}