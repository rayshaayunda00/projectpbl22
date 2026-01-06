<?php

namespace App\Exports;

use App\Models\ManualExpense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PengeluaranExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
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
        $query = ManualExpense::query();
        
        if ($this->from) {
            $query->whereDate('created_at', '>=', $this->from);
        }
        
        if ($this->to) {
            $query->whereDate('created_at', '<=', $this->to);
        }
        
        $expenses = $query->orderBy('created_at', 'desc')->get();
        $data = collect();
        
        foreach ($expenses as $expense) {
            $data->push([
                'Tanggal' => $expense->created_at->format('d/m/Y H:i'),
                'Judul' => $expense->title,
                'Jumlah (Rp)' => $expense->amount,
                'Keterangan' => $expense->notes,
            ]);
        }
        
        // Total Row
        $total = $expenses->sum('amount');
        $data->push([]);
        $data->push(['', 'TOTAL:', $total]);
        
        return $data;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Judul',
            'Jumlah (Rp)',
            'Keterangan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['alignment' => ['wrapText' => true]],
            'D' => ['alignment' => ['wrapText' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 30,
            'C' => 20,
            'D' => 40,
        ];
    }
}