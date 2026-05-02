<?php

namespace App\Http\Controllers\Admin;

use App\Models\FileAccessLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FileAccessLogController extends BaseCrudController
{
    protected string $model = FileAccessLog::class;

    protected string $route = 'admin.file-access-logs';

    protected string $view = 'admin.modules.file-access-logs';

    protected string $resourceLabelKey = 'admin.modules.file_access_logs';

    protected function dataTableQuery(): Builder
    {
        return FileAccessLog::query()->with(['user', 'studentFile'])->latest();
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
            ['data' => 'studentFile.original_name', 'title' => 'File', 'name' => 'studentFile.original_name'],
            ['data' => 'action', 'title' => 'Action'],
            ['data' => 'ip_address', 'title' => 'IP'],
            ['data' => 'created_at', 'title' => 'When'],
        ];
    }
}
