@extends('layouts.header')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-2 row-gap-4">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1">{{ $title }}</h4>
                <p class="mb-6">Daftar {{ $subtitle }}</p>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-4">
                <a href="#!" class="action-link-icon-text btnAdd">
                    <i class="ri-calendar-todo-line"></i>
                    <span class="fw-semibold text-uppercase">SEWA BARU</span>
                </a>
                <span class="menuoption"></span>
            </div>
        </div>

        @include('layouts.alert')

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-datatable table-responsive">
                        <table class="table table-xxs" id="dtable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Unit Armada</th>
                                    <th>Periode Sewa</th>
                                    <th>Total Biaya</th>
                                    <th class="text-center">Pembayaran</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('appmodal')
    <!-- Enhanced Modern Modal -->
    <div id="mymodal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header px-4 py-3 border-bottom align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-primary rounded-3">
                                <i class="ri-calendar-check-line ri-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0 fw-bold text-dark"></h5>
                            <small class="text-muted d-none d-sm-block">Manajemen Transaksi Penyewaan</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Dynamic Content injected here -->
                <div id="modal-container"></div>
            </div>
        </div>
    </div>

    <!-- Modal Pickup -->
    <div id="modalPickup" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header px-4 py-3 border-bottom bg-label-success">
                    <div class="d-flex align-items-center">
                        <i class="ri-key-line ri-24px me-2"></i>
                        <h5 class="modal-title mb-0 fw-bold">Konfirmasi Pickup Unit</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formPickup" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div id="payment_alert" class="alert bg-label-danger d-none mb-4 p-3 border-danger border-dashed">
                            <div class="d-flex">
                                <i class="ri-error-warning-fill ri-24px me-3"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold text-danger">PELUNASAN DIBUTUHKAN</h6>
                                    <span>Sisa Tagihan: <strong id="remaining_amount"></strong>. Pastikan pembayaran diterima
                                        sebelum unit diserahkan.</span>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="pay_remaining" value="1"
                                            id="pay_remaining">
                                        <label class="form-check-label text-dark fw-bold" for="pay_remaining">SAYA SUDAH
                                            MENERIMA PELUNASAN TUNAI/TRANSFER</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kilometer Awal (Odometer)</label>
                                <div class="input-group">
                                    <input type="number" name="pickup_km" id="pickup_km" class="form-control" required>
                                    <span class="input-group-text">KM</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Level BBM (%)</label>
                                <input type="number" name="pickup_fuel" class="form-control" value="100" required>
                            </div>
                            <div class="col-12">
                                <h6 class="mt-2 fw-bold small text-muted text-uppercase">Dokumentasi Kondisi Unit</h6>
                                <div class="row g-2">
                                    @foreach (['front' => 'Depan', 'left' => 'Kiri', 'right' => 'Kanan', 'back' => 'Belakang'] as $key => $label)
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light p-2 rounded border text-center">
                                                <small class="d-block mb-1 text-uppercase small">{{ $label }}</small>
                                                <input type="file" name="pickup_photo_{{ $key }}_file"
                                                    class="form-control form-control-sm" accept="image/*">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-success px-5">KONFIRMASI PENYERAHAN UNIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Return -->
    <div id="modalReturn" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header px-4 py-3 border-bottom bg-label-info">
                    <div class="d-flex align-items-center">
                        <i class="ri-restart-line ri-24px me-2 text-info"></i>
                        <h5 class="modal-title mb-0 fw-bold">Konfirmasi Pengembalian Unit</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formReturn" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div id="return_payment_alert" class="alert bg-label-danger d-none mb-4 p-3 border-danger border-dashed">
                            <div class="d-flex">
                                <i class="ri-error-warning-fill ri-24px me-3"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold text-danger">PELUNASAN DIBUTUHKAN</h6>
                                    <span>Total Tagihan: <strong id="return_total_amount"></strong>. <br>
                                          Sudah Dibayar: <strong id="return_paid_amount"></strong>. <br>
                                          Sisa Tagihan: <strong id="return_remaining_amount"></strong>.</span>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="pay_remaining" value="1"
                                            id="return_pay_remaining">
                                        <label class="form-check-label text-dark fw-bold" for="return_pay_remaining">SAYA SUDAH
                                            MENERIMA PELUNASAN SISA TAGIHAN</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark">Kilometer Akhir</label>
                                <div class="input-group">
                                    <input type="number" name="return_km" id="return_km" class="form-control" required>
                                    <span class="input-group-text">KM</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark">BBM Akhir (%)</label>
                                <input type="number" name="return_fuel" class="form-control" value="100" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark text-danger">Denda / Extra (Rp)</label>
                                <input type="number" name="penalty" id="return_penalty" class="form-control" value="0">
                            </div>
                            
                            <div class="col-12 d-none" id="penalty_reason_box">
                                <label class="form-label fw-bold text-danger">Alasan Denda / Keterlambatan</label>
                                <textarea name="penalty_reason" id="penalty_reason" class="form-control" rows="2" placeholder="Contoh: Terlambat 3 jam, Lecet di bagian bemper, dll"></textarea>
                            </div>

                            <div class="col-12">
                                <h6 class="mt-2 fw-bold small text-muted text-uppercase">Dokumentasi Kondisi Terkini</h6>
                                <div class="row g-2">
                                    @foreach (['front' => 'Depan', 'left' => 'Kiri', 'right' => 'Kanan', 'back' => 'Belakang'] as $key => $label)
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light p-2 rounded border text-center">
                                                <small class="d-block mb-1 text-uppercase small">{{ $label }}</small>
                                                <input type="file" name="return_photo_{{ $key }}_file"
                                                    class="form-control form-control-sm" accept="image/*">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-info px-5">KONFIRMASI PENGEMBALIAN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('customjs')
    <script type="text/javascript">
        var dtable;
        const urlAjax = '{{ route('booking.index') }}';
        const getButtonOption = '{{ route('get.button-option') }}';
        const buttons = {!! json_encode(['vedit' => 'booking', 'destroy' => 'booking', 'show' => 'booking']) !!};

        $(document).ready(function($) {
            const swalInit = Swal;

            dtable = $('#dtable').DataTable({
                "select": {
                    style: "single",
                    info: false
                },
                "serverSide": true,
                "ajax": {
                    url: urlAjax,
                    data: function(d) {
                        d.is_ajax = 1;
                    }
                },
                "columns": [{
                        data: 'id'
                    },
                    {
                        data: 'customer_info'
                    },
                    {
                        data: 'vehicle_info'
                    },
                    {
                        data: 'period_info'
                    },
                    {
                        data: 'price_info'
                    },
                    {
                        data: 'payment_label',
                        className: 'text-center'
                    },
                    {
                        data: 'status_label',
                        className: 'text-center'
                    },
                ],
                "order": [
                    [0, "desc"]
                ],
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>><"table-responsive"t><"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                "columnDefs": [{
                    "targets": [0],
                    "visible": false,
                    "searchable": false
                }],
            });

            dtable.on('select', function(e, dt, type, indexes) {
                var rowData = dtable.rows(indexes).data().toArray();
                $.get(getButtonOption, {
                    id: rowData[0].id,
                    module: 'booking',
                    buttons: buttons
                }, function(res) {
                    if (res.status) {
                        $(".menuoption").html(res.view);
                    }
                });
            });

            dtable.on('deselect', function() {
                $(".menuoption").html('');
            });

            // Trigger Tambah
            $(".btnAdd").on("click", function() {
                window.location.href = '{{ route('booking.create') }}';
            });

            // Handle Pickup Click
            $('body').on('click', '.btnPickup', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                let km = $(this).data('km');
                let remaining = $(this).data('remaining');

                $('#pickup_km').val(km);
                $('#formPickup').attr('action', `/booking/pickup/${id}`);

                if (remaining > 0) {
                    $('#payment_alert').removeClass('d-none');
                    $('#remaining_amount').text('Rp ' + remaining.toLocaleString());
                    $('#pay_remaining').prop('required', true);
                } else {
                    $('#payment_alert').addClass('d-none');
                    $('#pay_remaining').prop('required', false);
                }

                $('#modalPickup').modal('show');
            });

            // Handle Return Click
            $('body').on('click', '.btnReturn', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                let km = $(this).data('km');
                let paid = $(this).data('paid');
                let total = $(this).data('total');
                let remaining = total - paid;

                $('#return_km').val(km);
                $('#formReturn').attr('action', `/booking/return/${id}`);

                if (remaining > 0) {
                    $('#return_payment_alert').removeClass('d-none');
                    $('#return_total_amount').text('Rp ' + total.toLocaleString());
                    $('#return_paid_amount').text('Rp ' + paid.toLocaleString());
                    $('#return_remaining_amount').text('Rp ' + remaining.toLocaleString());
                    $('#return_pay_remaining').prop('required', true);
                } else {
                    $('#return_payment_alert').addClass('d-none');
                    $('#return_pay_remaining').prop('required', false);
                }

                $('#modalReturn').modal('show');
            });

            // Monitor Penalty Input
            $('#return_penalty').on('input', function() {
                const val = parseInt($(this).val()) || 0;
                if (val > 0) {
                    $('#penalty_reason_box').removeClass('d-none');
                    $('#penalty_reason').prop('required', true);
                } else {
                    $('#penalty_reason_box').addClass('d-none');
                    $('#penalty_reason').prop('required', false);
                }
            });

            // Trigger Edit
            $("body").on("click", ".editBtn", function(e) {
                e.preventDefault();
                $("#mymodal .modal-dialog").removeAttr('class').attr('class',
                    'modal-dialog modal-xl modal-dialog-centered');
                $.get($(this).attr('href'), function(res) {
                    if (res.status) {
                        $("#mymodal .modal-title").text("Edit Transaksi Sewa");
                        $("#mymodal #modal-container").html(res.view);
                        $("#mymodal").modal("show");
                        $('.select').select2({
                            dropdownParent: $('#mymodal')
                        });
                        $('.daterange-basic').daterangepicker({
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        });
                    }
                });
            });

            // Trigger Show (Detail)
            $("body").on("click", ".btnShow", function(e) {
                e.preventDefault();
                $("#mymodal .modal-dialog").removeAttr('class').attr('class', 'modal-dialog modal-xl');
                $.get($(this).attr('href'), function(res) {
                    if (res.status) {
                        $("#mymodal .modal-title").text("Detail Transaksi Penyewaan");
                        $("#mymodal #modal-container").html(res.view);
                        $("#mymodal").modal("show");
                    }
                });
            });

            // Handle Extend Lease
            $('body').on('click', '.btnExtend', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Perpanjang Sewa',
                    html: `<label class="form-label">Pilih Tanggal Selesai Baru</label>
                           <input type="text" id="extend_date" class="form-control" placeholder="DD-MM-YYYY">`,
                    showCancelButton: true,
                    confirmButtonText: 'Proses Perpanjang',
                    preConfirm: () => {
                        const date = $('#extend_date').val();
                        if (!date) {
                            Swal.showValidationMessage('Tanggal wajib diisi');
                        }
                        return date;
                    },
                    didOpen: () => {
                        $('#extend_date').daterangepicker({
                            singleDatePicker: true,
                            autoApply: true,
                            locale: { format: 'DD-MM-YYYY' }
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post(`/booking/${id}/extend`, {
                            _token: _csrf_token,
                            new_end_date: result.value
                        }, function(res) {
                            if (res.status) {
                                Swal.fire('Berhasil!', res.msg, 'success');
                                dtable.ajax.reload();
                                $("#mymodal").modal("hide");
                            }
                        }).fail(err => {
                            Swal.fire('Gagal!', err.responseJSON.msg, 'error');
                        });
                    }
                });
            });

            // Handle Submit Form Generic (Create/Edit)
            $(document).on("submit", "#dform, #formupdate", function(e) {
                e.preventDefault();
                const form = $(this);
                const loader = form.find('.submit_loader');
                loader.removeClass('ri-save-line').addClass('ri-loader-4-line spinner');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.status) {
                            $("#mymodal").modal("hide");
                            Swal.fire('Berhasil!', res.msg, 'success');
                            dtable.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', res.msg, 'error');
                        }
                    },
                    error: function(err) {
                        let msg = err.status === 422 ? Object.values(err.responseJSON.errors)
                            .flat().join('<br>') : "Error sistem";
                        Swal.fire({
                            title: 'Validation Error',
                            html: msg,
                            icon: 'error'
                        });
                    },
                    complete: function() {
                        loader.removeClass('ri-loader-4-line spinner').addClass('ri-save-line');
                    }
                });
            });

            // Submit Forms Special (Pickup/Return) via AJAX
            $('#formPickup, #formReturn').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.status) {
                            $('.modal').modal('hide');
                            Swal.fire('Berhasil!', res.msg, 'success');
                            dtable.ajax.reload();
                        }
                    },
                    error: function(err) {
                        let msg = err.status === 422 ? err.responseJSON.msg : "Error sistem";
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            });
        });
    </script>
@endsection
