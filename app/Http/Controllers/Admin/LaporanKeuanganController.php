<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ManualIncome;
use App\Models\ManualExpense;
use Carbon\Carbon;
use PDF;
use App\Exports\PendapatanExport;
use App\Exports\PengeluaranExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class LaporanKeuanganController extends Controller
{
    // =====================
    // DASHBOARD
    // =====================
    public function dashboard()
    {
        $now = Carbon::now();

        // Statistik hari ini
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        
        $todayOrderIncome = Order::keuanganSelesai()
            ->whereBetween('updated_at', [$todayStart, $todayEnd])
            ->sum('total');
        
        $todayManualIncome = ManualIncome::whereBetween('created_at', [$todayStart, $todayEnd])
            ->sum('amount');
        
        $todayExpenses = ManualExpense::whereBetween('created_at', [$todayStart, $todayEnd])
            ->sum('amount');

        // Statistik bulan ini
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        
        $monthOrderIncome = Order::keuanganSelesai()
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->sum('total');
        
        $monthManualIncome = ManualIncome::whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');
        
        $monthExpenses = ManualExpense::whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');

        // Total keseluruhan
        $totalOrderIncome = Order::keuanganSelesai()->sum('total');
        $totalManualIncome = ManualIncome::sum('amount');
        $totalExpenses = ManualExpense::sum('amount');

        return view('admin.laporan-keuangan.dashboard', [
            // Hari ini
            'todayOrderIncome' => $todayOrderIncome,
            'todayManualIncome' => $todayManualIncome,
            'todayTotalIncome' => $todayOrderIncome + $todayManualIncome,
            'todayExpenses' => $todayExpenses,
            'todayNet' => ($todayOrderIncome + $todayManualIncome) - $todayExpenses,
            
            // Bulan ini
            'monthOrderIncome' => $monthOrderIncome,
            'monthManualIncome' => $monthManualIncome,
            'monthTotalIncome' => $monthOrderIncome + $monthManualIncome,
            'monthExpenses' => $monthExpenses,
            'monthNet' => ($monthOrderIncome + $monthManualIncome) - $monthExpenses,
            
            // Total
            'totalOrderIncome' => $totalOrderIncome,
            'totalManualIncome' => $totalManualIncome,
            'totalIncome' => $totalOrderIncome + $totalManualIncome,
            'totalExpenses' => $totalExpenses,
            'totalNet' => ($totalOrderIncome + $totalManualIncome) - $totalExpenses,
        ]);
    }

    // =====================
    // CHART DATA
    // =====================
    public function chartData()
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->translatedFormat('M Y');

            $income = 
                Order::keuanganSelesai()
                    ->whereMonth('updated_at', $month->month)
                    ->whereYear('updated_at', $month->year)
                    ->sum('total')
                +
                ManualIncome::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('amount');

            $expense = ManualExpense::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('amount');

            $incomeData[] = $income;
            $expenseData[] = $expense;
        }

        return response()->json([
            "labels" => $labels,
            "income" => $incomeData,
            "expenses" => $expenseData
        ]);
    }

    // =====================
    // PENDAPATAN
    // =====================
    public function pendapatan(Request $request)
{
    $query = ManualIncome::query();
    
    if ($request->filled('from')) {
        $query->whereDate('created_at', '>=', $request->from);
    }
    
    if ($request->filled('to')) {
        $query->whereDate('created_at', '<=', $request->to);
    }
    
    // Filter orders selesai
    $orderQuery = Order::keuanganSelesai();
    if ($request->filled('from')) {
        $orderQuery->whereDate('updated_at', '>=', $request->from);
    }
    if ($request->filled('to')) {
        $orderQuery->whereDate('updated_at', '<=', $request->to);
    }
    
    $orders = $orderQuery->get();
    
    // Ganti paginate(20) dengan paginate(10) untuk menampilkan pagination jika data > 10
    $manualIncomes = $query->orderBy('created_at', 'desc')->paginate(10); // Ubah dari 20 ke 10
    
    $totalManual = $manualIncomes->sum('amount');
    $totalOrders = $orders->sum('total');
    $grandTotal = $totalManual + $totalOrders;

    return view('admin.laporan-keuangan.pendapatan', [
        'manualIncomes' => $manualIncomes,
        'orders' => $orders,
        'totalManual' => $totalManual,
        'totalOrders' => $totalOrders,
        'grandTotal' => $grandTotal,
        'from' => $request->from,
        'to' => $request->to,
    ]);
}

    public function storePendapatan(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'occurred_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        ManualIncome::create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'occurred_at' => $validated['occurred_at'] ?? now(),
            'notes' => $validated['notes'] ?? '',
        ]);

        return redirect()->route('admin.laporan-keuangan.pendapatan')
            ->with('success', 'Pendapatan manual berhasil ditambahkan.');
    }

    public function destroyPendapatan($id)
    {
        $income = ManualIncome::findOrFail($id);
        $income->delete();

        return redirect()->route('admin.laporan-keuangan.pendapatan')
            ->with('success', 'Pendapatan manual berhasil dihapus.');
    }

    public function pendapatanPDF(Request $request)
    {
        $query = ManualIncome::query();
        
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        
        $orderQuery = Order::keuanganSelesai();
        if ($request->filled('from')) {
            $orderQuery->whereDate('updated_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $orderQuery->whereDate('updated_at', '<=', $request->to);
        }
        
        $manualIncomes = $query->orderBy('created_at', 'desc')->get();
        $orders = $orderQuery->get();
        
        $totalManual = $manualIncomes->sum('amount');
        $totalOrders = $orders->sum('total');
        $grandTotal = $totalManual + $totalOrders;

        $from = $request->from ?? Carbon::now()->subMonth()->format('Y-m-d');
        $to = $request->to ?? Carbon::now()->format('Y-m-d');

        $pdf = PDF::loadView('admin.laporan-keuangan.pdf.pendapatan', [
            'manualIncomes' => $manualIncomes,
            'orders' => $orders,
            'totalManual' => $totalManual,
            'totalOrders' => $totalOrders,
            'grandTotal' => $grandTotal,
            'from' => $from,
            'to' => $to,
        ]);

        return $pdf->download('laporan-pendapatan-' . date('Y-m-d') . '.pdf');
    }

    public function pendapatanExcel(Request $request)
    {
        return Excel::download(new PendapatanExport($request->from, $request->to), 'laporan-pendapatan-' . date('Y-m-d') . '.xlsx');
    }

    // =====================
    // PENGELUARAN
    // =====================
    public function pengeluaran(Request $request)
{
    $query = ManualExpense::query();
    
    if ($request->filled('from')) {
        $query->whereDate('created_at', '>=', $request->from);
    }
    
    if ($request->filled('to')) {
        $query->whereDate('created_at', '<=', $request->to);
    }
    
    // Ganti paginate(20) dengan paginate(10) untuk menampilkan pagination jika data > 10
    $manualExpenses = $query->orderBy('created_at', 'desc')->paginate(10); // Ubah dari 20 ke 10
    
    $totalExpenses = $manualExpenses->sum('amount');

    return view('admin.laporan-keuangan.pengeluaran', [
        'manualExpenses' => $manualExpenses,
        'totalExpenses' => $totalExpenses,
        'from' => $request->from,
        'to' => $request->to,
    ]);
}

    public function storePengeluaran(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'occurred_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        ManualExpense::create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'occurred_at' => $validated['occurred_at'] ?? now(),
            'notes' => $validated['notes'] ?? '',
        ]);

        return redirect()->route('admin.laporan-keuangan.pengeluaran')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function destroyPengeluaran($id)
    {
        $expense = ManualExpense::findOrFail($id);
        $expense->delete();

        return redirect()->route('admin.laporan-keuangan.pengeluaran')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    public function pengeluaranPDF(Request $request)
    {
        $query = ManualExpense::query();
        
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        
        $manualExpenses = $query->orderBy('created_at', 'desc')->get();
        $totalExpenses = $manualExpenses->sum('amount');

        $from = $request->from ?? Carbon::now()->subMonth()->format('Y-m-d');
        $to = $request->to ?? Carbon::now()->format('Y-m-d');

        $pdf = PDF::loadView('admin.laporan-keuangan.pdf.pengeluaran', [
            'manualExpenses' => $manualExpenses,
            'totalExpenses' => $totalExpenses,
            'from' => $from,
            'to' => $to,
        ]);

        return $pdf->download('laporan-pengeluaran-' . date('Y-m-d') . '.pdf');
    }

    public function pengeluaranExcel(Request $request)
    {
        return Excel::download(new PengeluaranExport($request->from, $request->to), 'laporan-pengeluaran-' . date('Y-m-d') . '.xlsx');
    }
}