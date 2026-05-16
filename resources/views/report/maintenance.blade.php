@extends('layouts.header')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Periode Maintenance</label>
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

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="mb-0">Log Perawatan Berkala</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Armada</th>
                        <th>Kegiatan / Sparepart</th>
                        <th>Odometer</th>
                        <th class="text-end">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @forelse($data as $m)
                    @php $total += $m->cost; @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($m->date)->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $m->vehicle->plate_number }}</div>
                            <small class="text-muted">{{ $m->vehicle->brand }}</small>
                        </td>
                        <td>{{ $m->title }}</td>
                        <td>{{ number_format($m->km_at_maintenance) }} KM</td>
                        <td class="text-end text-danger fw-bold">Rp {{ number_format($m->cost) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada data maintenance pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($data->count() > 0)
                <tfoot>
                    <tr class="table-light">
                        <th colspan="4" class="text-end">TOTAL PENGELUARAN MAINTENANCE</th>
                        <th class="text-end text-danger h5 mb-0">Rp {{ number_format($total) }}</th>
                    </tr>
                </tfoot>
                @endif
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