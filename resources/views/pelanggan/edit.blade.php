<div class="modal-body p-4">
    {!! Form::model($item, [
        'url' => route($url['update'], $id),
        'class' => 'form-validate-jquery',
        'id' => 'formupdate',
        'method' => 'PUT',
        'files' => true,
    ]) !!}
    @include('pelanggan.form')
</div>
<div class="modal-footer border-top p-3">
    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
    <button type="submit" class="btn btn-primary px-5">
        <i class="ri-save-line me-1 submit_loader"></i> SIMPAN PERUBAHAN
    </button>
</div>
{!! Form::close() !!}
