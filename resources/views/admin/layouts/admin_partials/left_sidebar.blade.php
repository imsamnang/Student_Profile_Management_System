@php
    $current = request()->route()?->getName() ?? '';
    $is = fn (string $prefix) => str_starts_with($current, $prefix) ? 'active' : '';
    $isExact = fn (string $name) => $current === $name ? 'active' : '';
@endphp

<aside class="left-sidebar">
    <div class="brand">
        <img src="{{ asset('vendor/spms/logo.svg') }}" alt="" onerror="this.style.display='none'">
        <span class="name">{{ __('admin.app.short') }}</span>
    </div>

    <nav>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $isExact('admin.dashboard') }}">
            <i class="bx bx-home-alt"></i>
            <span data-i18n="nav.dashboard">{{ __('admin.modules.dashboard') }}</span>
        </a>

        <div class="nav-section">{{ __('admin.modules.branches') }}</div>
        <a href="{{ route('admin.branches.index') }}" class="nav-link {{ $is('admin.branches') }}">
            <i class="bx bx-buildings"></i>
            <span data-i18n="nav.branches">{{ __('admin.modules.branches') }}</span>
        </a>
        <a href="{{ route('admin.branch-settings.index') }}" class="nav-link {{ $is('admin.branch-settings') }}">
            <i class="bx bx-cog"></i>
            <span data-i18n="nav.branch_settings">{{ __('admin.modules.branch_settings') }}</span>
        </a>

        <div class="nav-section">{{ __('admin.modules.users') }} / Roles</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ $is('admin.users') }}">
            <i class="bx bx-user"></i>
            <span data-i18n="nav.users">{{ __('admin.modules.users') }}</span>
        </a>
        <a href="{{ route('admin.roles.index') }}" class="nav-link {{ $is('admin.roles') }}">
            <i class="bx bx-shield-quarter"></i>
            <span data-i18n="nav.roles">{{ __('admin.modules.roles') }}</span>
        </a>
        <a href="{{ route('admin.permissions.index') }}" class="nav-link {{ $is('admin.permissions') }}">
            <i class="bx bx-key"></i>
            <span data-i18n="nav.permissions">{{ __('admin.modules.permissions') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.location">{{ __('admin.modules.provinces') }}</div>
        <a href="{{ route('admin.provinces.index') }}" class="nav-link {{ $is('admin.provinces') }}">
            <i class="bx bx-map"></i>
            <span data-i18n="nav.provinces">{{ __('admin.modules.provinces') }}</span>
        </a>
        <a href="{{ route('admin.districts.index') }}" class="nav-link {{ $is('admin.districts') }}">
            <i class="bx bx-map-pin"></i>
            <span data-i18n="nav.districts">{{ __('admin.modules.districts') }}</span>
        </a>
        <a href="{{ route('admin.communes.index') }}" class="nav-link {{ $is('admin.communes') }}">
            <i class="bx bx-current-location"></i>
            <span data-i18n="nav.communes">{{ __('admin.modules.communes') }}</span>
        </a>
        <a href="{{ route('admin.villages.index') }}" class="nav-link {{ $is('admin.villages') }}">
            <i class="bx bx-home-circle"></i>
            <span data-i18n="nav.villages">{{ __('admin.modules.villages') }}</span>
        </a>
        <a href="{{ route('admin.addresses.index') }}" class="nav-link {{ $is('admin.addresses') }}">
            <i class="bx bx-mail-send"></i>
            <span data-i18n="nav.addresses">{{ __('admin.modules.addresses') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.people">{{ __('admin.modules.staff') }}</div>
        <a href="{{ route('admin.staff.index') }}" class="nav-link {{ $is('admin.staff') }}">
            <i class="bx bx-user-pin"></i>
            <span data-i18n="nav.staff">{{ __('admin.modules.staff') }}</span>
        </a>
        <a href="{{ route('admin.students.index') }}" class="nav-link {{ $is('admin.students') }}">
            <i class="bx bx-graduation"></i>
            <span data-i18n="nav.students">{{ __('admin.modules.students') }}</span>
        </a>
        <a href="{{ route('admin.guardians.index') }}" class="nav-link {{ $is('admin.guardians') }}">
            <i class="bx bx-group"></i>
            <span data-i18n="nav.guardians">{{ __('admin.modules.guardians') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.academics">{{ __('admin.modules.courses') }}</div>
        <a href="{{ route('admin.courses.index') }}" class="nav-link {{ $is('admin.courses') }}">
            <i class="bx bx-book"></i>
            <span data-i18n="nav.courses">{{ __('admin.modules.courses') }}</span>
        </a>
        <a href="{{ route('admin.levels.index') }}" class="nav-link {{ $is('admin.levels') }}">
            <i class="bx bx-layer"></i>
            <span data-i18n="nav.levels">{{ __('admin.modules.levels') }}</span>
        </a>
        <a href="{{ route('admin.academic-years.index') }}" class="nav-link {{ $is('admin.academic-years') }}">
            <i class="bx bx-calendar"></i>
            <span data-i18n="nav.academic_years">{{ __('admin.modules.academic_years') }}</span>
        </a>
        <a href="{{ route('admin.shifts.index') }}" class="nav-link {{ $is('admin.shifts') }}">
            <i class="bx bx-time"></i>
            <span data-i18n="nav.shifts">{{ __('admin.modules.shifts') }}</span>
        </a>
        <a href="{{ route('admin.classes.index') }}" class="nav-link {{ $is('admin.classes') }}">
            <i class="bx bx-chalkboard"></i>
            <span data-i18n="nav.classes">{{ __('admin.modules.classes') }}</span>
        </a>
        <a href="{{ route('admin.class-schedules.index') }}" class="nav-link {{ $is('admin.class-schedules') }}">
            <i class="bx bx-calendar-event"></i>
            <span data-i18n="nav.class_schedules">{{ __('admin.modules.class_schedules') }}</span>
        </a>
        <a href="{{ route('admin.enrollments.index') }}" class="nav-link {{ $is('admin.enrollments') }}">
            <i class="bx bx-id-card"></i>
            <span data-i18n="nav.enrollments">{{ __('admin.modules.enrollments') }}</span>
        </a>
        <a href="{{ route('admin.attendances.index') }}" class="nav-link {{ $is('admin.attendances') }}">
            <i class="bx bx-check-square"></i>
            <span data-i18n="nav.attendances">{{ __('admin.modules.attendances') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.facility">{{ __('admin.modules.buildings') }}</div>
        <a href="{{ route('admin.buildings.index') }}" class="nav-link {{ $is('admin.buildings') }}">
            <i class="bx bx-building"></i>
            <span data-i18n="nav.buildings">{{ __('admin.modules.buildings') }}</span>
        </a>
        <a href="{{ route('admin.rooms.index') }}" class="nav-link {{ $is('admin.rooms') }}">
            <i class="bx bx-door-open"></i>
            <span data-i18n="nav.rooms">{{ __('admin.modules.rooms') }}</span>
        </a>
        <a href="{{ route('admin.student-room-assignments.index') }}" class="nav-link {{ $is('admin.student-room-assignments') }}">
            <i class="bx bx-bed"></i>
            <span data-i18n="nav.room_assignments">{{ __('admin.modules.student_room_assignments') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.documents">{{ __('admin.modules.print_templates') }}</div>
        <a href="{{ route('admin.print-templates.index') }}" class="nav-link {{ $is('admin.print-templates') }}">
            <i class="bx bx-file"></i>
            <span data-i18n="nav.print_templates">{{ __('admin.modules.print_templates') }}</span>
        </a>
        <a href="{{ route('admin.student-files.index') }}" class="nav-link {{ $is('admin.student-files') }}">
            <i class="bx bx-folder"></i>
            <span data-i18n="nav.student_files">{{ __('admin.modules.student_files') }}</span>
        </a>
        <a href="{{ route('admin.student-cards.index') }}" class="nav-link {{ $is('admin.student-cards') }}">
            <i class="bx bx-credit-card-front"></i>
            <span data-i18n="nav.student_cards">{{ __('admin.modules.student_cards') }}</span>
        </a>
        <a href="{{ route('admin.student-certificates.index') }}" class="nav-link {{ $is('admin.student-certificates') }}">
            <i class="bx bx-medal"></i>
            <span data-i18n="nav.student_certificates">{{ __('admin.modules.student_certificates') }}</span>
        </a>
        <a href="{{ route('admin.student-diplomas.index') }}" class="nav-link {{ $is('admin.student-diplomas') }}">
            <i class="bx bx-award"></i>
            <span data-i18n="nav.student_diplomas">{{ __('admin.modules.student_diplomas') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.finance">{{ __('admin.modules.fee_types') }}</div>
        <a href="{{ route('admin.fee-types.index') }}" class="nav-link {{ $is('admin.fee-types') }}">
            <i class="bx bx-money"></i>
            <span data-i18n="nav.fee_types">{{ __('admin.modules.fee_types') }}</span>
        </a>
        <a href="{{ route('admin.invoices.index') }}" class="nav-link {{ $is('admin.invoices') }}">
            <i class="bx bx-receipt"></i>
            <span data-i18n="nav.invoices">{{ __('admin.modules.student_invoices') }}</span>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ $is('admin.payments') }}">
            <i class="bx bx-credit-card"></i>
            <span data-i18n="nav.payments">{{ __('admin.modules.payments') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.misc">{{ __('admin.modules.genders') }}</div>
        <a href="{{ route('admin.genders.index') }}" class="nav-link {{ $is('admin.genders') }}">
            <i class="bx bx-male-female"></i>
            <span data-i18n="nav.genders">{{ __('admin.modules.genders') }}</span>
        </a>
        <a href="{{ route('admin.update-requests.index') }}" class="nav-link {{ $is('admin.update-requests') }}">
            <i class="bx bx-message-square-edit"></i>
            <span data-i18n="nav.update_requests">{{ __('admin.modules.student_update_requests') }}</span>
        </a>
        <a href="{{ route('admin.file-protection-rules.index') }}" class="nav-link {{ $is('admin.file-protection-rules') }}">
            <i class="bx bx-lock"></i>
            <span data-i18n="nav.file_protection_rules">{{ __('admin.modules.file_protection_rules') }}</span>
        </a>

        <div class="nav-section" data-i18n="nav.logs">{{ __('admin.modules.audit_logs') }}</div>
        <a href="{{ route('admin.audit-logs.index') }}" class="nav-link {{ $is('admin.audit-logs') }}">
            <i class="bx bx-history"></i>
            <span data-i18n="nav.audit_logs">{{ __('admin.modules.audit_logs') }}</span>
        </a>
        <a href="{{ route('admin.print-logs.index') }}" class="nav-link {{ $is('admin.print-logs') }}">
            <i class="bx bx-printer"></i>
            <span data-i18n="nav.print_logs">{{ __('admin.modules.print_logs') }}</span>
        </a>
        <a href="{{ route('admin.report-logs.index') }}" class="nav-link {{ $is('admin.report-logs') }}">
            <i class="bx bx-bar-chart"></i>
            <span data-i18n="nav.report_logs">{{ __('admin.modules.report_logs') }}</span>
        </a>
        <a href="{{ route('admin.export-logs.index') }}" class="nav-link {{ $is('admin.export-logs') }}">
            <i class="bx bx-export"></i>
            <span data-i18n="nav.export_logs">{{ __('admin.modules.export_logs') }}</span>
        </a>
        <a href="{{ route('admin.file-access-logs.index') }}" class="nav-link {{ $is('admin.file-access-logs') }}">
            <i class="bx bx-file-find"></i>
            <span data-i18n="nav.file_access_logs">{{ __('admin.modules.file_access_logs') }}</span>
        </a>
    </nav>
</aside>

<div class="sidebar-overlay"></div>
