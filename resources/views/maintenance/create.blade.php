<div class="modal-body p-4">
    {!! Form::open(['url' => $url['store'], 'id' => 'dform', 'method' => 'POST']) !!}
    @include('maintenance.form')
</div>
<div class="modal-footer border-top p-3">
    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">BATAL</button>
    <button type="submit" class="btn btn-primary px-5">
        <i class="ri-save-line me-1 submit_loader"></i> SIMPAN CATATAN
    </button>
</div>
{!! Form::close() !!}
