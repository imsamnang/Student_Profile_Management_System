<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RoleController extends BaseCrudController
{
    protected string $model = Role::class;

    protected string $route = 'admin.roles';

    protected string $view = 'admin.modules.roles';

    protected string $resourceLabelKey = 'admin.modules.roles';

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($id)],
            'display_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',         'label' => 'Slug',         'required' => true, 'col' => 'col-md-6'],
            ['name' => 'display_name', 'label' => 'Display Name', 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'description',  'label' => 'Description', 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Slug'],
            ['data' => 'display_name', 'title' => 'Name'],
            ['data' => 'description', 'title' => 'Description'],
            ['data' => 'created_at', 'title' => 'Created'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
