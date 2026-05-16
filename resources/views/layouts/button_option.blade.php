@if (array_key_exists('vedit', $url))
    @php $routeName = strpos($url['vedit'], '.') !== false ? $url['vedit'] : $url['vedit'].'.edit'; @endphp
    <a href="{{ route($routeName, $id) }}" class="action-link-icon-text editBtn">
        <i class="ri-edit-line"></i>
        <span class="fw-semibold text-uppercase">VIEW / EDIT</span>
    </a>
@endif

@if (array_key_exists('edit', $url))
    @php $routeName = strpos($url['edit'], '.') !== false ? $url['edit'] : $url['edit'].'.edit'; @endphp
    <a href="{{ route($routeName, $id) }}" class="action-link-icon-text editBtn">
        <i class="ri-edit-line"></i>
        <span class="fw-semibold text-uppercase">EDIT</span>
    </a>
@endif

@if (array_key_exists('show', $url))
    @php $routeName = strpos($url['show'], '.') !== false ? $url['show'] : $url['show'].'.show'; @endphp
    <a href="{{ route($routeName, $id) }}" class="action-link-icon-text btnShow">
        <i class="ri-search-line"></i>
        <span class="fw-semibold text-uppercase">SHOW</span>
    </a>
@endif

@if (array_key_exists('destroy', $url))
    @php $routeName = strpos($url['destroy'], '.') !== false ? $url['destroy'] : $url['destroy'].'.destroy'; @endphp
    {!! Form::open([
        'route' => [$routeName, $id],
        'method' => 'DELETE',
        'class' => 'delete form-delete-inline',
    ]) !!}
    <a href="#" class="action-link-icon-text text-danger deleteBtn">
        <i class="ri-close-circle-line"></i>
        <span class="fw-semibold text-uppercase">DELETE</span>
    </a>
    {!! Form::close() !!}
@endif
