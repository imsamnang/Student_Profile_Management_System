<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Model;

class GenderController extends BaseCrudController
{
    protected string $model = Gender::class;

    protected string $route = 'admin.genders';

    protected string $view = 'admin.modules.genders';

    protected string $resourceLabelKey = 'admin.modules.genders';

    protected function rules(?Model $record = null): array
    {
        return [
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name_kh',    'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_en',    'label' => __('admin.common.name_en'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 'col-md-4'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'sort_order', 'title' => 'Sort'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
