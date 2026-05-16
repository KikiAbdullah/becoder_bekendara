@php $routeName = 'maintenance'; @endphp

<a href="{{ route($routeName . '.edit', $id) }}" class="action-link-icon-text editBtn">
    <i class="ri-edit-line"></i>
    <span class="fw-semibold text-uppercase">EDIT LOG</span>
</a>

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