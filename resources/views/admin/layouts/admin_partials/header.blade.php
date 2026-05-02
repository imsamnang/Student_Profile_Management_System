@php
    use App\Support\BranchContext;

    $branches = BranchContext::availableBranches();
    $activeBranchId = BranchContext::id();
    $branchSwitcherPayload = [
        'branches'  => $branches->map(function ($b) {
            return [
                'id'      => $b->id,
                'code'    => $b->code,
                'name_kh' => $b->name_kh,
                'name_en' => $b->name_en,
            ];
        })->values(),
        'active_id' => $activeBranchId,
    ];
@endphp

<header class="top-header">
    <button type="button" class="btn btn-light btn-icon d-lg-none me-2" data-spms-toggle="sidebar" aria-label="Toggle sidebar">
        <i class="bx bx-menu"></i>
    </button>

    <div class="top-title d-none d-md-flex flex-column">
        <span class="fs-6">@yield('breadcrumb_title', __('admin.modules.dashboard'))</span>
        <small class="text-muted" data-i18n="dashboard.welcome">{{ __('admin.app.tagline') }}</small>
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">
        <branch-switcher></branch-switcher>
        <locale-switcher></locale-switcher>

        @auth
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/'.auth()->user()->photo) }}" class="rounded-circle" width="28" height="28" alt="">
                    @else
                        <i class="bx bx-user-circle fs-4"></i>
                    @endif
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="#"><i class="bx bx-user me-2"></i>{{ __('admin.common.view') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="#">
                            @csrf
                            <button class="dropdown-item" type="submit"><i class="bx bx-log-out me-2"></i>{{ __('admin.common.cancel') }}</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</header>

<script type="application/json" id="branch-switcher-data">@json($branchSwitcherPayload)</script>
