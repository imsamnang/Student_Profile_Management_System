<?php

namespace App\Http\Controllers\Admin;

use App\Models\FileProtectionRule;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FileProtectionRuleController extends BaseCrudController
{
    protected string $model = FileProtectionRule::class;

    protected string $route = 'admin.file-protection-rules';

    protected string $view = 'admin.modules.file-protection-rules';

    protected string $resourceLabelKey = 'admin.modules.file_protection_rules';

    protected function dataTableQuery(): Builder
    {
        return FileProtectionRule::query()->with('role');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'module' => ['required', 'string', 'max:255'],
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'allow_download' => ['nullable', 'boolean'],
            'allow_print' => ['nullable', 'boolean'],
            'allow_export' => ['nullable', 'boolean'],
            'watermark_enabled' => ['nullable', 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name',   'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'module', 'label' => 'Module', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'role_id', 'label' => __('admin.modules.roles'), 'type' => 'select',
                'options' => Role::query()->pluck('display_name', 'id')->toArray(), 'col' => 'col-md-4'],
            ['name' => 'allow_download', 'label' => 'Download', 'type' => 'checkbox', 'col' => 'col-md-3'],
            ['name' => 'allow_print', 'label' => 'Print', 'type' => 'checkbox', 'col' => 'col-md-3'],
            ['name' => 'allow_export', 'label' => 'Export', 'type' => 'checkbox', 'col' => 'col-md-3'],
            ['name' => 'watermark_enabled', 'label' => 'Watermark', 'type' => 'checkbox', 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'module', 'title' => 'Module'],
            ['data' => 'role.display_name', 'title' => 'Role', 'name' => 'role.display_name'],
            ['data' => 'allow_download', 'title' => 'DL'],
            ['data' => 'allow_print', 'title' => 'Print'],
            ['data' => 'allow_export', 'title' => 'Export'],
            ['data' => 'watermark_enabled', 'title' => 'WM'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
