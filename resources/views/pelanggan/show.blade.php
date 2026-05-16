<div class="modal-body p-0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <!-- Header Hero Section -->
    <div class="bg-label-primary p-4 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="d-flex align-items-center mb-2">
                    <div class="avatar avatar-xl me-3">
                        <div class="avatar-initial bg-primary rounded-3">
                            <i class="ri-user-smile-line ri-48px text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-primary">{{ $item->name }}</h4>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge bg-primary">{{ $item->phone }}</span>
                            <span
                                class="badge bg-label-{{ $item->is_blacklisted ? 'danger' : 'success' }}">{{ $item->is_blacklisted ? 'Blacklisted' : 'Aktif' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <h3 class="mb-0 fw-bold text-primary">Rp {{ number_format($stats['total_spent']) }}</h3>
                <small class="text-muted">Total Kontribusi Sewa</small>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-0 border-bottom text-center">
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Total Transaksi</small>
            <h5 class="mb-0 fw-bold">{{ $stats['total_bookings'] }} Kali</h5>
        </div>
        <div class="col-4 p-3 border-end">
            <small class="text-muted d-block mb-1 text-uppercase">Sewa Aktif</small>
            <h5 class="mb-0 fw-bold text-success">{{ $stats['active_bookings'] }} Unit</h5>
        </div>
        <div class="col-4 p-3">
            <small class="text-muted d-block mb-1 text-uppercase">KTP Terdaftar</small>
            <h5 class="mb-0 fw-bold text-info">{{ $item->ktp_number ?? '-' }}</h5>
        </div>
    </div>

    <div class="row g-0">
        <!-- Sidebar Info Details -->
        <div class="col-md-4 border-end p-4">
            <h6 class="text-uppercase fw-bold mb-3 small text-muted">Informasi Kontak</h6>
            <div class="info-container">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <small class="text-muted d-block">Alamat Lengkap</small>
                        <span class="text-heading fw-medium">{{ $item->address ?? 'Belum ada data alamat' }}</span>
                    </li>
                    <li class="mb-3">
                        <small class="text-muted d-block">Nomor SIM</small>
                        <span class="text-heading fw-medium">{{ $item->sim_number ?? '-' }}</span>
                    </li>
                </ul>
            </div>

            <h6 class="text-uppercase fw-bold mt-5 mb-3 small text-muted">Dokumen Identitas</h6>
            <div class="row g-2">
                <div class="col-6">
                    <small class="text-muted d-block mb-1">Foto KTP</small>
                    @if ($item->ktp_photo)
                        <a href="{{ asset('storage/customers/ktp/' . $item->ktp_photo) }}" class="glightbox"
                            data-gallery="customer-docs">
                            <img src="{{ asset('storage/customers/ktp/' . $item->ktp_photo) }}"
                                class="img-fluid rounded border shadow-sm"
                                style="height: 80px; width: 100%; object-fit: cover;">
                        </a>
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center border"
                            style="height: 80px">
                            <i class="ri-id-card-line text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="col-6">
                    <small class="text-muted d-block mb-1">Foto SIM</small>
                    @if ($item->sim_photo)
                        <a href="{{ asset('storage/customers/sim/' . $item->sim_photo) }}" class="glightbox"
                            data-gallery="customer-docs">
                            <img src="{{ asset('storage/customers/sim/' . $item->sim_photo) }}"
                                class="img-fluid rounded border shadow-sm"
                                style="height: 80px; width: 100%; object-fit: cover;">
                        </a>
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center border"
                            style="height: 80px">
                            <i class="ri-driver-line text-muted"></i>
                        </div>
                    @endif
                </div>
            </div>

            @if ($item->notes)
                <h6 class="text-uppercase fw-bold mt-5 mb-2 small text-muted">Catatan Internal</h6>
                <div class="bg-lighter p-2 rounded border border-dashed">
                    <small class="text-dark">{{ $item->notes }}</small>
                </div>
            @endif
        </div>

        <!-- Main Tabs Content -->
        <div class="col-md-8">
            <div class="nav-align-top">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-history">
                            <i class="ri-history-line me-1"></i> Riwayat Penyewaan
                        </button>
                    </li>
                </ul>
                <div class="tab-content border-0 p-4">
                    <!-- Tab Riwayat Sewa -->
                    <div class="tab-pane fade show active" id="tab-history" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Unit Armada</th>
                                        <th>Durasi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($item->bookings()->with('vehicle')->orderBy('start_date', 'desc')->get() as $booking)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->type }}</div>
                                                <small class="text-muted">{{ $booking->vehicle->plate_number }}</small>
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
                                            <td colspan="4" class="text-center py-5 text-muted">Pelanggan ini belum pernah melakukan penyewaan.</td>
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
<div class="modal-footer border-top p-3">
    <button type="button" class="btn btn-primary px-5" data-bs-dismiss="modal">TUTUP PROFIL PELANGGAN</button>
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