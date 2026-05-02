<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\Level;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LevelController extends BaseCrudController
{
    protected string $model = Level::class;

    protected string $route = 'admin.levels';

    protected string $view = 'admin.modules.levels';

    protected string $resourceLabelKey = 'admin.modules.levels';

    protected function dataTableQuery(): Builder
    {
        return Level::query()->with('course');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'course_id',  'label' => __('admin.modules.courses'), 'type' => 'select', 'required' => true,
                'options' => Course::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-6'],
            ['name' => 'name',       'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'course.name', 'title' => 'Course', 'name' => 'course.name'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'sort_order', 'title' => 'Sort'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
