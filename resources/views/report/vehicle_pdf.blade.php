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
        .table td { padding: 10px; border: 1px solid #eee; }
        .table tr:nth-child(even) { background-color: #fcfcfc; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .status-pill { padding: 3px 8px; border-radius: 50px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .bg-available { background-color: #e8fadf; color: #71dd37; }
        .bg-rented { background-color: #e7e7ff; color: #696cff; }
        .bg-maintenance { background-color: #fff2e2; color: #ffab00; }
    </style>
</head>
<body>
    <div class="header">
        @if(!empty($settings['rental_logo']))
            <img src="{{ public_path('storage/settings/'.$settings['rental_logo']) }}" class="header-logo">
        @endif
        <div class="report-title">{{ strtoupper($title) }}</div>
        <div class="report-meta">
            {{ $settings['rental_name'] ?? 'KUNCIKARYA RENT' }} | Dicetak: {{ date('d M Y H:i') }}
        </div>
    </div>

    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Armada</th>
                    <th class="text-center">Total Sewa</th>
                    <th class="text-center">Maintenance</th>
                    <th class="text-end">Pendapatan Bruto</th>
                    <th class="text-end">Biaya Servis</th>
                    <th class="text-end">Laba Bersih</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicles as $key => $v)
                @php 
                    $revenue = $v->total_revenue ?? 0;
                    $cost = $v->total_cost ?? 0;
                @endphp
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <strong>{{ $v->plate_number }}</strong><br>
                        <small style="color: #777;">{{ $v->brand }} {{ $v->type }} ({{ $v->year }})</small>
                    </td>
                    <td class="text-center">{{ $v->bookings_count }} Kali</td>
                    <td class="text-center">{{ $v->maintenances_count }} Kali</td>
                    <td class="text-end text-success">Rp {{ number_format($revenue) }}</td>
                    <td class="text-end text-danger">Rp {{ number_format($cost) }}</td>
                    <td class="text-end"><strong>Rp {{ number_format($revenue - $cost) }}</strong></td>
                    <td class="text-center">
                        <span class="status-pill bg-{{ $v->status }}">
                            {{ $v->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>