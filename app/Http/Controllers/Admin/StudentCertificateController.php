<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentCertificate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentCertificateController extends BaseCrudController
{
    protected string $model = StudentCertificate::class;

    protected string $route = 'admin.student-certificates';

    protected string $view = 'admin.modules.student-certificates';

    protected string $resourceLabelKey = 'admin.modules.student_certificates';

    protected function dataTableQuery(): Builder
    {
        return StudentCertificate::query()->with(['student', 'schoolClass', 'template']);
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'certificate_no' => ['required', 'string', 'max:50', Rule::unique('student_certificates', 'certificate_no')->ignore($id)->whereNull('deleted_at')],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'enrollment_id' => ['nullable', 'integer', 'exists:enrollments,id'],
            'template_id' => ['nullable', 'integer', 'exists:print_templates,id'],
            'certificate_type' => ['required', 'in:completion,participation,achievement,other'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issue_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,issued,revoked'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'certificate_no', 'label' => 'Certificate No', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-3'],
            ['name' => 'class_id', 'label' => __('admin.modules.classes'), 'type' => 'select',
                'ajax' => route('admin.lookup.classes'), 'col' => 'col-md-3'],
            ['name' => 'template_id', 'label' => __('admin.modules.print_templates'), 'type' => 'select',
                'ajax' => route('admin.lookup.print_templates'), 'col' => 'col-md-3'],
            ['name' => 'certificate_type', 'label' => 'Type', 'type' => 'select', 'required' => true,
                'options' => ['completion' => 'Completion', 'participation' => 'Participation', 'achievement' => 'Achievement', 'other' => 'Other'],
                'col' => 'col-md-3'],
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'issue_date', 'label' => 'Issue Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['draft' => 'Draft', 'issued' => 'Issued', 'revoked' => 'Revoked'], 'col' => 'col-md-3'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'certificate_no', 'title' => 'No'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'certificate_type', 'title' => 'Type'],
            ['data' => 'issue_date', 'title' => 'Issue'],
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
