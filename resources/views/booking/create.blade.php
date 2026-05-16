@extends('layouts.header')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $title }} - <span class="text-muted">{{ $subtitle }}</span></h4>
            <a href="{{ route('booking.index') }}" class="btn btn-label-secondary">
                <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="card shadow-sm border-0">
            {!! Form::open(['url' => route('booking.store'), 'id' => 'form-booking', 'method' => 'POST']) !!}
            <div class="card-body p-4">
                @include('booking.form')
            </div>
            <div class="card-footer bg-transparent border-top p-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                    <i class="ri-save-line me-1 submit_loader"></i> SIMPAN TRANSAKSI SEWA
                </button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>

    <!-- Modal Quick Add Customer -->
    <div id="modalQuickCustomer" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header px-4 py-3 border-bottom align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="ri-user-add-line ri-24px me-2 text-primary"></i>
                        <h5 class="modal-title mb-0 fw-bold text-dark">Tambah Pelanggan Baru</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="quick-customer-container"></div>
            </div>
        </div>
    </div>
@endsection

@section('customjs')
    <script>
        $(document).ready(function() {
            $('.select').select2();
            $('.daterange-basic').daterangepicker({
                locale: {
                    format: 'DD/MM/YYYY'
                }
            });

            // Quick Add Customer Logic
            $('#btnQuickAddCustomer').on('click', function() {
                $.get('{{ route('pelanggan.create') }}', function(res) {
                    if (res.status) {
                        $('#quick-customer-container').html(res.view);
                        // Change form ID to avoid conflict or handle specifically
                        $('#quick-customer-container form').attr('id', 'form-quick-customer');
                        $('#modalQuickCustomer').modal('show');
                        $('.select').select2({
                            dropdownParent: $('#modalQuickCustomer')
                        });
                    }
                });
            });

            // Handle Quick Customer Submit
            $(document).on('submit', '#form-quick-customer', function(e) {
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
                            $('#modalQuickCustomer').modal('hide');
                            Swal.fire('Berhasil!', 'Pelanggan baru telah ditambahkan.', 'success');

                            if (res.data) {
                                // Add to select and select it
                                const newOption = new Option(res.data.name + ' (' + res.data.phone + ')', res.data.id, true, true);
                                $('#customer_id').append(newOption).trigger('change');
                            }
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

            $('#form-booking').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const loader = form.find('.submit_loader');
                loader.removeClass('ri-save-line').addClass('ri-loader-4-line spinner');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function(res) {
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.msg,
                                didClose: () => {
                                    window.location.href = '{{ route('booking.index') }}';
                                }
                            });
                        } else {
                            Swal.fire('Gagal!', res.msg, 'error');
                        }
                    },
                    error: function(err) {
                        let msg = err.status === 422 ? Object.values(err.responseJSON.errors)
                            .flat().join('<br>') : (err.responseJSON ? err.responseJSON.msg : "Error sistem");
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
        });
    </script>
@endsection
