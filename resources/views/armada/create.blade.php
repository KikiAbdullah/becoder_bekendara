<div class="modal-body p-4">
    {!! Form::open(['url' => $url['store'], 'class' => 'form-validate-jquery', 'id' => 'dform', 'method' => 'POST', 'files' => true]) !!}
    @include('armada.form')
    <div class="mt-4 text-end">
        <button type="button" class="btn btn-label-secondary me-2" data-bs-dismiss="modal">BATAL</button>
        <button type="submit" class="btn btn-primary px-5">
            <i class="ri-save-line me-1 submit_loader"></i> SIMPAN ARMADA
        </button>
    </div>
    {!! Form::close() !!}
</div>
