<div class="row">
    <div class="col-md-7 border-end">
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Nama Lengkap</label>
            <div class="col-md-9">
                {!! Form::text('name', null, [
                    'class' => in_array('name', $errors->keys()) ? 'form-control is-invalid' : 'form-control',
                    'placeholder' => 'Nama Sesuai KTP',
                    'required',
                ]) !!}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Nomor HP/WA</label>
            <div class="col-md-9">
                {!! Form::text('phone', null, [
                    'class' => in_array('phone', $errors->keys()) ? 'form-control is-invalid' : 'form-control',
                    'placeholder' => '081234567xxx',
                    'required',
                ]) !!}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Alamat</label>
            <div class="col-md-9">
                {!! Form::textarea('address', null, ['class' => 'form-control', 'placeholder' => 'Alamat Lengkap Saat Ini', 'rows' => 3]) !!}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Identitas</label>
            <div class="col-md-9">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">No. KTP</small>
                        {!! Form::text('ktp_number', null, ['class' => 'form-control', 'placeholder' => '320xxxxxxxxxxxxx']) !!}
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">No. SIM</small>
                        {!! Form::text('sim_number', null, ['class' => 'form-control', 'placeholder' => 'Opsional']) !!}
                    </div>
                </div>
            </div>
        </div>
        @if (!empty($item))
            <div class="row mb-3">
                <label class="col-md-3 col-form-label text-md-end">Status</label>
                <div class="col-md-9">
                    {!! Form::select('is_blacklisted', ['0' => 'Aktif (Terpercaya)', '1' => 'Blacklist (Bermasalah)'], null, [
                        'class' => 'select',
                        'placeholder' => 'Status Pelanggan',
                    ]) !!}
                </div>
            </div>
        @endif
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Catatan</label>
            <div class="col-md-9">
                {!! Form::textarea('notes', null, ['class' => 'form-control', 'placeholder' => 'Catatan khusus pelanggan...', 'rows' => 2]) !!}
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <h6 class="fw-bold mb-3"><i class="ri-file-user-line me-1"></i> Dokumen Pendukung</h6>
        <div class="row g-3">
            <div class="col-12">
                <div class="card border shadow-none">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="ri-id-card-line ri-20px me-2 text-primary"></i>
                            <span class="fw-bold">Foto KTP</span>
                        </div>
                        @if (!empty($item) && $item->ktp_photo)
                            <div class="mb-2 text-center">
                                <img src="{{ asset('storage/customers/ktp/' . $item->ktp_photo) }}" class="img-fluid rounded border"
                                    style="max-height: 120px">
                            </div>
                        @else
                            <div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center" style="height: 100px">
                                <i class="ri-image-line ri-24px text-muted"></i>
                            </div>
                        @endif
                        {!! Form::file('ktp_photo_file', ['class' => 'form-control form-control-sm', 'accept' => 'image/*']) !!}
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card border shadow-none">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="ri-driver-line ri-20px me-2 text-primary"></i>
                            <span class="fw-bold">Foto SIM</span>
                        </div>
                        @if (!empty($item) && $item->sim_photo)
                            <div class="mb-2 text-center">
                                <img src="{{ asset('storage/customers/sim/' . $item->sim_photo) }}" class="img-fluid rounded border"
                                    style="max-height: 120px">
                            </div>
                        @else
                            <div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center" style="height: 100px">
                                <i class="ri-image-line ri-24px text-muted"></i>
                            </div>
                        @endif
                        {!! Form::file('sim_photo_file', ['class' => 'form-control form-control-sm', 'accept' => 'image/*']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
