@extends('layouts.header')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="mb-4">{{ $title }}</h4>

    @include('layouts.alert')

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header border-bottom">
                    <h5 class="mb-0">Identitas Rental</h5>
                </div>
                <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Nama Rental</label>
                            <div class="col-md-9">
                                <input type="text" name="rental_name" class="form-control" value="{{ $settings['rental_name'] ?? '' }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Alamat Lengkap</label>
                            <div class="col-md-9">
                                <textarea name="rental_address" class="form-control" rows="3">{{ $settings['rental_address'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">No. Telepon / WA</label>
                            <div class="col-md-9">
                                <input type="text" name="rental_phone" class="form-control" value="{{ $settings['rental_phone'] ?? '' }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Email Support</label>
                            <div class="col-md-9">
                                <input type="email" name="rental_email" class="form-control" value="{{ $settings['rental_email'] ?? '' }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Logo Rental</label>
                            <div class="col-md-9">
                                @if(!empty($settings['rental_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/settings/'.$settings['rental_logo']) }}" class="img-thumbnail" style="height: 60px">
                                    </div>
                                @endif
                                <input type="file" name="rental_logo_file" class="form-control" accept="image/*">
                                <small class="text-muted">Gunakan logo transparan format PNG/WebP (Max 2MB)</small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Warna Tema (Branding)</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="small text-muted mb-1 d-block">Primary Color</label>
                                        <div class="input-group">
                                            <input type="color" name="primary_color" class="form-control form-control-color w-25" value="{{ $settings['primary_color'] ?? '#666cff' }}">
                                            <input type="text" class="form-control" value="{{ $settings['primary_color'] ?? '#666cff' }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="small text-muted mb-1 d-block">Secondary Color</label>
                                        <div class="input-group">
                                            <input type="color" name="secondary_color" class="form-control form-control-color w-25" value="{{ $settings['secondary_color'] ?? '#666cff' }}">
                                            <input type="text" class="form-control" value="{{ $settings['secondary_color'] ?? '#666cff' }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">Warna ini akan diaplikasikan pada aksen warna di Cetak Invoice.</small>
                            </div>
                        </div>
                        <div class="row mb-0">
                            <label class="col-md-3 col-form-label">Catatan Kaki (Invoice)</label>
                            <div class="col-md-9">
                                <input type="text" name="rental_footer_note" class="form-control" value="{{ $settings['rental_footer_note'] ?? '' }}">
                                <small class="text-muted">Muncul di bagian bawah cetak invoice.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer border-top bg-transparent p-4 text-end">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="ri-save-line me-1"></i> SIMPAN PENGATURAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-label-primary border-0 shadow-none mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Pusat Bantuan</h6>
                    <p class="small mb-0">Data yang Anda masukkan di sini akan digunakan sebagai kop surat pada setiap <strong>Invoice</strong> dan <strong>Laporan</strong> yang dihasilkan oleh sistem.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection