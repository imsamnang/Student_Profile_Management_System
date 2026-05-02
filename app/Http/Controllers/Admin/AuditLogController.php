<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AuditLogController extends BaseCrudController
{
    protected string $model = AuditLog::class;

    protected string $route = 'admin.audit-logs';

    protected string $view = 'admin.modules.audit-logs';

    protected string $resourceLabelKey = 'admin.modules.audit_logs';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return AuditLog::query()->with('user')->forCurrentBranch()->latest();
    }

    protected function rules(?Model $record = null): array
    {
        return [];
    }

    protected function fields(): array
    {
        return [];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'user.name', 'title' => 'User', 'name' => 'user.name'],
            ['data' => 'action', 'title' => 'Action'],
            ['data' => 'table_name', 'title' => 'Table'],
            ['data' => 'record_id', 'title' => 'Record'],
            ['data' => 'ip_address', 'title' => 'IP'],
            ['data' => 'created_at', 'title' => 'When'],
        ];
    }
}
