<?php

namespace App\Http\Controllers\Admin;

use App\Models\Address;
use App\Models\Building;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BuildingController extends BaseCrudController
{
    protected string $model = Building::class;

    protected string $route = 'admin.buildings';

    protected string $view = 'admin.modules.buildings';

    protected string $resourceLabelKey = 'admin.modules.buildings';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return Building::query()->with('address')->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'address_id', 'label' => __('admin.modules.addresses'), 'type' => 'select',
                'options' => Address::query()->limit(100)->get()->mapWithKeys(fn ($a) => [$a->id => $a->display])->toArray(),
                'ajax' => route('admin.lookup.addresses'), 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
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
