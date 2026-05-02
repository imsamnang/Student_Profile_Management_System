<?php

namespace App\Http\Controllers\Admin;

use App\Models\Address;
use App\Models\Guardian;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GuardianController extends BaseCrudController
{
    protected string $model = Guardian::class;

    protected string $route = 'admin.guardians';

    protected string $view = 'admin.modules.guardians';

    protected string $resourceLabelKey = 'admin.modules.guardians';

    protected function dataTableQuery(): Builder
    {
        return Guardian::query()->with('address');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name_kh',    'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_en',    'label' => __('admin.common.name_en'), 'col' => 'col-md-4'],
            ['name' => 'phone',      'label' => __('admin.common.phone'), 'col' => 'col-md-4'],
            ['name' => 'occupation', 'label' => 'Occupation', 'col' => 'col-md-4'],
            ['name' => 'address_id', 'label' => __('admin.modules.addresses'), 'type' => 'select',
                'options' => Address::query()->limit(100)->get()->mapWithKeys(fn ($a) => [$a->id => $a->display])->toArray(),
                'ajax' => route('admin.lookup.addresses'), 'col' => 'col-md-8'],
            ['name' => 'note',       'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'phone', 'title' => 'Phone'],
            ['data' => 'occupation', 'title' => 'Occupation'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
