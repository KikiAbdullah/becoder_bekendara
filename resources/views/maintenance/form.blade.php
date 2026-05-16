<div class="row">
    <div class="col-md-12">
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Armada</label>
            <div class="col-md-9">
                <select name="vehicle_id" id="vehicle_id" class="select form-select" required data-placeholder="Pilih Kendaraan">
                    <option value=""></option>
                    @foreach(\App\Models\Vehicle::all() as $v)
                        <option value="{{ $v->id }}" data-km="{{ $v->current_km }}" {{ isset($item) && $item->vehicle_id == $v->id ? 'selected' : '' }}>
                            {{ $v->plate_number }} - {{ $v->brand }} {{ $v->type }} ({{ $v->year }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Kegiatan</label>
            <div class="col-md-9">
                {!! Form::text('title', null, ['class' => 'form-control', 'placeholder' => 'Contoh: Ganti Oli / Servis Rutin', 'required']) !!}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Detail Perawatan</label>
            <div class="col-md-9">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">Tanggal</small>
                        {!! Form::text('date', !empty($item->date) ? \Carbon\Carbon::parse($item->date)->format('d-m-Y') : null, [
                            'class' => 'form-control daterange-single',
                            'required',
                        ]) !!}
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Kilometer Unit</small>
                        {!! Form::number('km_at_maintenance', null, ['class' => 'form-control', 'id' => 'km_at_maintenance', 'placeholder' => '0']) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Biaya & Status</label>
            <div class="col-md-9">
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">Total Biaya (Rp)</small>
                        {!! Form::number('cost', null, ['class' => 'form-control', 'placeholder' => '0', 'required']) !!}
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Status</small>
                        {!! Form::select('status', ['scheduled' => 'Terjadwal', 'in_progress' => 'Proses', 'completed' => 'Selesai'], null, [
                            'class' => 'select',
                            'placeholder' => 'Pilih Status',
                        ]) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-3 col-form-label text-md-end">Catatan</label>
            <div class="col-md-9">
                {!! Form::textarea('description', null, [
                    'class' => 'form-control',
                    'placeholder' => 'Keterangan tambahan atau sparepart yang diganti...',
                    'rows' => 3,
                ]) !!}
            </div>
        </div>
    </div>
</div>
