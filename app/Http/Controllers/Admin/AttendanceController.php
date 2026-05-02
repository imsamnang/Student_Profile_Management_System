<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends BaseCrudController
{
    protected string $model = Attendance::class;

    protected string $route = 'admin.attendances';

    protected string $view = 'admin.modules.attendances';

    protected string $resourceLabelKey = 'admin.modules.attendances';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return Attendance::query()->with('schoolClass')->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'attendable_type' => ['required', 'string', 'max:255'],
            'attendable_id' => ['required', 'integer'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,late,excused'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'attendable_type', 'label' => 'Attendable Type', 'type' => 'select', 'required' => true,
                'options' => [
                    'App\\Models\\Student' => 'Student',
                    'App\\Models\\Staff' => 'Staff',
                ], 'col' => 'col-md-3'],
            ['name' => 'attendable_id', 'label' => 'Attendable ID', 'type' => 'number', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'class_id', 'label' => __('admin.modules.classes'), 'type' => 'select',
                'ajax' => route('admin.lookup.classes'), 'col' => 'col-md-3'],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'], 'col' => 'col-md-3'],
            ['name' => 'check_in_time', 'label' => 'Check-in', 'type' => 'time', 'col' => 'col-md-3'],
            ['name' => 'check_out_time', 'label' => 'Check-out', 'type' => 'time', 'col' => 'col-md-3'],
            ['name' => 'note', 'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'date', 'title' => 'Date'],
            ['data' => 'attendable_type', 'title' => 'Type'],
            ['data' => 'attendable_id', 'title' => 'ID'],
            ['data' => 'schoolClass.class_code', 'title' => 'Class', 'name' => 'schoolClass.class_code'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'check_in_time', 'title' => 'In'],
            ['data' => 'check_out_time', 'title' => 'Out'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['recorded_by'] = Auth::id();

        return $data;
    }
}
