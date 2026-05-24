<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRM Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }
        .meta-info {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
        }
        .stats-container {
            width: 100%;
            margin-bottom: 30px;
        }
        .stat-box {
            display: inline-block;
            width: 30%;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 5px;
            text-align: center;
        }
        .stat-title {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #0d6efd;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f4f7f6;
            font-weight: bold;
            font-size: 11px;
            color: #444;
        }
        .text-right {
            text-align: right;
        }
        .filters {
            background-color: #fcfcfc;
            padding: 10px;
            border: 1px dashed #ccc;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">CRM Solusiklik</div>
        <div class="report-title">Laporan Analitik & Penjualan</div>
    </div>

    <div class="meta-info">
        Dicetak pada: {{ $date }}<br>
        Oleh: {{ auth()->user()->name }} ({{ auth()->user()->division->name ?? 'Semua Divisi' }})
    </div>

    @if(!empty($filters['start_date']) || !empty($filters['division_id']))
    <div class="filters">
        <strong>Filter Laporan:</strong><br>
        @if(!empty($filters['start_date']))
            Tanggal: {{ $filters['start_date'] }} s/d {{ $filters['end_date'] ?? 'Sekarang' }}<br>
        @endif
        @if(!empty($filters['division_id']))
            Divisi: {{ \App\Models\Division::find($filters['division_id'])->name ?? 'Unknown' }}
        @endif
    </div>
    @endif

    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-title">Total Deals</div>
            <div class="stat-value">{{ number_format($stats['total_deals']) }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-title">Total Omzet</div>
            <div class="stat-value">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-title">Closing Rate</div>
            <div class="stat-value">{{ $stats['closing_rate'] }}%</div>
        </div>
    </div>

    <h3 style="margin-top: 40px; margin-bottom: 10px;">Daftar Client Deals Terakhir</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Client (Instansi)</th>
                <th>Pembelian Barang</th>
                <th>Sales</th>
                <th class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentDeals as $deal)
            <tr>
                <td>{{ $deal->tanggal_transaksi->format('Y-m-d') }}</td>
                <td>{{ $deal->lead->name }}<br><span style="color:#666; font-size:10px;">{{ $deal->lead->instansi }}</span></td>
                <td>{{ $deal->pembelian_barang }}</td>
                <td>{{ $deal->sales->name }}</td>
                <td class="text-right">{{ number_format($deal->nominal_omzet, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data pada periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
