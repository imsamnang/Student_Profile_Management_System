<?php

namespace App\Http\Controllers\Admin;

use App\Models\Commune;
use App\Models\District;
use App\Models\Province;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class CommuneController extends BaseCrudController
{
    protected string $model = Commune::class;

    protected string $route = 'admin.communes';

    protected string $view = 'admin.modules.communes';

    protected string $resourceLabelKey = 'admin.modules.communes';

    protected function dataTableQuery(): Builder
    {
        return Commune::query()->with(['province', 'district']);
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'type' => ['required', 'in:commune,sangkat'],
            'code' => ['required', 'string', 'max:10', Rule::unique('communes', 'code')->ignore($id)],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'province_id', 'label' => __('admin.modules.provinces'), 'type' => 'select', 'required' => true,
                'options' => Province::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'district_id', 'label' => __('admin.modules.districts'), 'type' => 'select', 'required' => true,
                'options' => District::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'required' => true,
                'options' => ['commune' => 'Commune', 'sangkat' => 'Sangkat'], 'col' => 'col-md-2'],
            ['name' => 'code', 'label' => 'Code', 'required' => true, 'col' => 'col-md-2'],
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
            ['data' => 'district.name_en', 'title' => 'District', 'name' => 'district.name_en'],
            ['data' => 'province.name_en', 'title' => 'Province', 'name' => 'province.name_en'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
