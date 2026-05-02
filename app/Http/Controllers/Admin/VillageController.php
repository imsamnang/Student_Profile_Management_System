<?php

namespace App\Http\Controllers\Admin;

use App\Models\Commune;
use App\Models\District;
use App\Models\Province;
use App\Models\Village;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VillageController extends BaseCrudController
{
    protected string $model = Village::class;

    protected string $route = 'admin.villages';

    protected string $view = 'admin.modules.villages';

    protected string $resourceLabelKey = 'admin.modules.villages';

    protected function dataTableQuery(): Builder
    {
        return Village::query()->with(['province', 'district', 'commune']);
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'commune_id' => ['required', 'integer', 'exists:communes,id'],
            'type' => ['nullable', 'string', 'max:50'],
            'code' => ['required', 'string', 'max:10', Rule::unique('villages', 'code')->ignore($id)],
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
            ['name' => 'commune_id', 'label' => __('admin.modules.communes'), 'type' => 'select', 'required' => true,
                'options' => Commune::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-2'],
            ['name' => 'code', 'label' => 'Code', 'required' => true, 'col' => 'col-md-1'],
            ['name' => 'name_kh', 'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-2'],
            ['name' => 'name_en', 'label' => __('admin.common.name_en'), 'required' => true, 'col' => 'col-md-2'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'code', 'title' => 'Code'],
            ['data' => 'commune.name_en', 'title' => 'Commune', 'name' => 'commune.name_en'],
            ['data' => 'district.name_en', 'title' => 'District', 'name' => 'district.name_en'],
            ['data' => 'province.name_en', 'title' => 'Province', 'name' => 'province.name_en'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
