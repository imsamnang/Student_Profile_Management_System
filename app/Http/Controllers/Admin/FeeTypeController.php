<?php

namespace App\Http\Controllers\Admin;

use App\Models\FeeType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FeeTypeController extends BaseCrudController
{
    protected string $model = FeeType::class;

    protected string $route = 'admin.fee-types';

    protected string $view = 'admin.modules.fee-types';

    protected string $resourceLabelKey = 'admin.modules.fee_types';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return FeeType::query()->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',   'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'step' => '0.01', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'amount', 'title' => 'Amount'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
