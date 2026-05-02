<?php

namespace App\Http\Controllers\Admin;

use App\Models\Shift;
use Illuminate\Database\Eloquent\Model;

class ShiftController extends BaseCrudController
{
    protected string $model = Shift::class;

    protected string $route = 'admin.shifts';

    protected string $view = 'admin.modules.shifts';

    protected string $resourceLabelKey = 'admin.modules.shifts';

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',       'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'start_time', 'label' => 'Start Time', 'type' => 'time', 'col' => 'col-md-3'],
            ['name' => 'end_time',   'label' => 'End Time', 'type' => 'time', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-2'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'start_time', 'title' => 'Start'],
            ['data' => 'end_time', 'title' => 'End'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
