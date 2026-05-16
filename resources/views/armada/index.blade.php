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
                    <i class="ri-add-circle-line"></i>
                    <span class="fw-semibold text-uppercase">TAMBAH {{ $title ?? '' }}</span>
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
                                    <th>Plat Nomor</th>
                                    <th>Kendaraan</th>
                                    <th>Harga/Hari</th>
                                    <th>Kilometer</th>
                                    <th class="text-center">Pajak</th>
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
                                <i class="ri-car-line ri-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0 fw-bold text-dark"></h5>
                            <small class="text-muted d-none d-sm-block">Manajemen Operasional Armada</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Dynamic Content injected here -->
                <div id="modal-container"></div>
            </div>
        </div>
    </div>
@endsection

@section('customjs')
    <script type="text/javascript">
        var dtable;
        const urlAjax = '{{ route('armada.index') }}';
        const getButtonOption = '{{ route('get.button-option') }}';
        const buttons = {!! json_encode(['vedit' => 'armada', 'destroy' => 'armada', 'show' => 'armada']) !!};

        $(document).ready(function($) {
            const swalInit = Swal;
            dtable = $('#dtable').DataTable({
                "select": {
                    style: "single",
                    info: false
                },
                "serverSide": true,
                "stateSave": true,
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
                        data: 'plate_number',
                        className: 'fw-bold'
                    },
                    {
                        data: 'vehicle_info'
                    },
                    {
                        data: 'price_formatted'
                    },
                    {
                        data: 'km_formatted'
                    },
                    {
                        data: 'tax_status_label',
                        className: 'text-center'
                    },
                    {
                        data: 'status_label'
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
                    },
                    {
                        "targets": [5, 6],
                        "className": "text-center"
                    }
                ],
            });

            dtable.on('select', function(e, dt, type, indexes) {
                var rowData = dtable.rows(indexes).data().toArray();
                $.get(getButtonOption, {
                    id: rowData[0].id,
                    module: 'armada',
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
                $("#mymodal .modal-dialog").removeAttr('class').attr('class', 'modal-dialog modal-xl modal-dialog-centered');
                $.get('{{ route('armada.create') }}', function(res) {
                    if (res.status) {
                        $("#mymodal .modal-title").text("Tambah Armada");
                        $("#mymodal #modal-container").html(res.view);
                        $("#mymodal").modal("show");
                        $('.select').select2({
                            dropdownParent: $('#mymodal')
                        });

                        $(".daterange-single").daterangepicker({
                            singleDatePicker: true,
                            autoApply: true,
                            locale: {
                                format: "DD-MM-YYYY",
                            },
                        });
                    }
                });
            });

            // Trigger Edit
            $("body").on("click", ".editBtn", function(e) {
                e.preventDefault();
                $.get($(this).attr('href'), function(res) {
                    if (res.status) {
                        $("#mymodal .modal-dialog").removeAttr('class').attr('class',
                            'modal-dialog modal-xl modal-dialog-centered');
                        $("#mymodal .modal-title").text("Edit Armada");
                        $("#mymodal #modal-container").html(res.view);
                        $("#mymodal").modal("show");
                        $('.select').select2({
                            dropdownParent: $('#mymodal')
                        });

                        $(".daterange-single").daterangepicker({
                            singleDatePicker: true,
                            autoApply: true,
                            locale: {
                                format: "DD-MM-YYYY",
                            },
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
                        $("#mymodal .modal-title").text("Detail Unit Armada");
                        $("#mymodal #modal-container").html(res.view);
                        $("#mymodal").modal("show");
                    }
                });
            });

            // Handle Submit Form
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

            // Handle Delete
            $('body').on('click', '.deleteBtn', function(e) {
                e.preventDefault();
                var form = $(this).parents('form.delete');
                swalInit.fire({
                    icon: 'warning',
                    title: 'Konfirmasi Hapus Data?',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: form.attr('action'),
                            type: 'POST',
                            data: form.serialize(),
                            success: function(res) {
                                Swal.fire('Berhasil!', 'Data telah dihapus', 'success');
                                dtable.ajax.reload(null, false);
                                $(".menuoption").html('');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
