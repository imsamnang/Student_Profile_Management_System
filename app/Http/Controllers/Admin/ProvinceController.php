<?php

namespace App\Http\Controllers\Admin;

use App\Models\Province;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProvinceController extends BaseCrudController
{
    protected string $model = Province::class;

    protected string $route = 'admin.provinces';

    protected string $view = 'admin.modules.provinces';

    protected string $resourceLabelKey = 'admin.modules.provinces';

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('provinces', 'code')->ignore($id)],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'code',    'label' => 'Code',    'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_kh', 'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_en', 'label' => __('admin.common.name_en'), 'required' => true, 'col' => 'col-md-4'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'code', 'title' => 'Code'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
