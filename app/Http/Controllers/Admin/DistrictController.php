<?php

namespace App\Http\Controllers\Admin;

use App\Models\District;
use App\Models\Province;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class DistrictController extends BaseCrudController
{
    protected string $model = District::class;

    protected string $route = 'admin.districts';

    protected string $view = 'admin.modules.districts';

    protected string $resourceLabelKey = 'admin.modules.districts';

    protected function dataTableQuery(): Builder
    {
        return District::query()->with('province');
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'type' => ['required', 'in:district,khan,municipality'],
            'code' => ['required', 'string', 'max:10', Rule::unique('districts', 'code')->ignore($id)],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'province_id', 'label' => __('admin.modules.provinces'), 'type' => 'select', 'required' => true,
                'options' => Province::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'required' => true,
                'options' => ['district' => 'District', 'khan' => 'Khan', 'municipality' => 'Municipality'], 'col' => 'col-md-3'],
            ['name' => 'code',    'label' => 'Code',    'required' => true, 'col' => 'col-md-2'],
            ['name' => 'name_kh', 'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-2'],
            ['name' => 'name_en', 'label' => __('admin.common.name_en'), 'required' => true, 'col' => 'col-md-2'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'code', 'title' => 'Code'],
            ['data' => 'type', 'title' => 'Type'],
            ['data' => 'province.name_en', 'title' => 'Province', 'name' => 'province.name_en'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
