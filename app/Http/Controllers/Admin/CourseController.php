<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use Illuminate\Database\Eloquent\Model;

class CourseController extends BaseCrudController
{
    protected string $model = Course::class;

    protected string $route = 'admin.courses';

    protected string $view = 'admin.modules.courses';

    protected string $resourceLabelKey = 'admin.modules.courses';

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',        'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'status',      'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-6'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'created_at', 'title' => 'Created'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
