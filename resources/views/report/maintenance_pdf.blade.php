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
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th { background-color: #666cff; color: white; text-align: left; padding: 10px; border: 1px solid #5558e0; }
        .table td { padding: 10px; border-bottom: 1px solid #eee; }
        .table tr:nth-child(even) { background-color: #fcfcfc; }
        .text-end { text-align: right; }
        .total-row { background-color: #f0f1ff !important; font-weight: bold; }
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
        <table class="table">
            <thead>
                <tr>
                    <th width="100">Tanggal</th>
                    <th>Armada</th>
                    <th>Kegiatan / Sparepart</th>
                    <th width="100">Odometer</th>
                    <th class="text-end" width="120">Biaya</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @forelse($data as $m)
                @php $total += $m->cost; @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $m->vehicle->plate_number }}</strong><br>
                        <small style="color: #777;">{{ $m->vehicle->brand }}</small>
                    </td>
                    <td>{{ $m->title }}</td>
                    <td>{{ number_format($m->km_at_maintenance) }} KM</td>
                    <td class="text-end" style="color: #ff3e1d;">Rp {{ number_format($m->cost) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #999;">Tidak ada data maintenance pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
            @if($data->count() > 0)
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-end">TOTAL PENGELUARAN MAINTENANCE</td>
                    <td class="text-end" style="color: #ff3e1d;">Rp {{ number_format($total) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</body>
</html>