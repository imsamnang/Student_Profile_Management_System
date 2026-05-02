<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BranchController extends BaseCrudController
{
    protected string $model = Branch::class;

    protected string $route = 'admin.branches';

    protected string $view = 'admin.modules.branches';

    protected string $resourceLabelKey = 'admin.modules.branches';

    protected array $uploadFields = ['logo_path' => 'public'];

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('branches', 'code')->ignore($id)],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo_path' => ['nullable', 'image', 'max:2048'],
            'is_main' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'code',       'label' => 'Branch Code', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_kh',    'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'name_en',    'label' => __('admin.common.name_en'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'phone',      'label' => __('admin.common.phone'),   'col' => 'col-md-4'],
            ['name' => 'email',      'label' => __('admin.common.email'),   'type' => 'email', 'col' => 'col-md-4'],
            ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'col' => 'col-md-4'],
            ['name' => 'address',    'label' => __('admin.common.address'), 'type' => 'textarea', 'col' => 'col-12', 'rows' => 2],
            ['name' => 'logo_path',  'label' => 'Logo', 'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-6'],
            ['name' => 'status',     'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
            ['name' => 'is_main',    'label' => 'Main Campus', 'type' => 'checkbox', 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id',         'title' => '#'],
            ['data' => 'code',       'title' => 'Code'],
            ['data' => 'name_en',    'title' => 'Name (EN)'],
            ['data' => 'name_kh',    'title' => 'Name (KH)'],
            ['data' => 'phone',      'title' => 'Phone'],
            ['data' => 'is_main',    'title' => 'Main', 'orderable' => true],
            ['data' => 'status',     'title' => 'Status'],
            ['data' => 'created_at', 'title' => 'Created'],
            ['data' => 'action',     'title' => 'Actions', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
        ];
    }
}
