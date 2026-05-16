@extends('layouts.header')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Periode Laporan</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                        <input type="text" name="date_range" class="form-control daterange-basic" 
                               value="{{ request('date_range', $start->format('d-m-Y') . ' - ' . $end->format('d-m-Y')) }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="ri-filter-3-line me-1"></i> Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" target="_blank" class="btn btn-label-danger w-100">
                        <i class="ri-file-pdf-line me-1"></i> Download PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-label-success border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase mb-1">Total Pendapatan</h6>
                    <h4 class="mb-0 fw-bold">Rp {{ number_format($total_revenue) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-label-danger border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase mb-1">Total Pengeluaran (Servis)</h6>
                    <h4 class="mb-0 fw-bold">Rp {{ number_format($total_expense) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary border-0">
                <div class="card-body text-center text-white">
                    <h6 class="text-uppercase mb-1 text-white">Laba Bersih</h6>
                    <h4 class="mb-0 fw-bold">Rp {{ number_format($profit) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="mb-0">Rincian Transaksi Keuangan</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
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
                        <td><span class="badge bg-label-success">Pendapatan Sewa</span></td>
                        <td>Sewa {{ $b->vehicle->brand }} - {{ $b->customer->name }}</td>
                        <td class="text-end text-success fw-bold">Rp {{ number_format($b->total_paid) }}</td>
                        <td class="text-end">-</td>
                    </tr>
                    @endforeach
                    @foreach($maintenances as $m)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-label-danger">Biaya Maintenance</span></td>
                        <td>{{ $m->title }} - {{ $m->vehicle->plate_number }}</td>
                        <td class="text-end">-</td>
                        <td class="text-end text-danger fw-bold">Rp {{ number_format($m->cost) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('customjs')
<script>
    $('.daterange-basic').daterangepicker({
        locale: { format: 'DD-MM-YYYY' }
    });
</script>
@endsection