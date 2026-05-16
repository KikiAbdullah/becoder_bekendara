<div class="row">
    <div class="col-md-7 border-end">
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Pelanggan</label>
            <div class="col-md-9">
                <select name="customer_id" id="customer_id" class="select form-select" required data-placeholder="Cari Nama Pelanggan">
                    <option value=""></option>
                    @foreach (\App\Models\Customer::orderBy('name', 'asc')->get() as $c)
                        <option value="{{ $c->id }}" {{ isset($item) && $item->customer_id == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->phone }})
                        </option>
                    @endforeach
                </select>
                <div class="mt-2">
                    <button class="btn btn-sm btn-label-primary border-dashed w-100" type="button" id="btnQuickAddCustomer">
                        <i class="ri-user-add-line me-1"></i> PELANGGAN BARU? KLIK UNTUK TAMBAH CEPAT
                    </button>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Unit Armada</label>
            <div class="col-md-9">
                <select name="vehicle_id" id="vehicle_id" class="select form-select" required data-placeholder="Pilih Armada Tersedia">
                    <option value=""></option>
                    @php 
                        $vehicles = \App\Models\Vehicle::where('status', 'available');
                        if(isset($item)) $vehicles->orWhere('id', $item->vehicle_id);
                        $vehicles = $vehicles->get();
                    @endphp
                    @foreach ($vehicles as $v)
                        <option value="{{ $v->id }}" data-price="{{ $v->rental_price }}" {{ isset($item) && $item->vehicle_id == $v->id ? 'selected' : '' }}>
                            {{ $v->plate_number }} - {{ $v->brand }} {{ $v->type }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Periode Sewa</label>
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text"><i class="ri-calendar-line"></i></span>
                    {!! Form::text('rent_range', isset($item) ? $item->start_date->format('d/m/Y') . ' - ' . $item->end_date->format('d/m/Y') : date('d/m/Y') . ' - ' . date('d/m/Y', strtotime('+1 day')), ['class' => 'form-control daterange-basic', 'id' => 'rent_range', 'required']) !!}
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Catatan Sewa</label>
            <div class="col-md-9">
                {!! Form::textarea('notes', null, ['class' => 'form-control', 'placeholder' => 'Keterangan tambahan (opsional)', 'rows' => 3]) !!}
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card bg-label-primary border-0 shadow-none">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-primary"><i class="ri-calculator-line me-1"></i> Rincian Biaya</h6>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Harga / Hari</span>
                    <span class="fw-bold" id="label_price_per_day">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Durasi Sewa</span>
                    <span class="fw-bold" id="label_duration">0 Hari</span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between mb-3">
                    <span class="h6 mb-0 fw-bold text-primary">TOTAL TAGIHAN</span>
                    <span class="h6 mb-0 fw-bold text-primary" id="label_total_price">Rp 0</span>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">DP / Bayar Sekarang (Rp)</label>
                    {!! Form::number('dp_amount', isset($item) ? $item->total_paid : 0, ['class' => 'form-control form-control-lg border-primary', 'id' => 'dp_amount', 'min' => 0]) !!}
                </div>
                
                <div id="payment_status_info" class="alert bg-white p-2 text-center border shadow-sm mb-0">
                    <small class="text-muted text-uppercase d-block">Status Pembayaran</small>
                    <span class="fw-bold h5 mb-0 text-warning" id="label_payment_status">BELUM BAYAR</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        function calculateTotal() {
            const vehicle = $('#vehicle_id').find(':selected');
            const pricePerDay = vehicle.data('price') || 0;
            const range = $('#rent_range').val().split(' - ');
            
            if (range.length === 2) {
                const start = moment(range[0], 'DD/MM/YYYY');
                const end = moment(range[1], 'DD/MM/YYYY');
                let days = end.diff(start, 'days');
                if (days <= 0) days = 1;

                const total = pricePerDay * days;
                const dp = parseInt($('#dp_amount').val()) || 0;

                $('#label_price_per_day').text('Rp ' + pricePerDay.toLocaleString());
                $('#label_duration').text(days + ' Hari');
                $('#label_total_price').text('Rp ' + total.toLocaleString());

                let status = 'BELUM BAYAR';
                let color = 'text-danger';
                
                if (dp >= total) {
                    status = 'LUNAS';
                    color = 'text-success';
                } else if (dp > 0) {
                    status = 'BAYAR SEBAGIAN';
                    color = 'text-warning';
                }

                $('#label_payment_status').text(status).removeAttr('class').addClass('fw-bold h5 mb-0 ' + color);
            }
        }

        $('#vehicle_id, #rent_range, #dp_amount').on('change input', calculateTotal);
        calculateTotal(); // Initial run
    });
</script>
