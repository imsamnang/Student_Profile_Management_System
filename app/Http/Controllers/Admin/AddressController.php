<?php

namespace App\Http\Controllers\Admin;

use App\Models\Address;
use App\Models\Commune;
use App\Models\District;
use App\Models\Province;
use App\Models\Village;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AddressController extends BaseCrudController
{
    protected string $model = Address::class;

    protected string $route = 'admin.addresses';

    protected string $view = 'admin.modules.addresses';

    protected string $resourceLabelKey = 'admin.modules.addresses';

    protected function dataTableQuery(): Builder
    {
        return Address::query()->with(['province', 'district', 'commune', 'village']);
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'commune_id' => ['nullable', 'integer', 'exists:communes,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'street' => ['nullable', 'string', 'max:255'],
            'house_no' => ['nullable', 'string', 'max:50'],
            'full_address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'province_id', 'label' => __('admin.modules.provinces'), 'type' => 'select',
                'options' => Province::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'district_id', 'label' => __('admin.modules.districts'), 'type' => 'select',
                'options' => District::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'commune_id', 'label' => __('admin.modules.communes'), 'type' => 'select',
                'options' => Commune::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'village_id', 'label' => __('admin.modules.villages'), 'type' => 'select',
                'options' => Village::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'house_no', 'label' => 'House #', 'col' => 'col-md-3'],
            ['name' => 'street', 'label' => 'Street', 'col' => 'col-md-9'],
            ['name' => 'full_address', 'label' => 'Full Address', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'province.name_en', 'title' => 'Province', 'name' => 'province.name_en'],
            ['data' => 'district.name_en', 'title' => 'District', 'name' => 'district.name_en'],
            ['data' => 'commune.name_en', 'title' => 'Commune', 'name' => 'commune.name_en'],
            ['data' => 'village.name_en', 'title' => 'Village', 'name' => 'village.name_en'],
            ['data' => 'street', 'title' => 'Street'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
