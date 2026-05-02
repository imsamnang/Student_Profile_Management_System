<?php

namespace App\Http\Controllers\Admin;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AcademicYearController extends BaseCrudController
{
    protected string $model = AcademicYear::class;

    protected string $route = 'admin.academic-years';

    protected string $view = 'admin.modules.academic-years';

    protected string $resourceLabelKey = 'admin.modules.academic_years';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return AcademicYear::query()->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'end_date', 'label' => 'End Date', 'type' => 'date', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'is_current', 'label' => 'Is Current', 'type' => 'checkbox', 'col' => 'col-md-2'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'start_date', 'title' => 'Start'],
            ['data' => 'end_date', 'title' => 'End'],
            ['data' => 'is_current', 'title' => 'Current'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
