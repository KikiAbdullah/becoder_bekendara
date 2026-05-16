@extends('layouts.header')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">{{ $title }}</h4>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" target="_blank" class="btn btn-danger">
            <i class="ri-file-pdf-line me-1"></i> Download PDF
        </a>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="mb-0">Performa & Status Armada</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Armada</th>
                        <th class="text-center">Total Sewa</th>
                        <th class="text-center">Jml Servis</th>
                        <th class="text-end">Pendapatan Bruto</th>
                        <th class="text-end">Biaya Perawatan</th>
                        <th class="text-end">Laba Unit</th>
                        <th class="text-center">Status Saat Ini</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicles as $v)
                    @php 
                        $revenue = $v->total_revenue ?? 0;
                        $cost = $v->total_cost ?? 0;
                        $profit = $revenue - $cost;
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $v->plate_number }}</div>
                            <small class="text-muted">{{ $v->brand }} {{ $v->type }}</small>
                        </td>
                        <td class="text-center">{{ $v->bookings_count }} Kali</td>
                        <td class="text-center">{{ $v->maintenances_count }} Kali</td>
                        <td class="text-end text-success">Rp {{ number_format($revenue) }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($cost) }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($profit) }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $v->status == 'available' ? 'success' : ($v->status == 'rented' ? 'primary' : 'warning') }}">
                                {{ strtoupper($v->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection