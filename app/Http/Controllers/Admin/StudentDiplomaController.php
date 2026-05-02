<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentDiploma;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentDiplomaController extends BaseCrudController
{
    protected string $model = StudentDiploma::class;

    protected string $route = 'admin.student-diplomas';

    protected string $view = 'admin.modules.student-diplomas';

    protected string $resourceLabelKey = 'admin.modules.student_diplomas';

    protected function dataTableQuery(): Builder
    {
        return StudentDiploma::query()->with('student');
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'diploma_no' => ['required', 'string', 'max:50', Rule::unique('student_diplomas', 'diploma_no')->ignore($id)->whereNull('deleted_at')],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'level_id' => ['nullable', 'integer', 'exists:levels,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'graduation_date' => ['nullable', 'date'],
            'issue_date' => ['nullable', 'date'],
            'grade' => ['nullable', 'string', 'max:10'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,issued,revoked'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'diploma_no', 'label' => 'Diploma No', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'course_id', 'label' => __('admin.modules.courses'), 'type' => 'select',
                'ajax' => route('admin.lookup.courses'), 'col' => 'col-md-4'],
            ['name' => 'level_id', 'label' => __('admin.modules.levels'), 'type' => 'select',
                'ajax' => route('admin.lookup.levels'), 'col' => 'col-md-3'],
            ['name' => 'class_id', 'label' => __('admin.modules.classes'), 'type' => 'select',
                'ajax' => route('admin.lookup.classes'), 'col' => 'col-md-3'],
            ['name' => 'graduation_date', 'label' => 'Graduation', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'issue_date', 'label' => 'Issue', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'grade', 'label' => 'Grade', 'col' => 'col-md-2'],
            ['name' => 'gpa', 'label' => 'GPA', 'type' => 'number', 'step' => '0.01', 'col' => 'col-md-2'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['draft' => 'Draft', 'issued' => 'Issued', 'revoked' => 'Revoked'], 'col' => 'col-md-3'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'diploma_no', 'title' => 'No'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'graduation_date', 'title' => 'Graduation'],
            ['data' => 'grade', 'title' => 'Grade'],
            ['data' => 'gpa', 'title' => 'GPA'],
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
