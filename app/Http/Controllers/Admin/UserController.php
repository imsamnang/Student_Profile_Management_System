<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends BaseCrudController
{
    protected string $model = User::class;

    protected string $route = 'admin.users';

    protected string $view = 'admin.modules.users';

    protected string $resourceLabelKey = 'admin.modules.users';

    protected array $uploadFields = ['photo' => 'public'];

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();
        $passwordRule = $record ? ['nullable'] : ['required'];

        return [
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)->whereNull('deleted_at')],
            'phone' => ['nullable', 'string', 'max:50', Rule::unique('users', 'phone')->ignore($id)->whereNull('deleted_at')],
            'password' => array_merge($passwordRule, ['string', 'min:6']),
            'photo' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,inactive,blocked'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',  'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-6'],
            ['name' => 'email', 'label' => __('admin.common.email'), 'type' => 'email', 'col' => 'col-md-6'],
            ['name' => 'phone', 'label' => __('admin.common.phone'), 'col' => 'col-md-6'],
            ['name' => 'branch_id', 'label' => __('admin.modules.branches'), 'type' => 'select',
                'options' => Branch::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray(),
                'col' => 'col-md-6'],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'col' => 'col-md-6'],
            ['name' => 'status',   'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'blocked' => 'Blocked'],
                'col' => 'col-md-6'],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-6'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'email', 'title' => 'Email'],
            ['data' => 'phone', 'title' => 'Phone'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'created_at', 'title' => 'Created'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        return $data;
    }

    protected function beforeUpdate(array $data, Model $record, Request $request): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
