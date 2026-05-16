<div class="row">
    <!-- Kolom Kiri: Form Data -->
    <div class="col-md-7 border-end">
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Plat Nomor</label>
            <div class="col-md-8">
                {!! Form::text('plate_number', null, ['class' => in_array('plate_number', $errors->keys()) ? 'form-control is-invalid' : 'form-control', 'placeholder' => 'B 1234 ABC', 'required']) !!}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Identitas Unit</label>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-4">
                        {!! Form::text('brand', null, ['class' => 'form-control', 'placeholder' => 'Brand', 'required']) !!}
                    </div>
                    <div class="col-4">
                        {!! Form::text('type', null, ['class' => 'form-control', 'placeholder' => 'Tipe', 'required']) !!}
                    </div>
                    <div class="col-4">
                        {!! Form::number('year', null, ['class' => 'form-control', 'placeholder' => 'Tahun', 'required']) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Detail Teknis</label>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-4">
                        {!! Form::select('transmission', ['manual' => 'Manual', 'automatic' => 'Matic'], null, ['class' => 'select', 'placeholder' => 'Transmisi']) !!}
                    </div>
                    <div class="col-4">
                        {!! Form::text('fuel_type', null, ['class' => 'form-control', 'placeholder' => 'Bensin/Solar']) !!}
                    </div>
                    <div class="col-4">
                        {!! Form::number('seat_capacity', null, ['class' => 'form-control', 'placeholder' => 'Kursi']) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Legalitas</label>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">Pajak Habis</small>
                        {!! Form::text('tax_expiry_date', !empty($item->tax_expiry_date) ? \Carbon\Carbon::parse($item->tax_expiry_date)->format('d-m-Y') : null, ['class' => 'form-control daterange-single']) !!}
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">STNK Habis</small>
                        {!! Form::text('stnk_expiry_date', !empty($item->stnk_expiry_date) ? \Carbon\Carbon::parse($item->stnk_expiry_date)->format('d-m-Y') : null, ['class' => 'form-control daterange-single']) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Maintenance</label>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">KM Sekarang</small>
                        {!! Form::number('current_km', null, ['class' => 'form-control', 'placeholder' => '0']) !!}
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Interval Servis (KM)</small>
                        {!! Form::number('maintenance_interval_km', null, ['class' => 'form-control', 'placeholder' => '5000']) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Harga & Status</label>
            <div class="col-md-8">
                <div class="row g-2">
                    <div class="col-6">
                        {!! Form::number('rental_price', null, ['class' => 'form-control', 'placeholder' => 'Harga/Hari', 'required']) !!}
                    </div>
                    <div class="col-6">
                        {!! Form::select('status', ['available' => 'Available', 'rented' => 'Rented', 'maintenance' => 'Maintenance', 'inactive' => 'Inactive'], null, ['class' => 'select', 'placeholder' => 'Status']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Upload Foto -->
    <div class="col-md-5">
        <h6 class="fw-bold mb-3"><i class="ri-image-add-line me-1"></i> Foto Kendaraan</h6>
        <div class="row g-3">
            @foreach(['front' => 'Depan', 'left' => 'Kiri', 'right' => 'Kanan', 'back' => 'Belakang'] as $key => $label)
            <div class="col-6">
                <div class="card border shadow-none">
                    <div class="card-body p-2 text-center">
                        <small class="d-block mb-1 text-uppercase">{{ $label }}</small>
                        @php $field = 'photo_' . $key; @endphp
                        @if (!empty($item) && $item->$field)
                            <img src="{{ asset('storage/vehicles/'.$item->$field) }}" class="img-fluid rounded mb-2" style="height: 80px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center" style="height: 80px">
                                <i class="ri-image-line text-muted"></i>
                            </div>
                        @endif
                        {!! Form::file($field.'_file', ['class' => 'form-control form-control-sm', 'accept' => 'image/*']) !!}
                    </div>
                </div>
            </div>
            @endforeach
            <div class="col-12">
                <label class="form-label">Video Master (MP4)</label>
                {!! Form::file('video_file', ['class' => 'form-control', 'accept' => 'video/*']) !!}
            </div>
        </div>
    </div>
</div>
