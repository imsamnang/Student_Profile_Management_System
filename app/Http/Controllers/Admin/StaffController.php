<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gender;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class StaffController extends BaseCrudController
{
    protected string $model = Staff::class;

    protected string $route = 'admin.staff';

    protected string $view = 'admin.modules.staff';

    protected string $resourceLabelKey = 'admin.modules.staff';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return Staff::query()->with(['gender', 'user'])->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'staff_code' => ['required', 'string', 'max:50', Rule::unique('staff', 'staff_code')->ignore($id)->whereNull('deleted_at')],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'gender_id' => ['nullable', 'integer', 'exists:genders,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'staff_code', 'label' => 'Staff Code', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'name_kh',    'label' => __('admin.common.name_kh'), 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'name_en',    'label' => __('admin.common.name_en'), 'col' => 'col-md-3'],
            ['name' => 'gender_id',  'label' => __('admin.modules.genders'), 'type' => 'select',
                'options' => Gender::query()->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'phone',     'label' => __('admin.common.phone'), 'col' => 'col-md-3'],
            ['name' => 'email',     'label' => __('admin.common.email'), 'type' => 'email', 'col' => 'col-md-3'],
            ['name' => 'position',  'label' => 'Position', 'col' => 'col-md-3'],
            ['name' => 'user_id',   'label' => __('admin.modules.users'), 'type' => 'select',
                'options' => User::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'status',    'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'staff_code', 'title' => 'Code'],
            ['data' => 'name_kh', 'title' => 'Name (KH)'],
            ['data' => 'name_en', 'title' => 'Name (EN)'],
            ['data' => 'gender.name_en', 'title' => 'Gender', 'name' => 'gender.name_en'],
            ['data' => 'phone', 'title' => 'Phone'],
            ['data' => 'position', 'title' => 'Position'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
