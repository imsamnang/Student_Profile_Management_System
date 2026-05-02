<?php

namespace App\Http\Controllers\Admin;

use App\Models\PrintLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PrintLogController extends BaseCrudController
{
    protected string $model = PrintLog::class;

    protected string $route = 'admin.print-logs';

    protected string $view = 'admin.modules.print-logs';

    protected string $resourceLabelKey = 'admin.modules.print_logs';

    protected function dataTableQuery(): Builder
    {
        return PrintLog::query()->with(['template', 'printer'])->latest();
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
            ['data' => 'printable_type', 'title' => 'Type'],
            ['data' => 'printable_id', 'title' => 'Record'],
            ['data' => 'template.name', 'title' => 'Template', 'name' => 'template.name'],
            ['data' => 'printer.name', 'title' => 'By', 'name' => 'printer.name'],
            ['data' => 'printed_at', 'title' => 'When'],
            ['data' => 'copies', 'title' => 'Copies'],
        ];
    }
}
