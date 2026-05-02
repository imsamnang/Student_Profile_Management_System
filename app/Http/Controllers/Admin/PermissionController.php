<?php

namespace App\Http\Controllers\Admin;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PermissionController extends BaseCrudController
{
    protected string $model = Permission::class;

    protected string $route = 'admin.permissions';

    protected string $view = 'admin.modules.permissions';

    protected string $resourceLabelKey = 'admin.modules.permissions';

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($id)],
            'module' => ['required', 'string', 'max:255'],
            'display_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',         'label' => 'Slug',         'required' => true, 'col' => 'col-md-4'],
            ['name' => 'module',       'label' => 'Module',       'required' => true, 'col' => 'col-md-4'],
            ['name' => 'display_name', 'label' => 'Display Name', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'description',  'label' => 'Description',  'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'module', 'title' => 'Module'],
            ['data' => 'name', 'title' => 'Slug'],
            ['data' => 'display_name', 'title' => 'Name'],
            ['data' => 'created_at', 'title' => 'Created'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
