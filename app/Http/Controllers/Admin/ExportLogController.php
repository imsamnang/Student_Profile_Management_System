<?php

namespace App\Http\Controllers\Admin;

use App\Models\ExportLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ExportLogController extends BaseCrudController
{
    protected string $model = ExportLog::class;

    protected string $route = 'admin.export-logs';

    protected string $view = 'admin.modules.export-logs';

    protected string $resourceLabelKey = 'admin.modules.export_logs';

    protected function dataTableQuery(): Builder
    {
        return ExportLog::query()->with('exporter')->latest();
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
            ['data' => 'export_type', 'title' => 'Type'],
            ['data' => 'file_path', 'title' => 'File'],
            ['data' => 'exporter.name', 'title' => 'By', 'name' => 'exporter.name'],
            ['data' => 'exported_at', 'title' => 'When'],
        ];
    }
}
