<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengeluaran - {{ date('d/m/Y') }}</title>
    <style>
        @page { margin: 20px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #dc3545; }
        .header p { margin: 5px 0; color: #7f8c8d; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: left; }
        .table td { border: 1px solid #dee2e6; padding: 8px; }
        .text-right { text-align: right; }
        .summary-box { margin-bottom: 20px; padding: 15px; border: 1px solid #dc3545; border-radius: 5px; background-color: #f8d7da; }
        .summary-title { font-weight: bold; margin-bottom: 10px; color: #721c24; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENGELUARAN</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($from)->format('d F Y') }} - {{ \Carbon\Carbon::parse($to)->format('d F Y') }}</p>
        <p>Dicetak: {{ now()->translatedFormat('l, d F Y H:i') }}</p>
    </div>

    <!-- Summary -->
    <div class="summary-box">
        <div class="summary-title">Total Pengeluaran</div>
        <div style="text-align: center;">
            <div style="font-size: 24px; font-weight: bold; color: #721c24;">
                Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </div>
            <div style="color: #856404;">
                {{ $manualExpenses->count() }} entri pengeluaran
            </div>
        </div>
    </div>

    <!-- Expenses List -->
    <table class="table">
        <thead>
            <tr>
                <th width="120">Tanggal</th>
                <th>Judul</th>
                <th width="120" class="text-right">Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($manualExpenses as $expense)
            <tr>
                <td>{{ $expense->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $expense->title }}</td>
                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                <td>{{ $expense->notes ?? '-' }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td colspan="2"><strong>TOTAL PENGELUARAN</strong></td>
                <td class="text-right" style="font-size: 14px;">
                    <strong>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</strong>
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 50px; padding-top: 20px; border-top: 1px solid #dee2e6; text-align: center; font-size: 10px; color: #6c757d;">
        Laporan ini dibuat secara otomatis oleh sistem.<br>
        Dicetak pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>