<?php

namespace App\Http\Controllers\Admin;

use App\Models\ReportLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReportLogController extends BaseCrudController
{
    protected string $model = ReportLog::class;

    protected string $route = 'admin.report-logs';

    protected string $view = 'admin.modules.report-logs';

    protected string $resourceLabelKey = 'admin.modules.report_logs';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return ReportLog::query()->with('generator')->forCurrentBranch()->latest();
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
            ['data' => 'report_type', 'title' => 'Type'],
            ['data' => 'report_title', 'title' => 'Title'],
            ['data' => 'export_format', 'title' => 'Format'],
            ['data' => 'generator.name', 'title' => 'By', 'name' => 'generator.name'],
            ['data' => 'generated_at', 'title' => 'When'],
        ];
    }
}
