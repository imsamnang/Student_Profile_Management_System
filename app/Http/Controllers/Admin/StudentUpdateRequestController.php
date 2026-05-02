<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentUpdateRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentUpdateRequestController extends BaseCrudController
{
    protected string $model = StudentUpdateRequest::class;

    protected string $route = 'admin.update-requests';

    protected string $view = 'admin.modules.update-requests';

    protected string $resourceLabelKey = 'admin.modules.student_update_requests';

    protected function dataTableQuery(): Builder
    {
        return StudentUpdateRequest::query()->with(['student', 'requester', 'approver']);
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'field_name' => ['required', 'string', 'max:255'],
            'old_value' => ['nullable', 'string'],
            'new_value' => ['nullable', 'string'],
            'reason' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'field_name', 'label' => 'Field', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'], 'col' => 'col-md-4'],
            ['name' => 'old_value', 'label' => 'Old Value', 'type' => 'textarea', 'col' => 'col-md-6'],
            ['name' => 'new_value', 'label' => 'New Value', 'type' => 'textarea', 'col' => 'col-md-6'],
            ['name' => 'reason', 'label' => 'Reason', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'field_name', 'title' => 'Field'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'created_at', 'title' => 'Requested'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['requested_by'] = Auth::id();

        return $data;
    }
}
