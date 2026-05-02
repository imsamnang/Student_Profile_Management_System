@php
    /** @var array $columns */
    /** @var string $route */
    /** @var string $resourceLabel */
    $extraFilters ??= '';
@endphp

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 mb-3">
            <h5 class="card-title mb-0">{{ $resourceLabel }}</h5>
            <div class="ms-md-auto d-flex gap-2">
                @yield('toolbar')
                @hasSection('toolbar')
                @else
                    @if(\Route::has($route.'.create'))
                        <a href="{{ route($route.'.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>
                            <span data-i18n="common.create">{{ __('admin.common.create') }}</span>
                        </a>
                    @endif
                @endif
            </div>
        </div>

        @if(!empty($extraFilters))
            {!! $extraFilters !!}
        @endif

        <div class="table-responsive">
            <table
                class="table table-striped table-hover w-100 spms-datatable align-middle"
                data-source="{{ route($route.'.datatable') }}"
                data-columns='@json($columns)'
                data-order='[[0, "desc"]]'
            >
                <thead>
                    <tr>
                        @foreach($columns as $col)
                            <th>{{ $col['title'] ?? $col['data'] }}</th>
                        @endforeach
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
