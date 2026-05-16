@php $routeName = 'armada'; @endphp

<a href="{{ route($routeName.'.show', $id) }}" class="action-link-icon-text btnShow">
    <i class="ri-search-line"></i>
    <span class="fw-semibold text-uppercase">DETAIL</span>
</a>

<a href="{{ route($routeName.'.edit', $id) }}" class="action-link-icon-text editBtn">
    <i class="ri-edit-line"></i>
    <span class="fw-semibold text-uppercase">EDIT</span>
</a>

{!! Form::open([
    'route' => [$routeName.'.destroy', $id],
    'method' => 'DELETE',
    'class' => 'delete form-delete-inline',
]) !!}
<a href="#" class="action-link-icon-text text-danger deleteBtn">
    <i class="ri-close-circle-line"></i>
    <span class="fw-semibold text-uppercase">HAPUS</span>
</a>
{!! Form::close() !!}
