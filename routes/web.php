<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AddressController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\BranchSettingController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\ClassScheduleController;
use App\Http\Controllers\Admin\CommuneController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ExportLogController;
use App\Http\Controllers\Admin\FeeTypeController;
use App\Http\Controllers\Admin\FileAccessLogController;
use App\Http\Controllers\Admin\FileProtectionRuleController;
use App\Http\Controllers\Admin\GenderController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\LookupController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PrintLogController;
use App\Http\Controllers\Admin\PrintTemplateController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\ReportLogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StudentCardController;
use App\Http\Controllers\Admin\StudentCertificateController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentDiplomaController;
use App\Http\Controllers\Admin\StudentFileController;
use App\Http\Controllers\Admin\StudentRoomAssignmentController;
use App\Http\Controllers\Admin\StudentUpdateRequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VillageController;
use App\Http\Controllers\BranchSwitchController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

// Locale + branch-context routes (web middleware applies session).
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');
Route::post('/branch/switch', [BranchSwitchController::class, 'update'])->name('branch.switch');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Lookup endpoints used by Tom Select ajax sources.
    Route::prefix('lookup')->name('lookup.')->group(function () {
        Route::get('provinces', [LookupController::class, 'provinces'])->name('provinces');
        Route::get('districts', [LookupController::class, 'districts'])->name('districts');
        Route::get('communes', [LookupController::class, 'communes'])->name('communes');
        Route::get('villages', [LookupController::class, 'villages'])->name('villages');
        Route::get('students', [LookupController::class, 'students'])->name('students');
        Route::get('staff', [LookupController::class, 'staff'])->name('staff');
        Route::get('users', [LookupController::class, 'users'])->name('users');
        Route::get('roles', [LookupController::class, 'roles'])->name('roles');
        Route::get('courses', [LookupController::class, 'courses'])->name('courses');
        Route::get('levels', [LookupController::class, 'levels'])->name('levels');
        Route::get('shifts', [LookupController::class, 'shifts'])->name('shifts');
        Route::get('rooms', [LookupController::class, 'rooms'])->name('rooms');
        Route::get('buildings', [LookupController::class, 'buildings'])->name('buildings');
        Route::get('classes', [LookupController::class, 'classes'])->name('classes');
        Route::get('academic-years', [LookupController::class, 'academicYears'])->name('academic_years');
        Route::get('genders', [LookupController::class, 'genders'])->name('genders');
        Route::get('addresses', [LookupController::class, 'addresses'])->name('addresses');
        Route::get('guardians', [LookupController::class, 'guardians'])->name('guardians');
        Route::get('fee-types', [LookupController::class, 'feeTypes'])->name('fee_types');
        Route::get('print-templates', [LookupController::class, 'printTemplates'])->name('print_templates');
        Route::get('invoices', [LookupController::class, 'invoices'])->name('invoices');
        Route::get('branches', [LookupController::class, 'branches'])->name('branches');
    });

    // Helper to register a CRUD module quickly.
    $crud = function (string $slug, string $controller) {
        Route::get($slug.'/datatable', [$controller, 'datatable'])->name($slug.'.datatable');
        Route::resource($slug, $controller);
    };

    $crud('branches', BranchController::class);
    $crud('branch-settings', BranchSettingController::class);

    $crud('users', UserController::class);
    $crud('roles', RoleController::class);
    $crud('permissions', PermissionController::class);

    $crud('provinces', ProvinceController::class);
    $crud('districts', DistrictController::class);
    $crud('communes', CommuneController::class);
    $crud('villages', VillageController::class);
    $crud('addresses', AddressController::class);

    $crud('genders', GenderController::class);

    $crud('staff', StaffController::class);
    $crud('students', StudentController::class);
    $crud('guardians', GuardianController::class);

    $crud('courses', CourseController::class);
    $crud('levels', LevelController::class);
    $crud('academic-years', AcademicYearController::class);
    $crud('shifts', ShiftController::class);

    $crud('buildings', BuildingController::class);
    $crud('rooms', RoomController::class);
    $crud('student-room-assignments', StudentRoomAssignmentController::class);

    $crud('classes', ClassController::class);
    $crud('class-schedules', ClassScheduleController::class);
    $crud('enrollments', EnrollmentController::class);
    $crud('attendances', AttendanceController::class);

    $crud('student-files', StudentFileController::class);
    $crud('print-templates', PrintTemplateController::class);
    $crud('student-cards', StudentCardController::class);
    $crud('student-certificates', StudentCertificateController::class);
    $crud('student-diplomas', StudentDiplomaController::class);

    $crud('fee-types', FeeTypeController::class);
    $crud('invoices', InvoiceController::class);
    $crud('payments', PaymentController::class);

    $crud('update-requests', StudentUpdateRequestController::class);
    $crud('file-protection-rules', FileProtectionRuleController::class);

    // Read-only logs (still go through CRUD controllers but only index/datatable/show used).
    $crud('audit-logs', AuditLogController::class);
    $crud('print-logs', PrintLogController::class);
    $crud('report-logs', ReportLogController::class);
    $crud('export-logs', ExportLogController::class);
    $crud('file-access-logs', FileAccessLogController::class);
});

// -----------------------------------------------------------------------------
// School (public-facing) Vue 3 + Tailwind CSS 4 SPA. Mounted at the site root,
// catches every non-admin, non-API path and lets Vue Router decide what to
// render. Excludes prefixes that belong to other parts of the system.
// -----------------------------------------------------------------------------
Route::get('/{path?}', function () {
    return view('school');
})
    ->where('path', '^(?!admin|api|locale|branch|build|storage|vendor|telescope|horizon|livewire|sanctum|_debugbar|_ignition).*$')
    ->name('school');
