@php
    /** @var \Illuminate\Database\Eloquent\Model $row */
    /** @var string $route */
@endphp

<div class="d-flex gap-1 justify-content-center">
    @if(\Route::has($route.'.edit'))
        <a href="{{ route($route.'.edit', $row->getKey()) }}" class="btn btn-sm btn-outline-primary btn-action" title="{{ __('admin.common.edit') }}">
            <i class="bx bx-edit"></i>
        </a>
    @endif

    @if(\Route::has($route.'.destroy'))
        <button
            type="button"
            class="btn btn-sm btn-outline-danger btn-action spms-confirm-delete"
            data-url="{{ route($route.'.destroy', $row->getKey()) }}"
            data-method="DELETE"
            title="{{ __('admin.common.delete') }}"
        >
            <i class="bx bx-trash"></i>
        </button>
    @endif
</div>
