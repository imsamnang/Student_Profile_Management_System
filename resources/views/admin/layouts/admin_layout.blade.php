@include('admin.layouts.admin_partials.head')

@php
    use App\Support\BranchContext;
    $spmsBranches = BranchContext::availableBranches();
    $spmsBranchSwitcherPayload = [
        'branches'  => $spmsBranches->map(function ($b) {
            return [
                'id'      => $b->id,
                'code'    => $b->code,
                'name_kh' => $b->name_kh,
                'name_en' => $b->name_en,
            ];
        })->values(),
        'active_id' => BranchContext::id(),
    ];
@endphp
<body class="locale-{{ app()->getLocale() }}">
<script type="application/json" id="branch-switcher-data">@json($spmsBranchSwitcherPayload)</script>
<div id="app">
    <!--start wrapper-->
    <div class="wrapper">
        <!--start top header-->
        @include('admin.layouts.admin_partials.header')
        <!--end top header-->

        <!--start sidebar -->
        @include('admin.layouts.admin_partials.left_sidebar')
        <!--end sidebar -->

        <!--start content-->
        <main class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">@yield('breadcrumb_title', __('admin.modules.dashboard'))</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    <i class="bx bx-home-alt"></i>
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    @yield('breadcrumb_actions')
                </div>
            </div>
            <!--end breadcrumb-->

            @yield('content')
        </main>
        <!--end page main-->

        <!--start overlay-->
        <div class="overlay nav-toggle-icon"></div>
        <!--end overlay-->

        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
    </div>
    <!--end wrapper-->
</div>

@include('admin.layouts.admin_partials.scripts')
</body>
</html>
