<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ClassScheduleController extends BaseCrudController
{
    protected string $model = ClassSchedule::class;

    protected string $route = 'admin.class-schedules';

    protected string $view = 'admin.modules.class-schedules';

    protected string $resourceLabelKey = 'admin.modules.class_schedules';

    protected function dataTableQuery(): Builder
    {
        return ClassSchedule::query()->with('schoolClass');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'day_of_week' => ['required', 'in:mon,tue,wed,thu,fri,sat,sun'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'class_id', 'label' => __('admin.modules.classes'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.classes'), 'col' => 'col-md-4'],
            ['name' => 'day_of_week', 'label' => 'Day of Week', 'type' => 'select', 'required' => true,
                'options' => ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'],
                'col' => 'col-md-4'],
            ['name' => 'start_time', 'label' => 'Start', 'type' => 'time', 'required' => true, 'col' => 'col-md-2'],
            ['name' => 'end_time', 'label' => 'End', 'type' => 'time', 'required' => true, 'col' => 'col-md-2'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'schoolClass.class_code', 'title' => 'Class', 'name' => 'schoolClass.class_code'],
            ['data' => 'day_of_week', 'title' => 'Day'],
            ['data' => 'start_time', 'title' => 'Start'],
            ['data' => 'end_time', 'title' => 'End'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
