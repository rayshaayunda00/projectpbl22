<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PendapatanManual;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KeuanganChartController extends Controller
{
    public function getMonthlyData(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $data = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $start = Carbon::create($year, $month, 1)->startOfMonth();
            $end = Carbon::create($year, $month, 1)->endOfMonth();
            
            // Pendapatan Otomatis
            $pendapatanOtomatis = Order::selesai()
                ->whereBetween('effective_date', [$start, $end])
                ->sum('total');
            
            // Pendapatan Manual
            $pendapatanManual = PendapatanManual::whereBetween('tanggal', [$start, $end])
                ->sum('jumlah');
            
            // Total Pendapatan
            $totalPendapatan = $pendapatanOtomatis + $pendapatanManual;
            
            // Pengeluaran
            $totalPengeluaran = Pengeluaran::whereBetween('tanggal', [$start, $end])
                ->sum('jumlah');
            
            $data[] = [
                'month' => $start->format('M'),
                'pendapatan' => (float) $totalPendapatan,
                'pengeluaran' => (float) $totalPengeluaran,
                'laba' => (float) ($totalPendapatan - $totalPengeluaran)
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'year' => $year
        ]);
    }
    
    public function getTodaySummary()
    {
        $today = Carbon::today();
        
        // Pendapatan hari ini
        $pendapatanOtomatisHariIni = Order::selesai()
            ->whereDate('effective_date', $today)
            ->sum('total');
        
        $pendapatanManualHariIni = PendapatanManual::whereDate('tanggal', $today)
            ->sum('jumlah');
        
        $totalPendapatanHariIni = $pendapatanOtomatisHariIni + $pendapatanManualHariIni;
        
        // Pengeluaran hari ini
        $totalPengeluaranHariIni = Pengeluaran::whereDate('tanggal', $today)
            ->sum('jumlah');
        
        return response()->json([
            'success' => true,
            'data' => [
                'pendapatan' => $totalPendapatanHariIni,
                'pengeluaran' => $totalPengeluaranHariIni,
                'laba' => $totalPendapatanHariIni - $totalPengeluaranHariIni,
                'date' => $today->format('d M Y')
            ]
        ]);
    }
}