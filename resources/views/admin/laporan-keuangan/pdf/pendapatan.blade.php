<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan - {{ date('d/m/Y') }}</title>
    <style>
        @page { margin: 20px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #2c3e50; }
        .header p { margin: 5px 0; color: #7f8c8d; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 8px; text-align: left; }
        .table td { border: 1px solid #dee2e6; padding: 8px; }
        .table-total { width: 100%; border-collapse: collapse; }
        .table-total td { padding: 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-success { background-color: #d4edda !important; }
        .bg-danger { background-color: #f8d7da !important; }
        .bg-info { background-color: #d1ecf1 !important; }
        .summary-box { margin-bottom: 20px; padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; }
        .summary-title { font-weight: bold; margin-bottom: 10px; color: #495057; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENDAPATAN</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($from)->format('d F Y') }} - {{ \Carbon\Carbon::parse($to)->format('d F Y') }}</p>
        <p>Dicetak: {{ now()->translatedFormat('l, d F Y H:i') }}</p>
    </div>

    <!-- Summary -->
    <div class="summary-box bg-info">
        <div class="summary-title">Ringkasan</div>
        <table class="table-total">
            <tr>
                <td width="60%">Pendapatan dari Order:</td>
                <td class="text-right"><strong>Rp {{ number_format($totalOrders, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Pendapatan Manual:</td>
                <td class="text-right"><strong>Rp {{ number_format($totalManual, 0, ',', '.') }}</strong></td>
            </tr>
            <tr style="border-top: 2px solid #495057;">
                <td><strong>TOTAL PENDAPATAN:</strong></td>
                <td class="text-right"><strong style="font-size: 14px;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- Manual Incomes -->
    <h4 style="margin-top: 25px; color: #28a745;">Pendapatan Manual</h4>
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
            @foreach($manualIncomes as $income)
            <tr>
                <td>{{ $income->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $income->title }}</td>
                <td class="text-right">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                <td>{{ $income->notes ?? '-' }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #f8f9fa;">
                <td colspan="2"><strong>Subtotal Manual</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalManual, 0, ',', '.') }}</strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <!-- Orders -->
    <h4 style="margin-top: 25px; color: #007bff;">Pendapatan dari Order</h4>
    @if($orders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th width="120">Tanggal</th>
                <th>Invoice</th>
                <th width="120" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->updated_at->format('d/m/Y H:i') }}</td>
                <td>{{ $order->invoice }}</td>
                <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #f8f9fa;">
                <td colspan="2"><strong>Subtotal Order</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalOrders, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
    @else
    <p style="color: #6c757d; font-style: italic;">Tidak ada data order dalam periode ini.</p>
    @endif

    <!-- Grand Total -->
    <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border: 1px solid #dee2e6;">
        <table class="table-total" style="width: 300px; float: right;">
            <tr>
                <td><strong>GRAND TOTAL:</strong></td>
                <td class="text-right" style="font-size: 16px;">
                    <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>
        <div style="clear: both;"></div>
    </div>

    <div style="margin-top: 50px; padding-top: 20px; border-top: 1px solid #dee2e6; text-align: center; font-size: 10px; color: #6c757d;">
        Laporan ini dibuat secara otomatis oleh sistem.<br>
        Dicetak pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>