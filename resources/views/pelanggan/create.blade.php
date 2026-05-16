<div class="modal-body p-4">
    {!! Form::open(['url' => $url['store'], 'class' => 'form-validate-jquery', 'id' => 'dform', 'method' => 'POST', 'files' => true]) !!}
    @include('pelanggan.form')
</div>
<div class="modal-footer border-top p-3">
    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
    <button type="submit" class="btn btn-primary px-5">
        <i class="ri-save-line me-1 submit_loader"></i> SIMPAN DATA
    </button>
</div>
{!! Form::close() !!}
