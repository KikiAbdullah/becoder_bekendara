@php $routeName = 'booking'; @endphp

<a href="{{ route($routeName . '.show', $id) }}" class="action-link-icon-text btnShow">
    <i class="ri-file-list-3-line"></i>
    <span class="fw-semibold text-uppercase">DETAIL</span>
</a>

<a href="{{ route($routeName . '.invoice', $id) }}" target="_blank" class="action-link-icon-text text-success">
    <i class="ri-printer-line"></i>
    <span class="fw-semibold text-uppercase">INVOICE</span>
</a>

<a href="{{ route($routeName . '.edit', $id) }}" class="action-link-icon-text editBtn">
    <i class="ri-edit-line"></i>
    <span class="fw-semibold text-uppercase">EDIT</span>
</a>

@php $item = \App\Models\Booking::find($id); @endphp

@if ($item->status == 'pending')
    <a href="#!" class="action-link-icon-text text-success btnPickup" data-id="{{ $id }}" data-km="{{ $item->vehicle->current_km }}" data-remaining="{{ $item->price - $item->total_paid }}">
        <i class="ri-key-line"></i>
        <span class="fw-semibold text-uppercase">PICKUP</span>
    </a>
@elseif($item->status == 'active')
    <a href="#!" class="action-link-icon-text text-info btnReturn" 
       data-id="{{ $id }}" 
       data-km="{{ $item->vehicle->current_km }}"
       data-paid="{{ $item->total_paid }}"
       data-total="{{ $item->price }}">
        <i class="ri-restart-line"></i>
        <span class="fw-semibold text-uppercase">RETURN</span>
    </a>
@endif

{!! Form::open([
    'route' => [$routeName . '.destroy', $id],
    'method' => 'DELETE',
    'class' => 'delete form-delete-inline',
]) !!}
<a href="#" class="action-link-icon-text text-danger deleteBtn">
    <i class="ri-delete-bin-line"></i>
    <span class="fw-semibold text-uppercase">HAPUS</span>
</a>
{!! Form::close() !!}