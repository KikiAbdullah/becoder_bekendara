<div class="modal-body p-4">
    {!! Form::model($item, [
        'url' => route('booking.update', $id),
        'id' => 'formupdate',
        'method' => 'PUT',
    ]) !!}
    @include('booking.form')
</div>
<div class="modal-footer border-top p-3">
    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
    <button type="submit" class="btn btn-primary px-5">
        <i class="ri-save-line me-1 submit_loader"></i> SIMPAN PERUBAHAN
    </button>
</div>
{!! Form::close() !!}