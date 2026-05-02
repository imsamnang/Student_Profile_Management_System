<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Level;
use App\Models\SchoolClass;
use App\Models\Shift;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ClassController extends BaseCrudController
{
    protected string $model = SchoolClass::class;

    protected string $route = 'admin.classes';

    protected string $view = 'admin.modules.classes';

    protected string $resourceLabelKey = 'admin.modules.classes';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return SchoolClass::query()
            ->with(['course', 'level', 'academicYear', 'shift', 'teacher', 'room'])
            ->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'class_code' => ['required', 'string', 'max:50', Rule::unique('classes', 'class_code')->ignore($id)->whereNull('deleted_at')],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'level_id' => ['nullable', 'integer', 'exists:levels,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'shift_id' => ['nullable', 'integer', 'exists:shifts,id'],
            'teacher_id' => ['nullable', 'integer', 'exists:staff,id'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,completed'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'class_code', 'label' => 'Class Code', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'course_id', 'label' => __('admin.modules.courses'), 'type' => 'select',
                'options' => Course::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'level_id', 'label' => __('admin.modules.levels'), 'type' => 'select',
                'options' => Level::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'academic_year_id', 'label' => __('admin.modules.academic_years'), 'type' => 'select',
                'options' => AcademicYear::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'shift_id', 'label' => __('admin.modules.shifts'), 'type' => 'select',
                'options' => Shift::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'teacher_id', 'label' => __('admin.modules.staff'), 'type' => 'select',
                'ajax' => route('admin.lookup.staff'), 'col' => 'col-md-3'],
            ['name' => 'room_id', 'label' => __('admin.modules.rooms'), 'type' => 'select',
                'ajax' => route('admin.lookup.rooms'), 'col' => 'col-md-3'],
            ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'end_date', 'label' => 'End Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'completed' => 'Completed'], 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'class_code', 'title' => 'Code'],
            ['data' => 'course.name', 'title' => 'Course', 'name' => 'course.name'],
            ['data' => 'level.name', 'title' => 'Level', 'name' => 'level.name'],
            ['data' => 'shift.name', 'title' => 'Shift', 'name' => 'shift.name'],
            ['data' => 'teacher.name_kh', 'title' => 'Teacher', 'name' => 'teacher.name_kh'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
