<div class="modal-body p-0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <!-- Header Hero Section -->
    <div class="bg-label-primary p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="d-flex align-items-center mb-2">
                    <div class="avatar avatar-xl me-3">
                        <div class="avatar-initial bg-primary rounded-3">
                            <i class="ri-calendar-check-line ri-48px text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-primary">#TRX-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</h4>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge bg-primary">{{ $item->customer->name }}</span>
                            <span class="badge bg-white text-primary border border-primary">{{ $item->vehicle->plate_number }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <h3 class="mb-0 fw-bold text-primary">Rp {{ number_format($item->price) }}</h3>
                @php 
                    $days = \Carbon\Carbon::parse($item->start_date)->diffInDays($item->end_date) ?: 1;
                @endphp
                <small class="text-muted">Total Sewa ({{ $days }} Hari)</small>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-0 border-bottom text-center">
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Total Tagihan</small>
            <h5 class="mb-0 fw-bold">Rp {{ number_format($item->price) }}</h5>
        </div>
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Sudah Dibayar</small>
            <h5 class="mb-0 fw-bold text-success">Rp {{ number_format($item->total_paid) }}</h5>
        </div>
        <div class="col-4 p-3">
            <small class="text-muted d-block mb-1 text-uppercase">Sisa Tagihan</small>
            <h5 class="mb-0 fw-bold {{ ($item->price - $item->total_paid) > 0 ? 'text-danger' : 'text-success' }}">
                Rp {{ number_format($item->price - $item->total_paid) }}
            </h5>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-0">
        <!-- Sidebar Info -->
        <div class="col-md-4 border-end p-4">
            <div class="mb-4">
                <h6 class="text-uppercase fw-bold mb-3 small text-muted">Status Transaksi</h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between">
                        <span>Status Sewa</span>
                        <span class="badge bg-{{ $item->status == 'completed' ? 'success' : ($item->status == 'active' ? 'primary' : 'warning') }}">
                            {{ strtoupper($item->status) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Pembayaran</span>
                        <span class="badge bg-label-{{ $item->payment_status == 'paid' ? 'success' : 'danger' }}">
                            {{ strtoupper($item->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="text-uppercase fw-bold mb-3 small text-muted">Detail Waktu</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Mulai</span>
                        <span class="fw-bold">{{ $item->start_date->format('d M Y') }}</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Selesai</span>
                        <span class="fw-bold">{{ $item->end_date->format('d M Y') }}</span>
                    </li>
                </ul>
            </div>

            @if($item->notes)
            <div class="mb-0">
                <h6 class="text-uppercase fw-bold mb-2 small text-muted">Catatan</h6>
                <div class="bg-light p-2 rounded small border-dashed border">
                    {{ $item->notes }}
                </div>
            </div>
            @endif
        </div>

        <!-- Right Content: Documentation -->
        <div class="col-md-8 p-4">
            <div class="nav-align-top">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#tab-pickup">
                            <i class="ri-key-line me-1"></i> Pickup (Serah Terima)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab-return">
                            <i class="ri-restart-line me-1"></i> Return (Pengembalian)
                        </button>
                    </li>
                </ul>
                <div class="tab-content border-0 px-0 py-3 shadow-none">
                    <!-- Tab Pickup -->
                    <div class="tab-pane fade show active" id="tab-pickup" role="tabpanel">
                        @if($item->pickup_km)
                        <div class="alert bg-label-success border-success mb-3 p-2">
                            <i class="ri-checkbox-circle-line me-1"></i> Unit diserahkan pada: <strong>{{ $item->pickup_time ? $item->pickup_time->format('d M Y - H:i') : '-' }}</strong>
                            <br><small class="ms-4">Diserahkan oleh: <span class="fw-bold">{{ $item->pickupStaff->name ?? 'System' }}</span></small>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Odometer Pickup</small>
                                <span class="fw-bold h6">{{ number_format($item->pickup_km) }} KM</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Level BBM</small>
                                <span class="fw-bold h6">{{ $item->pickup_fuel }}%</span>
                            </div>
                        </div>
                        <div class="row g-2">
                            @foreach(['front', 'left', 'right', 'back'] as $pos)
                                @php $field = 'pickup_photo_'.$pos; @endphp
                                <div class="col-3">
                                    @if($item->$field)
                                        <a href="{{ asset('storage/bookings/pickup/'.$item->$field) }}" class="glightbox" data-gallery="pickup">
                                            <img src="{{ asset('storage/bookings/pickup/'.$item->$field) }}" class="img-fluid rounded border shadow-sm" style="height: 60px; width: 100%; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="height: 60px">
                                            <i class="ri-image-line text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="ri-information-line ri-3x text-muted mb-2"></i>
                            <p class="text-muted">Unit belum diserahkan ke pelanggan.</p>
                        </div>
                        @endif
                    </div>

                    <!-- Tab Return -->
                    <div class="tab-pane fade" id="tab-return" role="tabpanel">
                        @if($item->return_km)
                        <div class="alert bg-label-info border-info mb-3 p-2">
                            <i class="ri-history-line me-1"></i> Unit dikembalikan pada: <strong>{{ $item->return_time ? $item->return_time->format('d M Y - H:i') : '-' }}</strong>
                            <br><small class="ms-4">Diterima oleh: <span class="fw-bold">{{ $item->returnStaff->name ?? 'System' }}</span></small>
                        </div>
                        <div class="row mb-3">
                            <div class="col-4">
                                <small class="text-muted d-block">Odometer Return</small>
                                <span class="fw-bold h6">{{ number_format($item->return_km) }} KM</span>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">Level BBM</small>
                                <span class="fw-bold h6">{{ $item->return_fuel }}%</span>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block text-danger">Denda</small>
                                <span class="fw-bold h6 text-danger">Rp {{ number_format($item->penalty) }}</span>
                            </div>
                        </div>
                        @if($item->penalty_reason)
                        <div class="mb-3">
                            <small class="text-muted d-block">Alasan Denda</small>
                            <div class="alert bg-label-danger p-2 border-danger border-dashed mb-0">
                                {{ $item->penalty_reason }}
                            </div>
                        </div>
                        @endif
                        <div class="row g-2">
                            @foreach(['front', 'left', 'right', 'back'] as $pos)
                                @php $field = 'return_photo_'.$pos; @endphp
                                <div class="col-3">
                                    @if($item->$field)
                                        <a href="{{ asset('storage/bookings/return/'.$item->$field) }}" class="glightbox" data-gallery="return">
                                            <img src="{{ asset('storage/bookings/return/'.$item->$field) }}" class="img-fluid rounded border shadow-sm" style="height: 60px; width: 100%; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="height: 60px">
                                            <i class="ri-image-line text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="ri-time-line ri-3x text-muted mb-2"></i>
                            <p class="text-muted">Unit masih dalam masa sewa (Active).</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer border-top p-3">
    @if($item->status == 'active')
    <button type="button" class="btn btn-label-warning btnExtend" data-id="{{ $item->id }}">PERPANJANG SEWA</button>
    @endif
    <a href="{{ route('booking.invoice', $item->id) }}" target="_blank" class="btn btn-label-success">CETAK INVOICE</a>
    <button type="button" class="btn btn-primary px-5" data-bs-dismiss="modal">TUTUP DETAIL</button>
</div>

<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script type="text/javascript">
    (function() {
        function initGLightbox() {
            if (typeof GLightbox !== 'undefined') {
                GLightbox({ selector: '.glightbox' });
            } else {
                setTimeout(initGLightbox, 50);
            }
        }
        initGLightbox();
    })();
</script>