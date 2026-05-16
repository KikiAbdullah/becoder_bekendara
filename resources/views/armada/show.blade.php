<div class="modal-body p-0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <!-- Header Hero Section -->
    <div class="bg-label-primary p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="d-flex align-items-center mb-2">
                    <div class="avatar avatar-xl me-3">
                        <div class="avatar-initial bg-primary rounded-3">
                            <i class="ri-car-fill ri-48px text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-primary">{{ $item->brand }} {{ $item->type }}</h4>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge bg-primary">{{ $item->plate_number }}</span>
                            <span class="badge bg-label-success">{{ ucwords($item->status) }}</span>
                            <span class="badge bg-label-secondary">{{ $item->year }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <h3 class="mb-0 fw-bold text-primary">Rp {{ number_format($item->rental_price) }}</h3>
                <small class="text-muted">Tarif Sewa Per Hari</small>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-0 border-bottom text-center">
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Total Sewa</small>
            <h5 class="mb-0 fw-bold">{{ $stats['rental_count'] }} Kali</h5>
        </div>
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Pendapatan</small>
            <h5 class="mb-0 fw-bold text-success">Rp {{ number_format($stats['total_revenue']) }}</h5>
        </div>
        <div class="col-4 p-3">
            <small class="text-muted d-block mb-1 text-uppercase">Biaya Servis</small>
            <h5 class="mb-0 fw-bold text-danger">Rp {{ number_format($stats['total_maintenance']) }}</h5>
        </div>
    </div>

    <div class="row g-0">
        <!-- Sidebar Info Details -->
        <div class="col-md-4 border-end  p-4">
            <h6 class="text-uppercase fw-bold mb-3 small text-muted">Informasi Teknis</h6>
            <div class="info-container">
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex justify-content-between">
                        <span class="fw-medium">Transmisi</span>
                        <span class="text-heading">{{ ucwords($item->transmission) }}</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span class="fw-medium">Bahan Bakar</span>
                        <span class="text-heading">{{ $item->fuel_type }}</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span class="fw-medium">Kapasitas</span>
                        <span class="text-heading">{{ $item->seat_capacity }} Kursi</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span class="fw-medium">Kilometer</span>
                        <span class="fw-bold">{{ number_format($item->current_km) }} KM</span>
                    </li>
                </ul>
            </div>

            <h6 class="text-uppercase fw-bold mt-5 mb-3 small text-muted">Legalitas & Dokumen</h6>
            <div class="info-container">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <small class="text-muted d-block">Pajak Tahunan</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>{{ $item->tax_expiry_date ? \Carbon\Carbon::parse($item->tax_expiry_date)->format('d M Y') : '-' }}</span>
                            @php $taxStatus = $item->tax_status; @endphp
                            <span
                                class="badge badge-dot bg-{{ $taxStatus == 'Active' ? 'success' : ($taxStatus == 'Expiring Soon' ? 'warning' : 'danger') }}"></span>
                        </div>
                    </li>
                    <li class="mb-3">
                        <small class="text-muted d-block">STNK / Plat</small>
                        <span>{{ $item->stnk_expiry_date ? \Carbon\Carbon::parse($item->stnk_expiry_date)->format('d M Y') : '-' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Tabs Content -->
        <div class="col-md-8">
            <div class="nav-align-top">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-gallery">
                            <i class="ri-image-line me-1"></i> Visual Unit
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-history">
                            <i class="ri-history-line me-1"></i> Riwayat Sewa
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-maintenance">
                            <i class="ri-tools-line me-1"></i> Perawatan
                        </button>
                    </li>
                </ul>
                <div class="tab-content border-0 p-4">
                    <!-- Tab Gallery -->
                    <div class="tab-pane fade show active" id="tab-gallery" role="tabpanel">
                        <div class="row g-3">
                            @foreach (['front' => 'Depan', 'left' => 'Kiri', 'right' => 'Kanan', 'back' => 'Belakang'] as $key => $label)
                                @php $field = 'photo_' . $key; @endphp
                                <div class="col-6">
                                    <div class="card border">
                                        <div class="card-body p-2">
                                            <small
                                                class="text-muted text-uppercase d-block mb-1 text-center small">{{ $label }}</small>
                                            @if ($item->$field)
                                                <a href="{{ asset('storage/vehicles/' . $item->$field) }}" class="glightbox" data-gallery="armada-gallery" data-title="{{ $label }} - {{ $item->brand }} {{ $item->type }}">
                                                    <img src="{{ asset('storage/vehicles/' . $item->$field) }}"
                                                        class="img-fluid rounded cursor-pointer shadow-sm"
                                                        style="width: 100%; height: 140px; object-fit: cover;">
                                                </a>
                                            @else
                                                <div class=" rounded d-flex flex-column align-items-center justify-content-center"
                                                    style="height: 140px">
                                                    <i class="ri-image-line ri-24px text-muted"></i>
                                                    <small class="text-muted mt-1">Belum ada foto</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if ($item->video)
                                <div class="col-12 mt-3">
                                    <h6 class="small fw-bold">Video Master</h6>
                                    <video width="100%" height="200" controls class="rounded border">
                                        <source src="{{ asset('storage/vehicles/' . $item->video) }}"
                                            type="video/mp4">
                                        Browser anda tidak mendukung tag video.
                                    </video>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tab Riwayat Sewa -->
                    <div class="tab-pane fade" id="tab-history" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pelanggan</th>
                                        <th>Durasi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($item->bookings()->with('customer')->orderBy('start_date', 'desc')->get() as $booking)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $booking->customer->name }}</div>
                                                <small class="text-muted">{{ $booking->customer->phone }}</small>
                                            </td>
                                            <td>
                                                <div>{{ $booking->start_date->format('d/m/Y') }}</div>
                                                <small
                                                    class="text-muted">{{ $booking->start_date->diffInDays($booking->end_date) }}
                                                    Hari</small>
                                            </td>
                                            <td class="fw-bold">Rp {{ number_format($booking->price) }}</td>
                                            <td>
                                                @php
                                                    $bClass =
                                                        $booking->status == 'completed'
                                                            ? 'success'
                                                            : ($booking->status == 'active'
                                                                ? 'primary'
                                                                : 'warning');
                                                @endphp
                                                <span
                                                    class="badge bg-label-{{ $bClass }} btn-sm">{{ ucwords($booking->status) }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">Belum ada riwayat
                                                penyewaan untuk unit ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Perawatan -->
                    <div class="tab-pane fade" id="tab-maintenance" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kegiatan</th>
                                        <th>Biaya</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($item->maintenances()->orderBy('date', 'desc')->get() as $maint)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($maint->date)->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="fw-bold">{{ $maint->title }}</div>
                                                <small
                                                    class="text-muted">{{ number_format($maint->km_at_maintenance) }}
                                                    KM</small>
                                            </td>
                                            <td class="text-danger fw-bold">Rp {{ number_format($maint->cost) }}</td>
                                            <td><span class="badge bg-label-success">Selesai</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">Belum ada catatan
                                                perawatan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer border-top p-3 ">
    <button type="button" class="btn btn-primary px-5" data-bs-dismiss="modal">TUTUP PROFIL UNIT</button>
</div>

<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script type="text/javascript">
    (function() {
        function initGLightbox() {
            if (typeof GLightbox !== 'undefined') {
                GLightbox({
                    selector: '.glightbox'
                });
            } else {
                setTimeout(initGLightbox, 50);
            }
        }
        initGLightbox();
    })();
</script>
