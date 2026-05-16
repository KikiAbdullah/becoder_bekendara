<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Invoice #{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page { margin: 20px; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #444;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 10px;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        table td {
            padding: 5px;
            vertical-align: top;
        }
        /* Header section */
        .header-table td {
            padding-bottom: 20px;
        }
        .app-brand {
            font-size: 24px;
            font-weight: bold;
            color: {{ $settings['primary_color'] ?? '#666cff' }};
            text-transform: uppercase;
        }
        .invoice-id {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
        }
        /* Info section */
        .info-table {
            margin-bottom: 30px;
        }
        .section-title {
            font-weight: bold;
            color: {{ $settings['secondary_color'] ?? '#666cff' }};
            border-bottom: 1px solid #eee;
            margin-bottom: 10px;
            padding-bottom: 5px;
            text-transform: uppercase;
            font-size: 11px;
        }
        /* Items table */
        .items-table {
            width: 100%;
            border: 1px solid #eee;
            border-radius: 5px;
        }
        .items-table thead {
            background: #f8f9fa;
        }
        .items-table th {
            border-bottom: 2px solid {{ $settings['primary_color'] ?? '#666cff' }};
            padding: 10px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        /* Calculation table */
        .calc-table {
            width: 300px;
            float: right;
            margin-top: 20px;
        }
        .calc-table td {
            padding: 5px 0;
        }
        .total-row {
            font-weight: bold;
            color: {{ $settings['primary_color'] ?? '#666cff' }};
            font-size: 14px;
            border-top: 2px solid #eee;
        }
        /* Footer/Signatures */
        .signature-container {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            display: inline-block;
        }
        .signature-space {
            height: 60px;
        }
        .signature-name {
            border-top: 1px solid #444;
            display: inline-block;
            width: 150px;
            font-weight: bold;
            padding-top: 5px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        /* Left border note color */
        .footer-note {
            margin-top: 40px; 
            border-left: 4px solid {{ $settings['primary_color'] ?? '#666cff' }}; 
            padding-left: 15px; 
            font-style: italic; 
            color: #666;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td>
                    @if(!empty($settings['rental_logo']))
                        <img src="{{ public_path('storage/settings/'.$settings['rental_logo']) }}" style="max-height: 50px; margin-bottom: 10px;">
                    @endif
                    <div class="app-brand">{{ $settings['rental_name'] ?? 'KUNCIKARYA RENT' }}</div>
                    <div>{{ $settings['rental_address'] ?? '-' }}</div>
                    <div>Phone: {{ $settings['rental_phone'] ?? '-' }} | Email: {{ $settings['rental_email'] ?? '-' }}</div>
                </td>
                <td class="text-right">
                    <div class="invoice-id">INVOICE #{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</div>
                    <div style="margin-top: 10px;">
                        <span style="color: #888;">Date Issued:</span> <b>{{ date('d F, Y') }}</b><br>
                        <span style="color: #888;">Status:</span> <b style="text-transform: uppercase;">{{ $item->payment_status == 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}</b>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Info Billing -->
        <table class="info-table">
            <tr>
                <td width="50%">
                    <div class="section-title">Invoice To:</div>
                    <div class="fw-bold" style="font-size: 14px;">{{ $item->customer->name }}</div>
                    <div>{{ $item->customer->address }}</div>
                    <div>{{ $item->customer->phone }}</div>
                </td>
                <td width="50%">
                    <div class="section-title">Rental Detail:</div>
                    <table style="font-size: 12px;">
                        <tr>
                            <td width="80">Unit:</td>
                            <td class="fw-bold">{{ $item->vehicle->brand }} {{ $item->vehicle->type }} ({{ $item->vehicle->plate_number }})</td>
                        </tr>
                        <tr>
                            <td>Periode:</td>
                            <td>{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td>Durasi:</td>
                            <td>{{ $item->start_date->diffInDays($item->end_date) ?: 1 }} Hari</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="50%">Description</th>
                    <th class="text-center" width="10%">Qty</th>
                    <th class="text-right" width="20%">Rate</th>
                    <th class="text-right" width="20%">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sewa Kendaraan: {{ $item->vehicle->brand }} {{ $item->vehicle->type }}</td>
                    <td class="text-center">{{ $item->start_date->diffInDays($item->end_date) ?: 1 }}</td>
                    <td class="text-right">Rp {{ number_format($item->vehicle->rental_price) }}</td>
                    <td class="text-right">Rp {{ number_format($item->price) }}</td>
                </tr>
                @if($item->penalty > 0)
                <tr>
                    <td>Biaya Tambahan / Denda ({{ $item->penalty_reason ?? '-' }})</td>
                    <td class="text-center">1</td>
                    <td class="text-right">Rp {{ number_format($item->penalty) }}</td>
                    <td class="text-right">Rp {{ number_format($item->penalty) }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <!-- Totals -->
        <table class="calc-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right fw-bold">Rp {{ number_format($item->price) }}</td>
            </tr>
            <tr>
                <td>Penalty / Addon:</td>
                <td class="text-right fw-bold">Rp {{ number_format($item->penalty) }}</td>
            </tr>
            <tr>
                <td style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Total Paid:</td>
                <td class="text-right fw-bold" style="border-bottom: 1px solid #eee; padding-bottom: 10px; color: #28a745;">Rp {{ number_format($item->total_paid) }}</td>
            </tr>
            <tr class="total-row">
                <td style="padding-top: 10px;">Balance Due:</td>
                <td class="text-right" style="padding-top: 10px; font-size: 16px;">Rp {{ number_format(($item->price + $item->penalty) - $item->total_paid) }}</td>
            </tr>
        </table>

        <div style="clear: both;"></div>

        <!-- Footer Note -->
        <div class="footer-note">
            {{ $settings['rental_footer_note'] ?? 'Terima kasih telah mempercayai layanan kami. Kami berharap dapat melayani Anda kembali.' }}
        </div>

        <!-- Signatures -->
        <div class="signature-container">
            <div class="signature-box">
                <p>Penyewa,</p>
                <div class="signature-space"></div>
                <div class="signature-name">{{ $item->customer->name }}</div>
            </div>
            <div class="signature-box" style="float: right;">
                <p>Hormat Kami,</p>
                <div class="signature-space"></div>
                <div class="signature-name">{{ $settings['rental_name'] ?? 'Administrator' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
