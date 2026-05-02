<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends BaseCrudController
{
    protected string $model = Enrollment::class;

    protected string $route = 'admin.enrollments';

    protected string $view = 'admin.modules.enrollments';

    protected string $resourceLabelKey = 'admin.modules.enrollments';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return Enrollment::query()->with(['student', 'schoolClass', 'academicYear', 'shift'])->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'shift_id' => ['nullable', 'integer', 'exists:shifts,id'],
            'enroll_date' => ['nullable', 'date'],
            'study_time_label' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:enrolled,withdrawn,completed,suspended'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'class_id', 'label' => __('admin.modules.classes'), 'type' => 'select',
                'ajax' => route('admin.lookup.classes'), 'col' => 'col-md-4'],
            ['name' => 'academic_year_id', 'label' => __('admin.modules.academic_years'), 'type' => 'select',
                'ajax' => route('admin.lookup.academic_years'), 'col' => 'col-md-4'],
            ['name' => 'shift_id', 'label' => __('admin.modules.shifts'), 'type' => 'select',
                'ajax' => route('admin.lookup.shifts'), 'col' => 'col-md-3'],
            ['name' => 'enroll_date', 'label' => 'Enroll Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'study_time_label', 'label' => 'Study Time', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['enrolled' => 'Enrolled', 'withdrawn' => 'Withdrawn', 'completed' => 'Completed', 'suspended' => 'Suspended'],
                'col' => 'col-md-3'],
            ['name' => 'note', 'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'schoolClass.class_code', 'title' => 'Class', 'name' => 'schoolClass.class_code'],
            ['data' => 'academicYear.name', 'title' => 'Year', 'name' => 'academicYear.name'],
            ['data' => 'enroll_date', 'title' => 'Enroll'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
