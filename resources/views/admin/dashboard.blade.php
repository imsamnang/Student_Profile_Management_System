@extends('admin.layouts.admin_layout')

@section('title', __('admin.modules.dashboard'))
@section('breadcrumb_title', __('admin.modules.dashboard'))

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('admin.modules.dashboard') }}</li>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-0 text-muted" data-i18n="nav.branches">{{ __('admin.modules.branches') }}</p>
                            <h3 class="mb-0">{{ number_format($stats['branches']) }}</h3>
                        </div>
                        <i class="bx bx-buildings fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-0 text-muted" data-i18n="nav.students">{{ __('admin.modules.students') }}</p>
                            <h3 class="mb-0">{{ number_format($stats['students']) }}</h3>
                        </div>
                        <i class="bx bx-graduation fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-0 text-muted" data-i18n="nav.staff">{{ __('admin.modules.staff') }}</p>
                            <h3 class="mb-0">{{ number_format($stats['staff']) }}</h3>
                        </div>
                        <i class="bx bx-user-pin fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-0 text-muted" data-i18n="nav.classes">{{ __('admin.modules.classes') }}</p>
                            <h3 class="mb-0">{{ number_format($stats['classes']) }}</h3>
                        </div>
                        <i class="bx bx-chalkboard fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title" data-i18n="dashboard.welcome">{{ __('admin.app.tagline') }}</h5>
            <p class="text-muted">
                @if($branch)
                    {{ __('admin.common.select_branch') }}: <strong>{{ $branch->name_en }}</strong> ({{ $branch->code }})
                @else
                    {{ __('admin.common.no_data') }}
                @endif
            </p>
        </div>
    </div>
@endsection
