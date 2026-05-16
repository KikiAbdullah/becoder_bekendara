<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; margin: 0; padding: 0; font-size: 11px; }
        .header { background-color: #666cff; color: white; padding: 30px; }
        .header-logo { float: right; max-height: 50px; }
        .report-title { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
        .report-meta { opacity: 0.9; }
        
        .container { padding: 30px; }
        .summary-boxes { margin-bottom: 30px; overflow: hidden; }
        .box { float: left; width: 31%; margin-right: 2%; background-color: #f8f9fa; padding: 15px; border-left: 4px solid #666cff; }
        .box-last { margin-right: 0; border-left-color: #71dd37; }
        .box-label { font-size: 9px; text-transform: uppercase; color: #777; margin-bottom: 5px; }
        .box-value { font-size: 16px; font-weight: bold; }
        
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { background-color: #666cff; color: white; text-align: left; padding: 10px; }
        .table td { padding: 10px; border-bottom: 1px solid #eee; }
        .table tr:nth-child(even) { background-color: #fcfcfc; }
        .text-end { text-align: right; }
        .badge { padding: 3px 7px; border-radius: 4px; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @if(!empty($settings['rental_logo']))
            <img src="{{ public_path('storage/settings/'.$settings['rental_logo']) }}" class="header-logo">
        @endif
        <div class="report-title">{{ strtoupper($title) }}</div>
        <div class="report-meta">
            {{ $settings['rental_name'] ?? 'KUNCIKARYA RENT' }} | Periode: {{ $start->format('d/m/Y') }} - {{ $end->format('d/m/Y') }}
        </div>
    </div>

    <div class="container">
        <div class="summary-boxes">
            <div class="box">
                <div class="box-label">Total Pendapatan</div>
                <div class="box-value">Rp {{ number_format($total_revenue) }}</div>
            </div>
            <div class="box">
                <div class="box-label">Total Pengeluaran</div>
                <div class="box-value">Rp {{ number_format($total_expense) }}</div>
            </div>
            <div class="box box-last" style="background-color: #e8fadf;">
                <div class="box-label" style="color: #155724;">Laba Bersih</div>
                <div class="box-value" style="color: #71dd37;">Rp {{ number_format($profit) }}</div>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Tgl Transaksi</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-end">Debet (Masuk)</th>
                    <th class="text-end">Kredit (Keluar)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td>{{ $b->created_at->format('d/m/Y') }}</td>
                    <td><span style="color: #71dd37;">Pendapatan Sewa</span></td>
                    <td>Sewa {{ $b->vehicle->brand }} - {{ $b->customer->name }}</td>
                    <td class="text-end">Rp {{ number_format($b->total_paid) }}</td>
                    <td class="text-end">-</td>
                </tr>
                @endforeach
                @foreach($maintenances as $m)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y') }}</td>
                    <td><span style="color: #ff3e1d;">Biaya Maintenance</span></td>
                    <td>{{ $m->title }} - {{ $m->vehicle->plate_number }}</td>
                    <td class="text-end">-</td>
                    <td class="text-end">Rp {{ number_format($m->cost) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>