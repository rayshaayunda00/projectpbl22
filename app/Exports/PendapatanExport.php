<?php

namespace App\Exports;

use App\Models\ManualIncome;
use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PendapatanExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $from;
    protected $to;

    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $data = collect();
        
        // Manual Incomes
        $manualQuery = ManualIncome::query();
        if ($this->from) {
            $manualQuery->whereDate('created_at', '>=', $this->from);
        }
        if ($this->to) {
            $manualQuery->whereDate('created_at', '<=', $this->to);
        }
        $manualIncomes = $manualQuery->get();
        
        foreach ($manualIncomes as $income) {
            $data->push([
                'Tanggal' => $income->created_at->format('d/m/Y H:i'),
                'Jenis' => 'Manual',
                'Judul' => $income->title,
                'Jumlah' => $income->amount,
                'Keterangan' => $income->notes,
            ]);
        }
        
        // Orders
        $orderQuery = Order::keuanganSelesai();
        if ($this->from) {
            $orderQuery->whereDate('updated_at', '>=', $this->from);
        }
        if ($this->to) {
            $orderQuery->whereDate('updated_at', '<=', $this->to);
        }
        $orders = $orderQuery->get();
        
        foreach ($orders as $order) {
            $data->push([
                'Tanggal' => $order->updated_at->format('d/m/Y H:i'),
                'Jenis' => 'Order',
                'Judul' => $order->invoice,
                'Jumlah' => $order->total,
                'Keterangan' => 'Order selesai',
            ]);
        }
        
        // Total Row
        $totalManual = $manualIncomes->sum('amount');
        $totalOrders = $orders->sum('total');
        $grandTotal = $totalManual + $totalOrders;
        
        $data->push([]);
        $data->push(['', '', 'Total Manual:', $totalManual]);
        $data->push(['', '', 'Total Order:', $totalOrders]);
        $data->push(['', '', 'GRAND TOTAL:', $grandTotal]);
        
        return $data;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Jenis',
            'Judul/Invoice',
            'Jumlah (Rp)',
            'Keterangan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['alignment' => ['wrapText' => true]],
            'E' => ['alignment' => ['wrapText' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 15,
            'C' => 30,
            'D' => 20,
            'E' => 40,
        ];
    }
}